@props([
    'product',
    'mode' => 'catalog',
    'modalKey' => null,
])

@php
    $key = $modalKey ?? ($mode . '-' . $product->id);
    $regionName = $product->region?->name ?? 'Jawa Timur';
    $shortRegion = str_replace(['Kabupaten ', 'Kota '], '', $regionName);
    $categoryName = $product->category?->name ?? 'Komoditas Ternak';
    $sellerName = $product->seller?->peternakProfile?->farm_name ?? $product->seller?->name ?? 'Peternak Binaan Dinas';
    $sellerPerson = $product->seller?->name ?? 'Peternak Binaan';
    $sellerInitials = collect(explode(' ', trim($sellerName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('') ?: 'PM';

    $mainImageSrc = $product->image_path ? asset('storage/' . $product->image_path) : null;
    $gallerySlides = [
        [
            'type' => $mainImageSrc ? 'image' : 'placeholder',
            'src' => $mainImageSrc,
            'alt' => $product->name . ' — Foto Utama',
            'label' => 'Foto Produk',
        ],
        [
            'type' => 'image',
            'src' => asset('img/peternakan1.jpeg'),
            'alt' => 'Sentra Peternakan Binaan ' . $shortRegion,
            'label' => 'Sentra Binaan',
        ],
        [
            'type' => 'image',
            'src' => asset('img/peternakan2.webp'),
            'alt' => 'Standar Kualitas ASUH Dinas Peternakan Jatim',
            'label' => 'Kualitas ASUH',
        ],
    ];

    $rawDescription = trim((string) ($product->description ?? ''));
    $descriptionParagraphs = collect(preg_split('/\R{2,}/', $rawDescription) ?: [])
        ->map(fn ($p) => trim((string) $p))
        ->filter()
        ->values();

    if ($descriptionParagraphs->isEmpty()) {
        $descriptionParagraphs = collect([
            "{$product->name} merupakan hasil budidaya peternak milenial binaan Dinas Peternakan Provinsi Jawa Timur asal {$regionName}.",
        ]);
    }

    if ($descriptionParagraphs->count() === 1) {
        $descriptionParagraphs->push(
            "Setiap batch produksi dikurasi mengikuti standar mutu ASUH (Aman, Sehat, Utuh, Halal) serta dikemas higienis untuk menjaga kesegaran komoditas."
        );
    }

    $maxQty = max(1, (int) $product->stock);
    $packageOptions = [
        ['label' => '1 ' . $product->unit, 'qty' => 1],
        ['label' => 'Paket 3 ' . $product->unit, 'qty' => 3],
        ['label' => 'Grosir 5 ' . $product->unit, 'qty' => 5],
    ];

    $avatarPalette = [
        'bg-primary-100 text-primary-800 dark:bg-primary-950/60 dark:text-primary-300',
        'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300',
        'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300',
    ];

    $completedReviews = $product->orderItems
        ->filter(fn ($item) => $item->order && $item->order->status === 'completed')
        ->take(3)
        ->values()
        ->map(function ($item, $index) use ($avatarPalette, $product): array {
            $buyerName = $item->order?->buyer?->name ?? 'Pembeli Terverifikasi';
            $initials = collect(explode(' ', trim($buyerName)))
                ->filter()
                ->take(2)
                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                ->implode('') ?: 'PM';
            $rawNotes = (string) ($item->order?->notes ?? '');
            $cleanComment = str_contains($rawNotes, '•')
                ? trim(\Illuminate\Support\Str::after($rawNotes, '•'))
                : trim($rawNotes);

            return [
                'name' => $buyerName,
                'initials' => $initials,
                'date' => ($item->order?->created_at ?? now())->format('d/m/Y'),
                'comment' => $cleanComment !== '' ? $cleanComment : "Kualitas {$product->name} segar, pengemasan rapi, dan sesuai standar kurasi Dinas.",
                'avatar_bg' => $avatarPalette[$index % count($avatarPalette)],
            ];
        });

    $fallbackReviews = collect([
        [
            'name' => 'Agung Prasetyo',
            'initials' => 'AP',
            'date' => '18/11/2026',
            'comment' => "Kualitas {$product->name} sangat terjaga, segar, dan sesuai ekspektasi.",
            'avatar_bg' => $avatarPalette[0],
        ],
        [
            'name' => 'Siti Rahmawati',
            'initials' => 'SR',
            'date' => '15/11/2026',
            'comment' => 'Pengemasan higienis dan pengiriman cepat sampai tujuan dalam kondisi baik.',
            'avatar_bg' => $avatarPalette[1],
        ],
        [
            'name' => 'Agus Bagyo',
            'initials' => 'AB',
            'date' => '11/11/2026',
            'comment' => 'Mutu produk binaan Dinas Peternakan Jatim konsisten baik dan layak dipercaya.',
            'avatar_bg' => $avatarPalette[2],
        ],
    ]);

    $reviews = $completedReviews->concat($fallbackReviews)->take(3);
@endphp

<div class="p-5 sm:p-6 overflow-y-auto space-y-5 flex-1 bg-slate-50/60 dark:bg-gray-900/40">

    <!-- 1. UPPER PRODUCT SHOWCASE (Gallery Left + Info & Seller Bar Right, Mirroring Overview Detail) -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200/90 dark:border-gray-700 p-4 sm:p-6 shadow-2xs">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-7 items-start">

            <!-- Left Column: Main Product Visual & 3-Thumb Strip -->
            <div class="lg:col-span-5 space-y-2.5">
                <div class="relative aspect-4/3 w-full rounded-2xl bg-slate-100 dark:bg-gray-750 border border-gray-200 dark:border-gray-700 overflow-hidden">
                    @if($mainImageSrc)
                        <img id="modal-detail-main-image-{{ $key }}" src="{{ $mainImageSrc }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-opacity duration-200">
                        <div id="modal-detail-main-placeholder-{{ $key }}" class="hidden w-full h-full flex-col items-center justify-center bg-linear-to-br from-slate-100 to-blue-50 dark:from-gray-750 dark:to-gray-800 text-primary-500 p-4 text-center">
                            <svg class="w-10 h-10 mb-1.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                            </svg>
                            <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">{{ $product->name }}</span>
                        </div>
                    @else
                        <img id="modal-detail-main-image-{{ $key }}" src="{{ asset('img/peternakan1.jpeg') }}" alt="{{ $product->name }}" class="hidden w-full h-full object-cover transition-opacity duration-200">
                        <div id="modal-detail-main-placeholder-{{ $key }}" class="w-full h-full flex flex-col items-center justify-center bg-linear-to-br from-slate-100 to-blue-50 dark:from-gray-750 dark:to-gray-800 text-primary-500 p-4 text-center">
                            <svg class="w-10 h-10 mb-1.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                            </svg>
                            <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">Belum ada foto produk</span>
                        </div>
                    @endif

                    <!-- Corner Region & Verification Status Badges -->
                    <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-lg bg-black/65 backdrop-blur-xs text-white text-[10px] font-semibold">
                        {{ $shortRegion }}
                    </span>
                    @if ($product->is_verified)
                        <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full bg-emerald-600/95 text-white text-[10px] font-bold shadow-xs">
                            ✓ Terverifikasi
                        </span>
                    @elseif ($product->isRejected())
                        <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full bg-rose-600/95 text-white text-[10px] font-bold shadow-xs">
                            ✕ Ditolak Admin
                        </span>
                    @else
                        <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full bg-amber-500/95 text-white text-[10px] font-bold shadow-xs">
                            Menunggu Verifikasi
                        </span>
                    @endif
                </div>

                <!-- 3 Clickable Preview Thumbnails -->
                <div class="grid grid-cols-3 gap-2">
                    @foreach($gallerySlides as $idx => $slide)
                        <button type="button"
                            data-modal-key="{{ $key }}"
                            data-type="{{ $slide['type'] }}"
                            data-src="{{ $slide['src'] ?? '' }}"
                            data-alt="{{ $slide['alt'] }}"
                            onclick="selectModalGalleryThumb(this)"
                            class="modal-gallery-thumb-{{ $key }} relative aspect-4/3 rounded-xl overflow-hidden bg-slate-50 dark:bg-gray-750 transition-all cursor-pointer {{ $idx === 0 ? 'border-2 border-primary-700 ring-2 ring-primary-100 dark:ring-primary-900/60' : 'border border-gray-200 dark:border-gray-600 opacity-85 hover:opacity-100' }}">
                            @if($slide['type'] === 'image')
                                <img src="{{ $slide['src'] }}" alt="{{ $slide['alt'] }}" class="w-full h-full object-cover" loading="lazy">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-slate-100 dark:bg-gray-700 text-gray-500 p-1">
                                    <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                                    </svg>
                                    <span class="text-[9px] font-semibold">{{ $slide['label'] }}</span>
                                </div>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Right Column: Title, Rating, Price, Summary, Tags, Variant/Info, Seller Row -->
            <div class="lg:col-span-7 space-y-3.5">
                <div>
                    <h4 class="text-lg sm:text-xl font-extrabold text-gray-900 dark:text-white leading-snug tracking-tight">
                        {{ $product->name }}
                    </h4>

                    <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs">
                        <div class="flex items-center gap-0.5 text-amber-400">
                            @for($star = 0; $star < 5; $star++)
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <span class="font-bold text-gray-900 dark:text-white">4.9</span>
                        <span class="text-gray-400">&bull;</span>
                        <span class="font-semibold text-emerald-700 dark:text-emerald-400">Stok: {{ $product->stock }} {{ $product->unit }}</span>
                        @if($mode === 'admin' && $product->created_at)
                            <span class="text-gray-300 dark:text-gray-600">&bull;</span>
                            <span class="text-[11px] text-gray-500 dark:text-gray-400">Diunggah {{ $product->created_at->format('d M Y, H:i') }}</span>
                        @endif
                    </div>
                </div>

                <!-- Price -->
                <div class="flex flex-wrap items-baseline gap-2">
                    <span class="text-2xl font-extrabold text-primary-700 dark:text-primary-400 tabular-nums">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">/ {{ $product->unit }}</span>
                </div>

                @if($product->isRejected() && $product->rejection_reason)
                    <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 dark:bg-rose-950/40 dark:border-rose-800 text-xs text-rose-700 dark:text-rose-300">
                        <span class="font-bold block mb-0.5">Alasan Penolakan Admin:</span>
                        <span>{{ $product->rejection_reason }}</span>
                    </div>
                @endif

                <!-- Paket Pemesanan Preview -->
                <div class="space-y-1.5">
                    <span class="text-[11px] font-bold text-gray-700 dark:text-gray-300 block">Paket Tersedia</span>
                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach($packageOptions as $optIdx => $pkg)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold {{ $optIdx === 0 ? 'bg-primary-700 text-white shadow-2xs' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 border border-gray-200 dark:border-gray-600' }} {{ $pkg['qty'] > $maxQty ? 'opacity-45' : '' }}">
                                {{ $pkg['label'] }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <!-- Seller Profile Row (Matching Overview Store Card) -->
                <div class="pt-3.5 border-t border-gray-100 dark:border-gray-700 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-full bg-primary-700 text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                            {{ $sellerInitials }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs sm:text-sm font-bold text-gray-900 dark:text-white truncate">{{ $sellerName }}</div>
                            <div class="text-[11px] text-gray-500 dark:text-gray-400 truncate">
                                {{ $sellerPerson }} &bull; {{ $regionName }}
                                @if($mode === 'admin' && $product->seller?->phone_number)
                                    &bull; {{ $product->seller->phone_number }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-[11px] font-semibold shrink-0">
                        Peternak Binaan
                    </span>
                </div>
            </div>

        </div>
    </div>

    <!-- 2. LOWER 2-COLUMN SECTION: DESKRIPSI PRODUK (LEFT) + ULASAN PRODUK (RIGHT) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5 items-start">

        <!-- Left: Deskripsi Produk & Spesifikasi -->
        <div class="lg:col-span-7 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200/90 dark:border-gray-700 p-4 sm:p-5 space-y-3.5 shadow-2xs">
            <h5 class="text-sm sm:text-base font-extrabold text-gray-900 dark:text-white">Deskripsi Produk</h5>

            <div class="space-y-2.5 text-xs sm:text-[13px] text-gray-700 dark:text-gray-200 leading-relaxed text-justify">
                @foreach($descriptionParagraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <!-- Ringkasan Spesifikasi 4-Kotak -->
            <div class="pt-3 border-t border-gray-100 dark:border-gray-700 grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-gray-750 border border-gray-200/80 dark:border-gray-700">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block">Kategori</span>
                    <span class="text-[11px] font-bold text-gray-800 dark:text-gray-100 mt-0.5 block">{{ $categoryName }}</span>
                </div>
                <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-gray-750 border border-gray-200/80 dark:border-gray-700">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block">Sentra</span>
                    <span class="text-[11px] font-bold text-gray-800 dark:text-gray-100 mt-0.5 block">{{ $shortRegion }}</span>
                </div>
                <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-gray-750 border border-gray-200/80 dark:border-gray-700">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 block">Satuan</span>
                    <span class="text-[11px] font-bold text-gray-800 dark:text-gray-100 mt-0.5 block">{{ $product->unit }}</span>
                </div>
                <div class="p-2.5 rounded-xl bg-emerald-50/80 dark:bg-emerald-950/30 border border-emerald-200/80 dark:border-emerald-800">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 block">Kurasi</span>
                    <span class="text-[11px] font-bold text-emerald-800 dark:text-emerald-300 mt-0.5 block">Standar ASUH</span>
                </div>
            </div>
        </div>

        <!-- Right: Ulasan Produk -->
        <div class="lg:col-span-5 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200/90 dark:border-gray-700 p-4 sm:p-5 space-y-3 shadow-2xs">
            <div class="flex items-center justify-between gap-2">
                <h5 class="text-sm sm:text-base font-extrabold text-gray-900 dark:text-white">Ulasan Produk</h5>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-amber-700 dark:text-amber-300 text-[10px] font-bold">
                    ★ 4.9 ({{ $reviews->count() }})
                </span>
            </div>

            <div class="space-y-2.5">
                @foreach($reviews as $review)
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-gray-750 border border-gray-200/70 dark:border-gray-700 space-y-1.5">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full {{ $review['avatar_bg'] }} font-extrabold text-[11px] flex items-center justify-center shrink-0">
                                {{ $review['initials'] }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-bold text-gray-900 dark:text-white truncate">{{ $review['name'] }}</div>
                                <div class="flex items-center gap-1.5">
                                    <div class="flex items-center text-amber-400">
                                        @for($s = 0; $s < 5; $s++)
                                            <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="text-[10px] text-gray-400 tabular-nums">{{ $review['date'] }}</span>
                                </div>
                            </div>
                        </div>
                        <p class="text-[11px] text-gray-600 dark:text-gray-300 leading-relaxed">
                            {{ $review['comment'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</div>
