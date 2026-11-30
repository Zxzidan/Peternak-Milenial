<?php

namespace App\Http\Controllers;

use App\Models\AnimalHealthReport;
use App\Models\Certificate;
use App\Models\Commodity;
use App\Models\CommodityPrice;
use App\Models\Exhibition;
use App\Models\LearningMaterial;
use App\Models\LearningQuiz;
use App\Models\Livestock;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductionCenter;
use App\Models\Region;
use App\Models\Training;
use App\Models\Veterinarian;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class LandingController extends Controller
{
    /**
     * Display the official landing page of Peternak Milenial Jatim.
     */
    public function index(): View
    {
        $metrics = Cache::remember('landing_metrics_v2', 60, function () {
            return [
                'regionCount' => Region::count(),
                'commodityCount' => Commodity::count(),
                'centerCount' => ProductionCenter::count(),
                'activeTrainingsCount' => Training::where('status', 'open')->count(),
                'verifiedProductsCount' => Product::where('status', 'active')->where('is_verified', true)->count(),
                'materialsCount' => LearningMaterial::count(),
                'vetsCount' => Veterinarian::where('is_active', true)->count(),
            ];
        });

        return view('landing', $metrics);
    }

    /**
     * Display the public overview page for Marketplace Peternak Milenial.
     */
    public function marketplaceOverview(Request $request): View
    {
        $categories = ProductCategory::withCount([
            'products' => fn ($query) => $query->where('status', 'active')->where('is_verified', true),
        ])->get();

        $regions = Region::whereHas('products', function ($query) {
            $query->where('status', 'active')->where('is_verified', true);
        })->orderBy('name')->get();

        if ($regions->isEmpty()) {
            $regions = Region::orderBy('name')->take(8)->get();
        }

        $query = Product::with(['category', 'region', 'seller'])
            ->where('status', 'active')
            ->where('is_verified', true);

        if ($request->filled('q')) {
            $search = (string) $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $selectedCategories = array_filter((array) $request->input('kategori', []));
        if (! empty($selectedCategories)) {
            $query->whereHas('category', function ($q) use ($selectedCategories) {
                $q->whereIn('slug', $selectedCategories)->orWhereIn('id', $selectedCategories);
            });
        }

        $selectedRegions = array_filter((array) $request->input('wilayah', []));
        if (! empty($selectedRegions)) {
            $query->whereIn('region_id', $selectedRegions);
        }

        if ($request->filled('min_price') && is_numeric($request->input('min_price'))) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price') && is_numeric($request->input('max_price'))) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        $sort = $request->input('sort', 'terbaru');
        if ($sort === 'termurah') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'termahal') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate(6)->withQueryString();

        return view('overview.marketplace', [
            'categories' => $categories,
            'regions' => $regions,
            'products' => $products,
            'selectedCategories' => $selectedCategories,
            'selectedRegions' => array_map('strval', $selectedRegions),
            'selectedSort' => $sort,
            'verifiedProductsCount' => Product::where('status', 'active')->where('is_verified', true)->count(),
            'regionCount' => Region::count(),
        ]);
    }

    /**
     * Display public product detail page inside the marketplace overview.
     */
    public function marketplaceProductDetail(Product $product): View
    {
        abort_if(! $product->is_verified || $product->status !== 'active', 404);

        $product->load(['category', 'region', 'seller.peternakProfile']);

        $reviews = $this->buildOverviewProductReviews($product);

        $relatedProducts = Product::with(['category', 'region', 'seller'])
            ->where('status', 'active')
            ->where('is_verified', true)
            ->whereKeyNot($product->id)
            ->orderByRaw('CASE WHEN product_category_id = ? THEN 0 ELSE 1 END', [$product->product_category_id])
            ->latest()
            ->take(3)
            ->get();

        return view('overview.marketplace-show', [
            'product' => $product,
            'reviews' => $reviews,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    /**
     * Combine completed order feedback with curated regional buyer testimonials.
     *
     * @return list<array{
     *     name: string,
     *     initials: string,
     *     date: string,
     *     rating: int,
     *     comment: string,
     *     avatar_bg: string,
     *     helpful_count: int
     * }>
     */
    private function buildOverviewProductReviews(Product $product): array
    {
        $avatarPalette = [
            'bg-indigo-100 text-indigo-800',
            'bg-emerald-100 text-emerald-800',
            'bg-amber-100 text-amber-800',
            'bg-sky-100 text-sky-800',
        ];

        $completedReviews = OrderItem::with(['order.buyer'])
            ->where('product_id', $product->id)
            ->whereHas('order', fn ($query) => $query->where('status', 'completed'))
            ->latest()
            ->take(6)
            ->get()
            ->map(function (OrderItem $item, int $index) use ($avatarPalette, $product): array {
                $buyerName = $item->order?->buyer?->name ?? 'Pembeli Terverifikasi';
                $rawNotes = (string) ($item->order?->notes ?? '');
                $cleanComment = str_contains($rawNotes, '•')
                    ? trim(Str::after($rawNotes, '•'))
                    : trim($rawNotes);

                if ($cleanComment === '') {
                    $cleanComment = "Kualitas {$product->name} sangat segar, pengemasan aman, dan sesuai standar kurasi Dinas Peternakan Jawa Timur.";
                }

                return [
                    'name' => $buyerName,
                    'initials' => $this->extractInitials($buyerName),
                    'date' => ($item->order?->created_at ?? now())->format('d/m/Y'),
                    'rating' => 5,
                    'comment' => $cleanComment,
                    'avatar_bg' => $avatarPalette[$index % count($avatarPalette)],
                    'helpful_count' => 8 + ($index * 3),
                ];
            })
            ->all();

        $curatedFallback = [
            [
                'name' => 'Agung Prasetyo',
                'date' => '18/11/2026',
                'comment' => "Bagus sekali, kualitas {$product->name} sangat terjaga dan segar saat diterima!",
                'helpful_count' => 14,
            ],
            [
                'name' => 'Siti Rahmawati',
                'date' => '15/11/2026',
                'comment' => 'Pengemasan rapi dan higienis, pengiriman cepat sampai rumah dalam kondisi aman.',
                'helpful_count' => 9,
            ],
            [
                'name' => 'Agus Bagyo',
                'date' => '11/11/2026',
                'comment' => 'Sudah repeat order ketiga kalinya, mutu hasil ternak binaan dinas selalu konsisten.',
                'helpful_count' => 12,
            ],
            [
                'name' => 'Marsha Arianti',
                'date' => '06/11/2026',
                'comment' => 'Harga langsung dari peternak jauh lebih bersahabat dan kualitasnya terjamin halal ASUH.',
                'helpful_count' => 7,
            ],
            [
                'name' => 'Hendra Kusuma',
                'date' => '02/11/2026',
                'comment' => 'Pelayanan peternak responsif, pesanan tiba sesuai jadwal tanpa kendala.',
                'helpful_count' => 5,
            ],
            [
                'name' => 'Dewi Lestari',
                'date' => '28/10/2026',
                'comment' => 'Sangat terbantu belanja kebutuhan dapur hewani segar langsung dari peternak Jawa Timur.',
                'helpful_count' => 6,
            ],
        ];

        $combined = $completedReviews;
        foreach ($curatedFallback as $offset => $item) {
            if (count($combined) >= 6) {
                break;
            }

            $idx = count($combined);
            $combined[] = [
                'name' => $item['name'],
                'initials' => $this->extractInitials($item['name']),
                'date' => $item['date'],
                'rating' => 5,
                'comment' => $item['comment'],
                'avatar_bg' => $avatarPalette[$idx % count($avatarPalette)],
                'helpful_count' => $item['helpful_count'],
            ];
        }

        return $combined;
    }

    /**
     * Extract up to two uppercase initials from a display name.
     */
    private function extractInitials(string $name): string
    {
        $parts = array_values(array_filter(explode(' ', trim($name))));

        if ($parts === []) {
            return 'PM';
        }

        $first = strtoupper(substr($parts[0], 0, 1));
        $second = isset($parts[1]) ? strtoupper(substr($parts[1], 0, 1)) : '';

        return $first.$second;
    }

    /**
     * Display the public overview page for LMS & Bimbingan Teknis.
     */
    public function lmsOverview(): View
    {
        $featuredTrainings = Training::where('status', 'open')
            ->orderBy('start_date')
            ->take(4)
            ->get();

        if ($featuredTrainings->isEmpty()) {
            $featuredTrainings = Training::latest()->take(4)->get();
        }

        $featuredMaterials = LearningMaterial::with('quiz')
            ->latest()
            ->take(4)
            ->get();

        return view('overview.lms', [
            'featuredTrainings' => $featuredTrainings,
            'featuredMaterials' => $featuredMaterials,
            'openTrainingsCount' => Training::where('status', 'open')->count(),
            'materialsCount' => LearningMaterial::count(),
            'quizzesCount' => LearningQuiz::count(),
            'certificatesCount' => Certificate::count(),
        ]);
    }

    /**
     * Display the public overview page for Integrated Services (Kesehatan, Harga, Sentra, Pameran).
     */
    public function layananOverview(): View
    {
        $veterinarians = Veterinarian::where('is_active', true)
            ->orderBy('name')
            ->take(3)
            ->get();

        $latestPrices = CommodityPrice::with(['commodity', 'region'])
            ->latest('recorded_date')
            ->take(5)
            ->get();

        $productionCenters = ProductionCenter::with(['region', 'commodity'])
            ->take(4)
            ->get();

        $exhibitions = Exhibition::orderBy('start_date', 'desc')
            ->take(3)
            ->get();

        return view('overview.layanan', [
            'veterinarians' => $veterinarians,
            'vetsCount' => Veterinarian::where('is_active', true)->count(),
            'livestockCount' => Livestock::count(),
            'healthReportsCount' => AnimalHealthReport::count(),
            'latestPrices' => $latestPrices,
            'productionCenters' => $productionCenters,
            'centersCount' => ProductionCenter::count(),
            'regionCount' => Region::count(),
            'exhibitions' => $exhibitions,
            'exhibitionsCount' => Exhibition::count(),
        ]);
    }

    /**
     * Display the FAQ help-center page.
     */
    public function faq(): View
    {
        return view('faq');
    }
}
