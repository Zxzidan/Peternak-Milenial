@extends('layouts.public')

@section('title', 'Overview Marketplace — Peternak Milenial Dinas Peternakan Jawa Timur')

@section('content')
@php
    $hasActiveFilters = request()->filled('q')
        || ! empty($selectedCategories)
        || ! empty($selectedRegions)
        || request()->filled('min_price')
        || request()->filled('max_price')
        || ($selectedSort && $selectedSort !== 'terbaru');
@endphp

<div class="bg-[#faf8ff] py-6 sm:py-8 lg:py-10 px-4 sm:px-6 md:px-8 lg:px-12 border-b border-indigo-100/70">
    <div class="max-w-[1180px] mx-auto space-y-6 sm:space-y-8">

        <!-- 1. TOP PROMO BANNER (MATCHING WEBSITE NAVY-INDIGO THEME) -->
        <section class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-linear-to-r from-[#1e1b4b] via-indigo-900 to-[#2a14b4] text-white shadow-[0_14px_34px_-12px_rgba(42,20,180,0.32)] p-6 sm:p-8 lg:p-9">
            <div class="pointer-events-none absolute -right-12 -top-12 w-64 h-64 rounded-full bg-indigo-400/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -left-10 -bottom-12 w-56 h-56 rounded-full bg-white/10 blur-3xl"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="max-w-2xl space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-white/15 text-white border border-white/25">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-300"></span>
                            MARKETPLACE PETERNAK MILENIAL
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/15 text-indigo-100 border border-white/20">
                            {{ $verifiedProductsCount }} Produk Terverifikasi Dinas
                        </span>
                    </div>

                    <h1 class="font-extrabold text-white text-2xl sm:text-3xl lg:text-[34px] tracking-tight leading-tight">
                        Komoditas Ternak Segar &amp; Olahan Langsung dari Peternak Jatim
                    </h1>

                    <p class="text-xs sm:text-sm text-indigo-100/95 leading-relaxed max-w-xl">
                        Kurasi standar mutu ASUH oleh Dinas Peternakan Provinsi Jawa Timur dengan dukungan pengiriman berpendingin (<em>cold chain</em>).
                    </p>
                </div>

                <!-- Right CTA (Matching Mockup Banner Right) -->
                <div class="shrink-0">
                    <a href="{{ auth()->check() ? route('marketplace') : route('login', ['intent' => 'beli']) }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-white hover:bg-[#faf8ff] text-[#2a14b4] font-extrabold text-xs sm:text-sm shadow-sm transition-all active:scale-[0.98] whitespace-nowrap">
                        <span>Beli Sekarang</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- 2. SHOP WORKSPACE: LEFT FILTER SIDEBAR + RIGHT SEARCH & 3-COL PRODUCT GRID -->
        <form method="GET" action="{{ route('overview.marketplace') }}" class="flex flex-col lg:flex-row items-start gap-6 lg:gap-7">

            <!-- LEFT SIDEBAR: FILTERS (MATCHING MOCKUP) -->
            <aside class="w-full lg:w-64 xl:w-72 shrink-0 bg-white rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] p-5 space-y-5">
                <div class="flex items-center justify-between pb-3.5 border-b border-indigo-50">
                    <div class="flex items-center gap-2 text-[#131b2e]">
                        <svg class="w-4.5 h-4.5 text-indigo-700" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" />
                        </svg>
                        <h2 class="text-base font-extrabold tracking-tight">Filters</h2>
                    </div>
                    @if($hasActiveFilters)
                        <a href="{{ route('overview.marketplace') }}" class="text-[11px] font-bold text-indigo-700 hover:underline">
                            Reset
                        </a>
                    @endif
                </div>

                <!-- Filter Group 1: Kategori Komoditas -->
                <div class="space-y-2.5">
                    <h3 class="text-xs font-bold text-[#131b2e]">Kategori Komoditas</h3>
                    <div class="space-y-2">
                        @foreach($categories as $category)
                            <label class="flex items-center justify-between gap-2 text-xs text-[#464554] hover:text-[#2a14b4] cursor-pointer select-none">
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <input
                                        type="checkbox"
                                        name="kategori[]"
                                        value="{{ $category->slug }}"
                                        {{ in_array($category->slug, $selectedCategories, true) ? 'checked' : '' }}
                                        onchange="this.form.submit()"
                                        class="w-4 h-4 rounded border-indigo-200 text-indigo-700 focus:ring-indigo-600/30 cursor-pointer"
                                    >
                                    <span class="truncate font-medium">{{ $category->name }}</span>
                                </span>
                                <span class="text-[11px] font-semibold text-[#767586] tabular-nums">{{ $category->products_count }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Filter Group 2: Wilayah Sentra -->
                <div class="space-y-2.5 pt-4 border-t border-indigo-50">
                    <h3 class="text-xs font-bold text-[#131b2e]">Wilayah Sentra (Jatim)</h3>
                    <div class="space-y-2 max-h-44 overflow-y-auto pr-1">
                        @foreach($regions as $region)
                            <label class="flex items-center gap-2.5 text-xs text-[#464554] hover:text-[#2a14b4] cursor-pointer select-none">
                                <input
                                    type="checkbox"
                                    name="wilayah[]"
                                    value="{{ $region->id }}"
                                    {{ in_array((string) $region->id, $selectedRegions, true) ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                    class="w-4 h-4 rounded border-indigo-200 text-indigo-700 focus:ring-indigo-600/30 cursor-pointer"
                                >
                                <span class="truncate font-medium">{{ str_replace(['Kabupaten ', 'Kota '], '', $region->name) }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Filter Group 3: Batas Harga -->
                <div class="space-y-2.5 pt-4 border-t border-indigo-50">
                    <h3 class="text-xs font-bold text-[#131b2e]">Batas Harga (Rp)</h3>
                    <div class="grid grid-cols-2 gap-2">
                        <input
                            type="number"
                            name="min_price"
                            value="{{ request('min_price') }}"
                            placeholder="Min"
                            min="0"
                            class="w-full px-2.5 py-2 rounded-lg border border-indigo-100 bg-[#faf8ff] text-xs text-[#131b2e] placeholder-[#767586] focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600/30"
                        >
                        <input
                            type="number"
                            name="max_price"
                            value="{{ request('max_price') }}"
                            placeholder="Maks"
                            min="0"
                            class="w-full px-2.5 py-2 rounded-lg border border-indigo-100 bg-[#faf8ff] text-xs text-[#131b2e] placeholder-[#767586] focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600/30"
                        >
                    </div>
                    <button type="submit"
                        class="w-full py-2.5 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white text-xs font-bold shadow-xs transition-colors cursor-pointer">
                        Terapkan
                    </button>
                </div>

                <!-- Filter Group 4: Urutkan -->
                <div class="space-y-2 pt-4 border-t border-indigo-50">
                    <h3 class="text-xs font-bold text-[#131b2e]">Urutkan Harga</h3>
                    <div class="space-y-1.5 text-xs text-[#464554]">
                        @foreach(['terbaru' => 'Terbaru', 'termurah' => 'Harga Termurah', 'termahal' => 'Harga Termahal'] as $sortKey => $sortLabel)
                            <label class="flex items-center gap-2.5 cursor-pointer hover:text-[#2a14b4]">
                                <input
                                    type="radio"
                                    name="sort"
                                    value="{{ $sortKey }}"
                                    {{ $selectedSort === $sortKey ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                    class="w-3.5 h-3.5 border-indigo-200 text-indigo-700 focus:ring-indigo-600/30 cursor-pointer"
                                >
                                <span class="font-medium">{{ $sortLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </aside>

            <!-- RIGHT CONTENT AREA: SEARCH BAR + 3-COLUMN PRODUCT GRID + PAGINATION -->
            <div class="flex-1 min-w-0 w-full space-y-5">

                <!-- Top Search Toolbar (Matching Mockup Search Bar) -->
                <div class="bg-white rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] p-3 sm:p-3.5 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    <div class="relative flex-1">
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Ketik pencarianmu (susu segar, telur bebek, daging, pakan)..."
                            class="w-full h-10 pl-3.5 pr-4 rounded-xl border border-indigo-100 bg-[#faf8ff] text-xs sm:text-sm text-[#131b2e] placeholder-[#767586] focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-600/30 transition"
                        >
                    </div>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-1.5 h-10 px-5 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white text-xs font-bold shadow-xs transition-colors cursor-pointer shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <span>Cari</span>
                    </button>
                </div>

                <!-- 3-Column Product Card Grid (Clean Mockup Card Style) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-5">
                    @forelse($products as $product)
                        <article class="bg-white rounded-2xl border border-indigo-100/90 shadow-2xs hover:shadow-md hover:border-indigo-300 transition-all p-3 flex flex-col justify-between group">
                            <div>
                                <!-- Square / 4:3 Image Area with Corner Badges -->
                                <a href="{{ route('overview.marketplace.show', $product) }}" class="block relative aspect-4/3 w-full rounded-xl bg-slate-100 overflow-hidden mb-3" title="Lihat detail {{ $product->name }}">
                                    @if($product->image_path)
                                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                                        <div class="absolute inset-0 bg-linear-to-t from-black/40 via-transparent to-transparent pointer-events-none"></div>
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center bg-linear-to-br from-slate-100 to-indigo-50 text-indigo-400">
                                            <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                                            </svg>
                                            <span class="text-[11px] font-medium text-slate-500">Produk Ternak</span>
                                        </div>
                                    @endif

                                    <!-- Top-Left Region Tag -->
                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-black/60 backdrop-blur-xs text-white text-[10px] font-semibold">
                                        {{ str_replace(['Kabupaten ', 'Kota '], '', $product->region?->name ?? 'Jatim') }}
                                    </span>

                                    <!-- Top-Right Verified Badge (Mirroring Mockup Green Corner Badge) -->
                                    <span class="absolute top-2 right-2 px-2 py-0.5 rounded-full bg-emerald-600/95 text-white text-[10px] font-bold shadow-xs">
                                        ✓ Dinas
                                    </span>
                                </a>

                                <!-- Compact Info -->
                                <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-700 block">
                                    {{ $product->category?->name ?? 'Komoditas' }}
                                </span>
                                <h3 class="font-bold text-sm text-[#131b2e] line-clamp-1 mt-0.5 group-hover:text-indigo-700 transition-colors" title="{{ $product->name }}">
                                    <a href="{{ route('overview.marketplace.show', $product) }}" class="hover:underline">
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                <p class="text-[11px] text-[#767586] mt-0.5 truncate">
                                    {{ $product->seller?->name ?? 'Peternak Binaan' }} · Stok {{ $product->stock }}
                                </p>
                            </div>

                            <!-- Bottom Price + Compact Cart Action Button (Mirroring Mockup Card Footer) -->
                            <div class="mt-3 pt-2.5 border-t border-indigo-50 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="font-extrabold text-[#013a85] text-sm sm:text-base tabular-nums block leading-tight">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] text-[#767586]">per {{ $product->unit }}</span>
                                </div>

                                <a href="{{ auth()->check() ? route('marketplace', ['q' => $product->name]) : route('login', ['intent' => 'beli']) }}"
                                    class="w-9 h-9 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white flex items-center justify-center shadow-xs transition-all active:scale-95 shrink-0"
                                    title="{{ auth()->check() ? 'Beli '.$product->name.' di Marketplace' : 'Masuk untuk membeli '.$product->name }}">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full py-12 px-6 text-center bg-white rounded-2xl border border-indigo-100/90 space-y-3">
                            <p class="text-sm font-semibold text-[#131b2e]">Produk tidak ditemukan dengan filter saat ini.</p>
                            <p class="text-xs text-[#767586]">Coba ubah kata kunci pencarian atau reset filter kategori &amp; wilayah.</p>
                            <a href="{{ route('overview.marketplace') }}" class="inline-flex px-4 py-2 rounded-xl bg-indigo-700 text-white text-xs font-bold hover:bg-indigo-800 transition-colors">
                                Tampilkan Semua Produk
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Circular Centered Pagination (Matching Mockup `< 1 2 3 >`) -->
                @if($products->hasPages())
                    <nav class="flex items-center justify-center gap-2 pt-3" aria-label="Navigasi Halaman Produk">
                        @if($products->onFirstPage())
                            <span class="w-9 h-9 rounded-full flex items-center justify-center border border-indigo-100 text-slate-300 cursor-not-allowed bg-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                            </span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="w-9 h-9 rounded-full flex items-center justify-center border border-indigo-200 bg-white text-[#2a14b4] hover:bg-[#e2e7ff] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                            </a>
                        @endif

                        @for($page = 1; $page <= $products->lastPage(); $page++)
                            @if($page === $products->currentPage())
                                <span class="w-9 h-9 rounded-full flex items-center justify-center bg-indigo-700 text-white text-xs font-bold shadow-xs">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $products->url($page) }}" class="w-9 h-9 rounded-full flex items-center justify-center bg-white border border-indigo-100 text-[#464554] hover:bg-[#e2e7ff] hover:text-[#2a14b4] text-xs font-semibold transition-colors">
                                    {{ $page }}
                                </a>
                            @endif
                        @endfor

                        @if($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="w-9 h-9 rounded-full flex items-center justify-center border border-indigo-200 bg-white text-[#2a14b4] hover:bg-[#e2e7ff] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        @else
                            <span class="w-9 h-9 rounded-full flex items-center justify-center border border-indigo-100 text-slate-300 cursor-not-allowed bg-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </span>
                        @endif
                    </nav>
                @endif

            </div>
        </form>
    </div>
</div>
@endsection
