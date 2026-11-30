@extends('layouts.public')

@section('title', $product->name . ' — Detail Produk Marketplace Peternak Milenial')

@section('content')
@php
    $regionName = $product->region?->name ?? 'Jawa Timur';
    $shortRegion = str_replace(['Kabupaten ', 'Kota '], '', $regionName);
    $categoryName = $product->category?->name ?? 'Komoditas Ternak';
    $sellerName = $product->seller?->peternakProfile?->farm_name ?? $product->seller?->name ?? 'Peternak Binaan Dinas';
    $sellerAddress = $product->seller?->kabupaten ?? $regionName;
    $sellerInitials = collect(explode(' ', trim($sellerName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');

    $buyUrl = auth()->check()
        ? route('marketplace', ['q' => $product->name])
        : route('login', ['intent' => 'beli']);

    $storeFilterUrl = $product->region_id
        ? route('overview.marketplace', ['wilayah' => [$product->region_id]])
        : route('overview.marketplace');

    $mainImageSrc = $product->image_path ? asset('storage/' . $product->image_path) : null;
    $gallerySlides = [
        [
            'type' => $mainImageSrc ? 'image' : 'placeholder',
            'src' => $mainImageSrc,
            'alt' => $product->name . ' — Tampilan Utama',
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
            "Setiap batch produksi dikurasi mengikuti standar mutu ASUH (Aman, Sehat, Utuh, Halal) serta dikemas higienis untuk menjaga kesegaran hingga tiba ke tangan konsumen di berbagai wilayah Jawa Timur."
        );
    }

    $maxQty = max(1, (int) $product->stock);
    $packageOptions = [
        ['label' => '1 ' . $product->unit, 'qty' => 1],
        ['label' => 'Paket 3 ' . $product->unit, 'qty' => 3],
        ['label' => 'Grosir 5 ' . $product->unit, 'qty' => 5],
    ];

    $reviewPages = array_chunk($reviews, 3);
    $totalReviews = count($reviews);
@endphp

<div class="bg-[#faf8ff] py-6 sm:py-8 lg:py-10 px-4 sm:px-6 md:px-8 lg:px-12 border-b border-indigo-100/70">
    <div class="max-w-[1180px] mx-auto space-y-6 sm:space-y-7">

        <!-- 1. TOP BREADCRUMB NAVIGATION (Matching Mockup `< Beranda > Detail Product`) -->
        <nav class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-[#767586]" aria-label="Breadcrumb">
            <a href="{{ route('overview.marketplace') }}"
                class="w-8 h-8 rounded-full bg-white border border-indigo-100 hover:border-indigo-300 text-[#2a14b4] flex items-center justify-center shadow-2xs transition-colors shrink-0"
                title="Kembali ke Overview Marketplace">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </a>
            <a href="{{ route('landing') }}" class="hover:text-[#2a14b4] transition-colors">Beranda</a>
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
            <a href="{{ route('overview.marketplace') }}" class="hover:text-[#2a14b4] transition-colors">Marketplace</a>
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
            <span class="font-bold text-[#131b2e] truncate">Detail Produk</span>
        </nav>

        <!-- 2. UPPER PRODUCT SHOWCASE (Gallery Left + Info/Order Actions/Seller Right) -->
        <section class="bg-white rounded-2xl sm:rounded-3xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] p-5 sm:p-7 lg:p-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-9 items-start">

                <!-- LEFT: MAIN IMAGE & 3-THUMBNAIL STRIP -->
                <div class="lg:col-span-5 space-y-3">
                    <div class="relative aspect-4/3 w-full rounded-2xl bg-slate-50 border border-indigo-100/80 overflow-hidden shadow-2xs">
                        @if($mainImageSrc)
                            <img id="detail-main-image" src="{{ $mainImageSrc }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover transition-opacity duration-200">
                            <div id="detail-main-placeholder" class="hidden w-full h-full flex-col items-center justify-center bg-linear-to-br from-slate-100 to-indigo-50 text-indigo-400 p-6 text-center">
                                <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                                </svg>
                                <span class="text-xs font-semibold text-slate-600">{{ $product->name }}</span>
                            </div>
                        @else
                            <img id="detail-main-image" src="{{ asset('img/peternakan1.jpeg') }}" alt="{{ $product->name }}"
                                class="hidden w-full h-full object-cover transition-opacity duration-200">
                            <div id="detail-main-placeholder" class="w-full h-full flex flex-col items-center justify-center bg-linear-to-br from-slate-100 to-indigo-50 text-indigo-400 p-6 text-center">
                                <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                                </svg>
                                <span class="text-xs font-semibold text-slate-600">Komoditas Peternak Jatim</span>
                            </div>
                        @endif

                        <!-- Top-Left & Top-Right Brand Badges -->
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-black/65 backdrop-blur-xs text-white text-[11px] font-semibold">
                            {{ $shortRegion }}
                        </span>
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-emerald-600/95 text-white text-[11px] font-bold shadow-xs">
                            ✓ Terverifikasi Dinas
                        </span>
                    </div>

                    <!-- 3 Gallery Thumbnails -->
                    <div class="grid grid-cols-3 gap-2.5 sm:gap-3">
                        @foreach($gallerySlides as $idx => $slide)
                            <button type="button"
                                data-type="{{ $slide['type'] }}"
                                data-src="{{ $slide['src'] ?? '' }}"
                                data-alt="{{ $slide['alt'] }}"
                                onclick="selectGalleryThumb(this)"
                                class="gallery-thumb relative aspect-4/3 rounded-xl overflow-hidden bg-slate-50 transition-all cursor-pointer {{ $idx === 0 ? 'border-2 border-indigo-700 ring-2 ring-indigo-100' : 'border border-indigo-100 hover:border-indigo-300 opacity-85 hover:opacity-100' }}">
                                @if($slide['type'] === 'image')
                                    <img src="{{ $slide['src'] }}" alt="{{ $slide['alt'] }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center bg-linear-to-br from-slate-100 to-indigo-50 text-indigo-500 p-2">
                                        <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                                        </svg>
                                        <span class="text-[10px] font-semibold text-slate-600">{{ $slide['label'] }}</span>
                                    </div>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- RIGHT: PRODUCT TITLE, RATING, PRICE, SUMMARY, TAGS, VARIANT/QTY/CTA, SELLER -->
                <div class="lg:col-span-7 space-y-4">
                    <div>
                        <h1 class="text-xl sm:text-2xl lg:text-[28px] font-extrabold text-[#131b2e] leading-snug tracking-tight">
                            {{ $product->name }}
                        </h1>

                        <!-- Star Rating & Review Summary -->
                        <div class="mt-2 flex flex-wrap items-center gap-2.5 text-xs">
                            <div class="flex items-center gap-0.5 text-amber-400" aria-label="Rating 4.9 dari 5">
                                @for($star = 0; $star < 5; $star++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <span class="font-bold text-[#131b2e]">4.9</span>
                            <a href="#ulasan-produk" class="font-semibold text-indigo-700 hover:underline">{{ $totalReviews }} Ulasan</a>
                            <span class="text-slate-300">&bull;</span>
                            <span class="font-semibold text-emerald-700">Stok Tersedia: {{ $product->stock }} {{ $product->unit }}</span>
                        </div>
                    </div>

                    <!-- Price Row -->
                    <div class="flex flex-wrap items-baseline gap-2.5">
                        <span class="text-2xl sm:text-3xl font-extrabold text-[#013a85] tabular-nums">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                        <span class="text-xs sm:text-sm font-medium text-[#767586]">per {{ $product->unit }}</span>
                        <span id="detail-subtotal-pill" class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#faf8ff] border border-indigo-100 text-indigo-700 tabular-nums">
                            Total: Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- Short Summary Paragraph -->
                    <p class="text-xs sm:text-sm text-[#464554] leading-relaxed">
                        {{ Str::limit($descriptionParagraphs->first(), 230) }}
                    </p>

                    <!-- 3 Domain Pill Tags (Matching Mockup's 3 Mint Tags) -->
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                            {{ $regionName }}
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-[#eaedff] text-[#2a14b4] border border-indigo-200/70">
                            {{ $categoryName }}
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                            Standar Mutu ASUH
                        </span>
                    </div>

                    <!-- Package / Unit Variant Selector (Matching Mockup `Ukuran: 20g 40g 120g`) -->
                    <div class="space-y-2 pt-1">
                        <span class="text-xs font-bold text-[#131b2e] block">Paket Pemesanan</span>
                        <div class="flex flex-wrap items-center gap-2">
                            @foreach($packageOptions as $optIdx => $pkg)
                                @php $isAvailablePkg = $pkg['qty'] <= $maxQty; @endphp
                                <button type="button"
                                    onclick="selectPackageQty(this, {{ $pkg['qty'] }})"
                                    {{ $isAvailablePkg ? '' : 'disabled' }}
                                    class="pkg-pill px-3.5 py-1.5 rounded-full text-xs font-bold transition-all cursor-pointer disabled:opacity-45 disabled:cursor-not-allowed {{ $optIdx === 0 ? 'bg-indigo-700 text-white shadow-xs' : 'bg-[#faf8ff] border border-indigo-100 text-[#464554] hover:border-indigo-300 hover:text-[#2a14b4]' }}">
                                    {{ $pkg['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Quantity Stepper + Tambah Keranjang + Beli Sekarang -->
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <div class="inline-flex items-center rounded-full border border-indigo-200 bg-white h-10.5 px-1.5 shadow-2xs">
                            <button type="button" onclick="adjustDetailQty(-1)"
                                class="w-8 h-8 rounded-full flex items-center justify-center text-[#464554] hover:bg-[#eaedff] hover:text-[#2a14b4] font-bold transition cursor-pointer"
                                aria-label="Kurangi jumlah">
                                &minus;
                            </button>
                            <input type="number" id="detail-qty-input" value="1" min="1" max="{{ $maxQty }}"
                                oninput="syncSubtotalDisplay()"
                                class="w-11 text-center text-xs sm:text-sm font-extrabold text-[#131b2e] border-0 focus:ring-0 bg-transparent tabular-nums [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                aria-label="Jumlah pembelian">
                            <button type="button" onclick="adjustDetailQty(1)"
                                class="w-8 h-8 rounded-full flex items-center justify-center text-[#464554] hover:bg-[#eaedff] hover:text-[#2a14b4] font-bold transition cursor-pointer"
                                aria-label="Tambah jumlah">
                                +
                            </button>
                        </div>

                        <a href="{{ $buyUrl }}"
                            class="inline-flex items-center justify-center gap-2 h-10.5 px-5 rounded-full bg-[#eaedff] hover:bg-indigo-100 border border-indigo-200 text-[#2a14b4] text-xs sm:text-sm font-bold transition-all active:scale-[0.98]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                            </svg>
                            <span>Tambah Keranjang</span>
                        </a>

                        <a href="{{ $buyUrl }}"
                            class="inline-flex items-center justify-center gap-2 h-10.5 px-6 rounded-full bg-indigo-700 hover:bg-indigo-800 text-white text-xs sm:text-sm font-bold shadow-sm transition-all active:scale-[0.98]">
                            <span>Beli Sekarang</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>

                    @guest
                        <p class="text-[11px] text-[#767586]">
                            Pembelian komoditas memerlukan akun terverifikasi. Klik <span class="font-semibold text-indigo-700">Tambah Keranjang</span> atau <span class="font-semibold text-indigo-700">Beli Sekarang</span> untuk masuk terlebih dahulu.
                        </p>
                    @endguest

                    <!-- Seller Profile Bar (Matching Mockup Store Row) -->
                    <div class="pt-4 border-t border-indigo-50 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-full bg-indigo-700 text-white font-extrabold text-sm flex items-center justify-center shrink-0 shadow-2xs">
                                {{ $sellerInitials ?: 'PM' }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-[#131b2e] truncate">{{ $sellerName }}</div>
                                <div class="text-xs text-[#767586] truncate">{{ $sellerAddress }} &bull; Peternak Milenial Terverifikasi</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 shrink-0">
                            <a href="{{ $buyUrl }}"
                                class="inline-flex flex-col items-center gap-0.5 px-3 py-1.5 rounded-xl border border-indigo-100 bg-[#faf8ff] hover:bg-[#eaedff] text-[#2a14b4] transition-colors"
                                title="Hubungi Peternak">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                                </svg>
                                <span class="text-[10px] font-bold">Hubungi Toko</span>
                            </a>

                            <a href="{{ $storeFilterUrl }}"
                                class="inline-flex flex-col items-center gap-0.5 px-3 py-1.5 rounded-xl border border-indigo-100 bg-[#faf8ff] hover:bg-[#eaedff] text-[#2a14b4] transition-colors"
                                title="Lihat Produk Wilayah {{ $shortRegion }}">
                                <svg class="w-4 h-4 text-indigo-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
                                </svg>
                                <span class="text-[10px] font-bold">Lihat Sentra</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- 3. LOWER 2-COLUMN SECTION: DESKRIPSI PRODUK (LEFT) + ULASAN PRODUK (RIGHT) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left Column: Deskripsi Produk -->
            <section class="lg:col-span-7 bg-white rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] p-6 sm:p-7 space-y-4">
                <h2 class="text-lg sm:text-xl font-extrabold text-[#131b2e] tracking-tight">Deskripsi Produk</h2>

                <div class="space-y-3.5 text-xs sm:text-sm text-[#464554] leading-relaxed">
                    @foreach($descriptionParagraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <!-- Ringkasan Spesifikasi Produk -->
                <div class="pt-4 mt-2 border-t border-indigo-50 grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="p-3 rounded-xl bg-[#faf8ff] border border-indigo-100/80">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#767586] block">Kategori</span>
                        <span class="text-xs font-bold text-[#131b2e] mt-0.5 block">{{ $categoryName }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-[#faf8ff] border border-indigo-100/80">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#767586] block">Asal Sentra</span>
                        <span class="text-xs font-bold text-[#131b2e] mt-0.5 block">{{ $shortRegion }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-[#faf8ff] border border-indigo-100/80">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#767586] block">Satuan</span>
                        <span class="text-xs font-bold text-[#131b2e] mt-0.5 block">{{ $product->unit }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/80">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 block">Kurasi Dinas</span>
                        <span class="text-xs font-bold text-emerald-800 mt-0.5 block">ASUH Terverifikasi</span>
                    </div>
                </div>
            </section>

            <!-- Right Column: Ulasan Produk with Circular Pagination -->
            <section id="ulasan-produk" class="lg:col-span-5 bg-white rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] p-6 sm:p-7 space-y-5">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg sm:text-xl font-extrabold text-[#131b2e] tracking-tight">Ulasan Produk</h2>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-800 text-[11px] font-bold">
                        <span>★ 4.9</span>
                        <span class="text-amber-600/80 font-medium">({{ $totalReviews }})</span>
                    </span>
                </div>

                <!-- Review Cards Container (Paginated in Chunks of 3) -->
                <div class="space-y-3">
                    @foreach($reviewPages as $pageIndex => $pageReviews)
                        <div class="review-page space-y-3 {{ $pageIndex === 0 ? '' : 'hidden' }}" data-review-page="{{ $pageIndex + 1 }}">
                            @foreach($pageReviews as $review)
                                <article class="p-3.5 rounded-xl bg-[#faf8ff] border border-indigo-100/80 space-y-2 transition-colors">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <div class="w-9 h-9 rounded-full {{ $review['avatar_bg'] }} font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ $review['initials'] }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="text-xs font-bold text-[#131b2e] truncate">{{ $review['name'] }}</div>
                                                <div class="flex items-center gap-1.5 mt-0.5">
                                                    <div class="flex items-center text-amber-400">
                                                        @for($s = 0; $s < $review['rating']; $s++)
                                                            <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20">
                                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                            </svg>
                                                        @endfor
                                                    </div>
                                                    <span class="text-[10px] text-[#767586] tabular-nums">{{ $review['date'] }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="button" onclick="toggleReviewHelpful(this)"
                                            class="helpful-btn inline-flex items-center gap-1 text-slate-400 hover:text-rose-500 transition-colors cursor-pointer shrink-0 pt-0.5"
                                            aria-label="Sukai ulasan ini">
                                            <svg class="w-4 h-4 heart-icon" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                            </svg>
                                        </button>
                                    </div>

                                    <p class="text-xs text-[#464554] leading-relaxed">
                                        {{ $review['comment'] }}
                                    </p>
                                </article>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <!-- Centered Circular Pagination (Matching Mockup `< 1 2 >`) -->
                @if(count($reviewPages) > 1)
                    <nav class="flex items-center justify-center gap-2 pt-1" aria-label="Navigasi Halaman Ulasan">
                        <button type="button" id="review-prev-btn" onclick="changeReviewPage(currentReviewPage - 1)"
                            class="w-8 h-8 rounded-full flex items-center justify-center border border-indigo-100 bg-white text-slate-400 hover:bg-[#e2e7ff] hover:text-[#2a14b4] disabled:opacity-45 disabled:cursor-not-allowed transition-colors cursor-pointer"
                            aria-label="Ulasan sebelumnya">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                        </button>

                        @foreach($reviewPages as $pIdx => $pageChunk)
                            <button type="button" onclick="changeReviewPage({{ $pIdx + 1 }})"
                                data-review-btn="{{ $pIdx + 1 }}"
                                class="review-page-btn w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors cursor-pointer {{ $pIdx === 0 ? 'bg-indigo-700 text-white shadow-xs' : 'bg-white border border-indigo-100 text-[#464554] hover:bg-[#e2e7ff] hover:text-[#2a14b4]' }}">
                                {{ $pIdx + 1 }}
                            </button>
                        @endforeach

                        <button type="button" id="review-next-btn" onclick="changeReviewPage(currentReviewPage + 1)"
                            class="w-8 h-8 rounded-full flex items-center justify-center border border-indigo-200 bg-white text-[#2a14b4] hover:bg-[#e2e7ff] disabled:opacity-45 disabled:cursor-not-allowed transition-colors cursor-pointer"
                            aria-label="Ulasan berikutnya">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </nav>
                @endif
            </section>
        </div>

        <!-- 4. RELATED VERIFIED PRODUCTS IN JATIM -->
        @if($relatedProducts->isNotEmpty())
            <section class="pt-2 space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base sm:text-lg font-extrabold text-[#131b2e] tracking-tight">Komoditas Ternak Lainnya</h2>
                    <a href="{{ route('overview.marketplace') }}" class="text-xs font-bold text-indigo-700 hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                    @foreach($relatedProducts as $rel)
                        <article class="bg-white rounded-2xl border border-indigo-100/90 shadow-2xs hover:shadow-md hover:border-indigo-300 transition-all p-3 flex flex-col justify-between group">
                            <div>
                                <a href="{{ route('overview.marketplace.show', $rel) }}" class="block relative aspect-4/3 w-full rounded-xl bg-slate-100 overflow-hidden mb-3">
                                    @if($rel->image_path)
                                        <img src="{{ asset('storage/' . $rel->image_path) }}" alt="{{ $rel->name }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center bg-linear-to-br from-slate-100 to-indigo-50 text-indigo-400">
                                            <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                                            </svg>
                                            <span class="text-[11px] font-medium text-slate-500">Produk Ternak</span>
                                        </div>
                                    @endif
                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-black/60 backdrop-blur-xs text-white text-[10px] font-semibold">
                                        {{ str_replace(['Kabupaten ', 'Kota '], '', $rel->region?->name ?? 'Jatim') }}
                                    </span>
                                    <span class="absolute top-2 right-2 px-2 py-0.5 rounded-full bg-emerald-600/95 text-white text-[10px] font-bold shadow-xs">
                                        ✓ Dinas
                                    </span>
                                </a>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-700 block">
                                    {{ $rel->category?->name ?? 'Komoditas' }}
                                </span>
                                <h3 class="font-bold text-sm text-[#131b2e] line-clamp-1 mt-0.5 group-hover:text-indigo-700 transition-colors">
                                    <a href="{{ route('overview.marketplace.show', $rel) }}" class="hover:underline">
                                        {{ $rel->name }}
                                    </a>
                                </h3>
                            </div>
                            <div class="mt-3 pt-2.5 border-t border-indigo-50 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="font-extrabold text-[#013a85] text-sm sm:text-base tabular-nums block leading-tight">
                                        Rp {{ number_format($rel->price, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] text-[#767586]">per {{ $rel->unit }}</span>
                                </div>
                                <a href="{{ route('overview.marketplace.show', $rel) }}"
                                    class="px-3 py-1.5 rounded-xl bg-[#eaedff] hover:bg-indigo-100 text-[#2a14b4] text-[11px] font-bold transition-colors shrink-0">
                                    Detail
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

    </div>
</div>

@push('scripts')
<script>
    const unitPrice = {{ (float) $product->price }};
    const maxProductStock = {{ $maxQty }};
    const totalReviewPages = {{ count($reviewPages) }};
    let currentReviewPage = 1;

    function selectGalleryThumb(buttonEl) {
        const type = buttonEl.dataset.type || 'placeholder';
        const src = buttonEl.dataset.src || '';
        const altText = buttonEl.dataset.alt || '';
        const mainImg = document.getElementById('detail-main-image');
        const mainPlaceholder = document.getElementById('detail-main-placeholder');

        document.querySelectorAll('.gallery-thumb').forEach((btn) => {
            btn.className = 'gallery-thumb relative aspect-4/3 rounded-xl overflow-hidden bg-slate-50 transition-all cursor-pointer border border-indigo-100 hover:border-indigo-300 opacity-85 hover:opacity-100';
        });
        buttonEl.className = 'gallery-thumb relative aspect-4/3 rounded-xl overflow-hidden bg-slate-50 transition-all cursor-pointer border-2 border-indigo-700 ring-2 ring-indigo-100';

        if (type === 'image' && src) {
            if (mainImg) {
                mainImg.src = src;
                mainImg.alt = altText || mainImg.alt;
                mainImg.classList.remove('hidden');
            }
            if (mainPlaceholder) {
                mainPlaceholder.classList.add('hidden');
                mainPlaceholder.classList.remove('flex');
            }
        } else {
            if (mainImg) {
                mainImg.classList.add('hidden');
            }
            if (mainPlaceholder) {
                mainPlaceholder.classList.remove('hidden');
                mainPlaceholder.classList.add('flex');
            }
        }
    }

    function selectPackageQty(buttonEl, qty) {
        document.querySelectorAll('.pkg-pill').forEach((btn) => {
            btn.className = 'pkg-pill px-3.5 py-1.5 rounded-full text-xs font-bold transition-all cursor-pointer disabled:opacity-45 disabled:cursor-not-allowed bg-[#faf8ff] border border-indigo-100 text-[#464554] hover:border-indigo-300 hover:text-[#2a14b4]';
        });
        buttonEl.className = 'pkg-pill px-3.5 py-1.5 rounded-full text-xs font-bold transition-all cursor-pointer disabled:opacity-45 disabled:cursor-not-allowed bg-indigo-700 text-white shadow-xs';

        const qtyInput = document.getElementById('detail-qty-input');
        if (qtyInput) {
            qtyInput.value = Math.min(qty, maxProductStock);
            syncSubtotalDisplay();
        }
    }

    function adjustDetailQty(delta) {
        const qtyInput = document.getElementById('detail-qty-input');
        if (!qtyInput) return;

        const current = parseInt(qtyInput.value || '1', 10);
        const nextVal = Math.max(1, Math.min(maxProductStock, (Number.isNaN(current) ? 1 : current) + delta));
        qtyInput.value = nextVal;
        syncSubtotalDisplay();
    }

    function syncSubtotalDisplay() {
        const qtyInput = document.getElementById('detail-qty-input');
        const subtotalPill = document.getElementById('detail-subtotal-pill');
        if (!qtyInput || !subtotalPill) return;

        let qty = parseInt(qtyInput.value || '1', 10);
        if (Number.isNaN(qty) || qty < 1) qty = 1;
        if (qty > maxProductStock) {
            qty = maxProductStock;
            qtyInput.value = qty;
        }

        const total = Math.round(unitPrice * qty);
        subtotalPill.textContent = `Total: Rp ${total.toLocaleString('id-ID')}`;
    }

    function changeReviewPage(page) {
        if (page < 1 || page > totalReviewPages) return;
        currentReviewPage = page;

        document.querySelectorAll('.review-page').forEach((pane) => {
            const panePage = parseInt(pane.dataset.reviewPage || '1', 10);
            pane.classList.toggle('hidden', panePage !== currentReviewPage);
        });

        document.querySelectorAll('.review-page-btn').forEach((btn) => {
            const btnPage = parseInt(btn.dataset.reviewBtn || '1', 10);
            if (btnPage === currentReviewPage) {
                btn.className = 'review-page-btn w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors cursor-pointer bg-indigo-700 text-white shadow-xs';
            } else {
                btn.className = 'review-page-btn w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors cursor-pointer bg-white border border-indigo-100 text-[#464554] hover:bg-[#e2e7ff] hover:text-[#2a14b4]';
            }
        });

        const prevBtn = document.getElementById('review-prev-btn');
        const nextBtn = document.getElementById('review-next-btn');
        if (prevBtn) prevBtn.disabled = currentReviewPage <= 1;
        if (nextBtn) nextBtn.disabled = currentReviewPage >= totalReviewPages;
    }

    function toggleReviewHelpful(btn) {
        const icon = btn.querySelector('.heart-icon');
        if (!icon) return;
        const isActive = btn.dataset.liked === '1';
        btn.dataset.liked = isActive ? '0' : '1';
        btn.classList.toggle('text-rose-500', !isActive);
        btn.classList.toggle('text-slate-400', isActive);
        icon.setAttribute('fill', !isActive ? 'currentColor' : 'none');
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (totalReviewPages > 1) {
            changeReviewPage(1);
        }
    });
</script>
@endpush
@endsection
