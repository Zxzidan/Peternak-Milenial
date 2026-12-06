@extends('layouts.public')

@section('title', 'Overview Layanan Terpadu — Peternak Milenial Dinas Peternakan Jawa Timur')

@section('content')
    @php
        $heroPrices = $latestPrices->take(2);
        $exhibitionCovers = [
            'img/hiasan baru 1.jpg',
            'img/hiasan baru 3.jpg',
            'img/peternakan2.webp',
        ];
    @endphp

    <!-- 1. EDITORIAL SPLIT HERO + INTEGRATED SERVICE INDICATORS -->
    <section class="bg-white border-b border-slate-200/80 px-4 sm:px-6 md:px-8 lg:px-12 pt-8 pb-12 sm:pt-10 sm:pb-14 lg:pt-12 lg:pb-16">
        <div class="max-w-[1180px] mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <!-- Left: Headline, Value & Quiet Metrics Strip -->
                <div class="lg:col-span-6 space-y-6">
                    <div class="space-y-4">
                        <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-semibold text-slate-900 tracking-[-0.025em] leading-[1.15]">
                            Kesehatan Hewan, Rujukan Harga &amp; Agenda Pameran
                        </h1>

                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                            Integrasi layanan telemedisin dokter hewan Puskeswan, pencatatan populasi E-Tag, pantauan harga komoditas Jawa Timur, pemetaan sentra produksi, dan agenda pameran peternakan.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <a href="{{ route('harga-komoditas') }}"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#013a85] hover:bg-[#022f6e] text-white text-sm font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#013a85] focus-visible:ring-offset-2 whitespace-nowrap">
                            <span>Pantau Harga Komoditas</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <a href="{{ route('pameran') }}"
                            class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 text-sm font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#013a85] focus-visible:ring-offset-2 whitespace-nowrap">
                            Lihat Agenda Pameran
                        </a>
                    </div>

                    <!-- Quiet Service Metrics Strip -->
                    <dl class="pt-6 border-t border-slate-200/80 grid grid-cols-2 sm:grid-cols-4 gap-x-5 gap-y-4">
                        <div>
                            <dt class="text-xs text-slate-500">Dokter Hewan Siaga</dt>
                            <dd class="mt-1 text-2xl font-semibold text-[#013a85] tabular-nums">{{ $vetsCount }}</dd>
                            <p class="text-[11px] text-slate-500 mt-0.5">Tenaga medis aktif</p>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">E-Tag &amp; Laporan</dt>
                            <dd class="mt-1 text-2xl font-semibold text-slate-900 tabular-nums">{{ $livestockCount }} / {{ $healthReportsCount }}</dd>
                            <p class="text-[11px] text-slate-500 mt-0.5">Ternak / kasus medis</p>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Sentra Produksi</dt>
                            <dd class="mt-1 text-2xl font-semibold text-[#04793f] tabular-nums">{{ $centersCount }}</dd>
                            <p class="text-[11px] text-slate-500 mt-0.5">Di {{ $regionCount }} kab/kota</p>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Agenda Pameran</dt>
                            <dd class="mt-1 text-2xl font-semibold text-slate-900 tabular-nums">{{ $exhibitionsCount }}</dd>
                            <p class="text-[11px] text-slate-500 mt-0.5">Expo &amp; temu bisnis</p>
                        </div>
                    </dl>
                </div>

                <!-- Right: Real Livestock Photo + Live Commodity Reference Dock -->
                <div class="lg:col-span-6">
                    <div class="relative rounded-2xl overflow-hidden border border-slate-200/90 bg-slate-100 shadow-sm">
                        <img
                            src="{{ asset('img/peternakan1.jpeg') }}"
                            alt="Peternak muda Jawa Timur memeriksa hasil komoditas telur segar"
                            class="w-full h-[300px] sm:h-[360px] lg:h-[400px] object-cover object-center"
                        >
                        <div class="absolute inset-0 bg-linear-to-t from-slate-950/75 via-slate-950/15 to-transparent pointer-events-none"></div>

                        <!-- Docked Live Market Snapshot -->
                        <div class="absolute inset-x-4 bottom-4 sm:inset-x-5 sm:bottom-5 rounded-xl bg-white/95 backdrop-blur-xs border border-slate-200/90 p-4 shadow-sm">
                            <div class="flex items-center justify-between gap-2 pb-2.5 mb-2.5 border-b border-slate-100">
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-900">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#04793f]"></span>
                                    Cuplikan rujukan harga terkini
                                </span>
                                <a href="{{ route('harga-komoditas') }}" class="text-xs font-medium text-[#013a85] hover:underline">
                                    Semua harga
                                </a>
                            </div>

                            @if($heroPrices->isNotEmpty())
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($heroPrices as $item)
                                        <div class="flex items-center justify-between gap-2 rounded-lg bg-slate-50 px-3 py-2 border border-slate-100">
                                            <div class="min-w-0">
                                                <p class="text-xs font-semibold text-slate-900 truncate">{{ $item->commodity?->name ?? 'Komoditas Ternak' }}</p>
                                                <p class="text-[11px] text-slate-500 truncate">{{ $item->region?->name ?? 'Jawa Timur' }}</p>
                                            </div>
                                            <div class="text-right shrink-0">
                                                <p class="text-xs font-semibold text-[#013a85] tabular-nums">Rp {{ number_format($item->farmer_price, 0, ',', '.') }}</p>
                                                <p class="text-[10px] text-slate-500">Peternak</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-xs text-slate-600">Pantauan harga produsen dan konsumen diperbarui berkala oleh petugas Dinas Peternakan Jawa Timur.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. RUJUKAN HARGA KOMODITAS (8 COL) + SENTRA PRODUKSI (4 COL) -->
    <section class="px-4 sm:px-6 md:px-8 lg:px-12 py-12 sm:py-16 bg-[#f8fafc] border-b border-slate-200/80">
        <div class="max-w-[1180px] mx-auto space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-[#013a85]">Transparansi pasar daerah</p>
                    <h2 class="text-2xl sm:text-3xl font-semibold text-slate-900 tracking-[-0.02em]">
                        Rujukan Harga Komoditas &amp; Sentra Jawa Timur
                    </h2>
                </div>
                <a href="{{ route('harga-komoditas') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-[#013a85] hover:text-[#022f6e] transition-colors shrink-0">
                    <span>Buka tabel harga lengkap</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Left 8 cols: Price Reference Table -->
                <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/90 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead class="bg-slate-50 text-slate-600 text-xs font-medium border-b border-slate-200/80">
                                <tr>
                                    <th class="px-5 py-3.5 font-medium">Komoditas</th>
                                    <th class="px-4 py-3.5 font-medium">Wilayah</th>
                                    <th class="px-4 py-3.5 font-medium text-right">Harga peternak</th>
                                    <th class="px-4 py-3.5 font-medium text-right">Harga konsumen</th>
                                    <th class="px-5 py-3.5 font-medium text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($latestPrices as $price)
                                    @php
                                        $statusKey = strtolower((string) ($price->status ?? 'stabil'));
                                        $statusStyle = match (true) {
                                            str_contains($statusKey, 'naik') => ['dot' => 'bg-rose-600', 'text' => 'text-rose-700'],
                                            str_contains($statusKey, 'turun') => ['dot' => 'bg-amber-600', 'text' => 'text-amber-700'],
                                            default => ['dot' => 'bg-[#04793f]', 'text' => 'text-[#04793f]'],
                                        };
                                    @endphp
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="px-5 py-3.5">
                                            <span class="font-semibold text-slate-900 block">{{ $price->commodity?->name ?? 'Komoditas Ternak' }}</span>
                                            @if($price->recorded_date)
                                                <span class="text-[11px] text-slate-400 tabular-nums">{{ $price->recorded_date->format('d M Y') }}</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 text-slate-600">{{ $price->region?->name ?? 'Jawa Timur' }}</td>
                                        <td class="px-4 py-3.5 text-right font-semibold text-[#013a85] tabular-nums">
                                            Rp {{ number_format($price->farmer_price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3.5 text-right font-medium text-slate-900 tabular-nums">
                                            Rp {{ number_format($price->consumer_price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-medium {{ $statusStyle['text'] }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $statusStyle['dot'] }}"></span>
                                                {{ ucfirst(str_replace('_', ' ', $price->status ?? 'stabil')) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">
                                            Belum ada data harga tercatat saat ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right 4 cols: Production Centers Panel -->
                <aside class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">Sentra produksi utama</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Sebaran kawasan ternak unggulan</p>
                        </div>
                        <span class="text-xs font-medium text-slate-500 tabular-nums">{{ $centersCount }} lokasi</span>
                    </div>

                    <ul class="divide-y divide-slate-100">
                        @forelse($productionCenters as $center)
                            <li class="py-3 first:pt-0 last:pb-0 flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-slate-900 truncate">{{ $center->name }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5 truncate">
                                        {{ $center->region?->name ?? 'Jawa Timur' }}
                                        @if($center->commodity?->name)
                                            &bull; {{ $center->commodity->name }}
                                        @endif
                                    </p>
                                </div>
                                @if($center->livestock_population)
                                    <span class="text-xs font-medium text-[#013a85] tabular-nums shrink-0">
                                        {{ number_format($center->livestock_population, 0, ',', '.') }}
                                    </span>
                                @endif
                            </li>
                        @empty
                            <li class="py-4 text-xs text-slate-500">
                                Data kawasan sentra produksi tersedia di halaman Harga &amp; Sentra.
                            </li>
                        @endforelse
                    </ul>

                    <div class="pt-3 border-t border-slate-100">
                        <a href="{{ route('harga-komoditas') }}"
                            class="inline-flex items-center gap-1.5 text-xs font-medium text-[#013a85] hover:text-[#022f6e] transition-colors">
                            <span>Jelajahi seluruh sentra produksi</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- 3. KESEHATAN TERNAK & TELEMEDISIN DOKTER HEWAN -->
    <section class="px-4 sm:px-6 md:px-8 lg:px-12 py-12 sm:py-16 bg-white border-b border-slate-200/80">
        <div class="max-w-[1180px] mx-auto space-y-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                <div class="max-w-2xl space-y-1.5">
                    <p class="text-xs font-medium text-[#013a85]">Kesehatan hewan &amp; telemedisin</p>
                    <h2 class="text-2xl sm:text-3xl font-semibold text-slate-900 tracking-[-0.02em]">
                        Konsultasi Dokter Puskeswan, Penugasan Otomatis &amp; Rekam Medis SOAP
                    </h2>
                    <p class="text-sm text-slate-600 leading-relaxed pt-1">
                        Laporan ternak sakit langsung didistribusikan otomatis ke dokter hewan aktif dengan beban kasus terendah, lengkap dengan jadwal konsultasi, kunjungan kandang, dan dokumen rekam medis digital.
                    </p>
                </div>
                <a href="{{ route('konsultasi') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-[#013a85] hover:text-[#022f6e] transition-colors shrink-0">
                    <span>Masuk layanan konsultasi</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <!-- 3-Step Clinical Response Bar -->
            <div class="grid grid-cols-1 md:grid-cols-3 rounded-2xl bg-[#f8fafc] border border-slate-200/90 divide-y md:divide-y-0 md:divide-x divide-slate-200/80">
                <div class="p-5 flex items-start gap-3.5">
                    <span class="text-xs font-semibold text-[#013a85] tabular-nums pt-0.5">01</span>
                    <div class="space-y-1">
                        <h3 class="text-sm font-semibold text-slate-900">Pelaporan gejala &amp; urgensi</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Unggah gejala dan foto kondisi hewan dengan penanda prioritas penanganan.</p>
                    </div>
                </div>
                <div class="p-5 flex items-start gap-3.5">
                    <span class="text-xs font-semibold text-[#013a85] tabular-nums pt-0.5">02</span>
                    <div class="space-y-1">
                        <h3 class="text-sm font-semibold text-slate-900">Penugasan dokter otomatis</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Sistem meneruskan laporan ke dokter hewan aktif dengan antrean terendah.</p>
                    </div>
                </div>
                <div class="p-5 flex items-start gap-3.5">
                    <span class="text-xs font-semibold text-[#04793f] tabular-nums pt-0.5">03</span>
                    <div class="space-y-1">
                        <h3 class="text-sm font-semibold text-slate-900">Kunjungan &amp; rekam medis digital</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">Penjadwalan kunjungan lapangan disertai dokumen riwayat klinis ternak.</p>
                    </div>
                </div>
            </div>

            <!-- Active Veterinarian Directory -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @forelse($veterinarians as $vet)
                    <article class="p-5 bg-white rounded-2xl border border-slate-200/90 hover:border-[#013a85]/35 transition-colors flex flex-col justify-between gap-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-[#eff6fc] border border-[#bfdcfe] text-[#013a85] font-semibold text-sm flex items-center justify-center shrink-0">
                                {{ $vet->initials }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-sm font-semibold text-slate-900 truncate">{{ $vet->name }}</h3>
                                <p class="text-xs text-[#013a85] font-medium mt-0.5 truncate">{{ $vet->specialization ?? 'Dokter Hewan Dinas' }}</p>
                                <p class="text-xs text-slate-500 mt-1 truncate">{{ $vet->puskeswan ?? 'Puskeswan Disnak Jatim' }}</p>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                            <span class="inline-flex items-center gap-1.5 font-medium text-[#04793f]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#04793f]"></span>
                                {{ $vet->status_label }}
                            </span>
                            <a href="{{ route('konsultasi') }}" class="font-medium text-slate-600 hover:text-[#013a85] transition-colors">
                                Jadwalkan
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-10 text-center text-sm text-slate-500 bg-[#f8fafc] rounded-2xl border border-slate-200/80">
                        Data dokter hewan dinas tersedia setelah masuk ke portal konsultasi.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4. PAMERAN TERNAK & AGENDA KEGIATAN DINAS -->
    <section class="px-4 sm:px-6 md:px-8 lg:px-12 py-12 sm:py-16 bg-[#f8fafc] border-b border-slate-200/80">
        <div class="max-w-[1180px] mx-auto space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-[#013a85]">Promosi &amp; temu bisnis</p>
                    <h2 class="text-2xl sm:text-3xl font-semibold text-slate-900 tracking-[-0.02em]">
                        Pameran Ternak &amp; Agenda Kegiatan Dinas
                    </h2>
                </div>
                <a href="{{ route('pameran') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-[#013a85] hover:text-[#022f6e] transition-colors shrink-0">
                    <span>Buka pameran &amp; kalender</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @forelse($exhibitions as $exhibition)
                    @php
                        $bannerSrc = $exhibition->banner_image
                            ? (str_starts_with($exhibition->banner_image, 'http') ? $exhibition->banner_image : asset('storage/' . $exhibition->banner_image))
                            : asset($exhibitionCovers[$loop->index % count($exhibitionCovers)]);
                    @endphp
                    <article class="bg-white rounded-2xl border border-slate-200/90 hover:border-[#013a85]/35 overflow-hidden transition-colors flex flex-col justify-between">
                        <div>
                            <div class="relative h-44 w-full bg-slate-100 overflow-hidden">
                                <img
                                    src="{{ $bannerSrc }}"
                                    alt="{{ $exhibition->title }}"
                                    class="w-full h-full object-cover"
                                >
                                <div class="absolute inset-0 bg-linear-to-t from-slate-950/35 via-transparent to-transparent"></div>
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-white/95 text-slate-900 text-xs font-semibold tabular-nums shadow-xs">
                                    {{ $exhibition->start_date ? $exhibition->start_date->format('d M Y') : 'Terjadwal' }}
                                </span>
                            </div>

                            <div class="p-5 space-y-2">
                                <h3 class="text-base font-semibold text-slate-900 leading-snug">{{ $exhibition->title }}</h3>
                                <p class="text-xs sm:text-[13px] text-slate-600 line-clamp-2 leading-relaxed">
                                    {{ $exhibition->description }}
                                </p>
                            </div>
                        </div>

                        <div class="px-5 py-3.5 border-t border-slate-100 flex items-center justify-between gap-3 text-xs">
                            <span class="inline-flex items-center gap-1.5 text-slate-500 min-w-0">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                </svg>
                                <span class="truncate">{{ $exhibition->location }}</span>
                            </span>
                            <a href="{{ route('pameran') }}" class="font-medium text-[#013a85] hover:underline shrink-0">
                                Detail
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-12 text-center text-sm text-slate-500 bg-white rounded-2xl border border-slate-200/80">
                        Belum ada agenda pameran terjadwal saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 5. EDITORIAL CTA STRIP -->
    <section class="px-4 sm:px-6 md:px-8 lg:px-12 py-12 sm:py-16 bg-white">
        <div class="max-w-[1180px] mx-auto">
            <div class="rounded-2xl bg-[#062656] px-6 py-10 sm:px-10 sm:py-12 lg:px-14 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="max-w-2xl space-y-2.5">
                    <p class="text-xs font-medium text-emerald-300">Program pembinaan terpadu Dinas Peternakan Jatim</p>
                    <h2 class="text-2xl sm:text-3xl font-semibold text-white tracking-[-0.02em] leading-snug">
                        Wujudkan peternakan tangguh dan modern di Jawa Timur
                    </h2>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Daftarkan kelompok atau unit usaha peternakan Anda untuk mendapatkan akses konsultasi dokter hewan Puskeswan, pantauan harga pasar daerah, dan pendaftaran stand pameran resmi.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-white hover:bg-slate-100 text-[#062656] text-sm font-semibold transition-colors whitespace-nowrap">
                            <span>Buka Dashboard Sistem</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-transparent hover:bg-white/10 text-white border border-white/25 text-sm font-medium transition-colors whitespace-nowrap">
                            Masuk ke Portal
                        </a>
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-white hover:bg-slate-100 text-[#062656] text-sm font-semibold transition-colors whitespace-nowrap">
                            <span>Daftar Akun Sekarang</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endsection
