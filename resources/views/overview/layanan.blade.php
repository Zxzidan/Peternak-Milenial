@extends('layouts.public')

@section('title', 'Overview Layanan Terpadu — Peternak Milenial Dinas Peternakan Jawa Timur')

@section('content')
    <!-- 1. HERO OVERVIEW BANNER + 4 KPI CARDS (Aligned with Website Navy-Indigo Theme) -->
    <section class="bg-[#faf8ff] py-6 sm:py-8 lg:py-10 px-4 sm:px-6 md:px-8 lg:px-12 border-b border-indigo-100/70">
        <div class="max-w-[1180px] mx-auto space-y-5 sm:space-y-6">

            <!-- Brand Gradient Hero Card -->
            <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-linear-to-r from-[#1e1b4b] via-indigo-900 to-[#2a14b4] text-white shadow-[0_14px_34px_-12px_rgba(42,20,180,0.32)] p-6 sm:p-8 lg:p-9">
                <div class="pointer-events-none absolute -right-12 -top-12 w-64 h-64 rounded-full bg-indigo-400/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -left-10 -bottom-12 w-56 h-56 rounded-full bg-white/10 blur-3xl"></div>

                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="max-w-2xl space-y-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-white/15 text-white border border-white/25">
                                <span class="w-1.5 h-1.5 rounded-full bg-cyan-300"></span>
                                EKOSISTEM LAYANAN TERPADU
                            </span>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/15 text-indigo-100 border border-white/20">
                                {{ $regionCount }} Kab/Kota Terintegrasi
                            </span>
                        </div>

                        <h1 class="font-extrabold text-white text-2xl sm:text-3xl lg:text-[34px] tracking-tight leading-tight">
                            Kesehatan Hewan, Rujukan Harga &amp; Agenda Pameran
                        </h1>

                        <p class="text-xs sm:text-sm text-indigo-100/95 leading-relaxed max-w-xl">
                            Integrasi layanan telemedisin dokter hewan Puskeswan, pelacakan populasi E-Tag, pantauan harga komoditas Jawa Timur, dan agenda pameran peternakan.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                        <a href="{{ route('harga-komoditas') }}"
                            class="inline-flex items-center justify-center gap-2 px-5 sm:px-6 py-3.5 rounded-xl bg-white hover:bg-[#f2f3ff] text-[#2a14b4] text-xs sm:text-sm font-extrabold shadow-sm transition-all active:scale-[0.98] whitespace-nowrap">
                            <span>Pantau Harga Komoditas</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <a href="{{ route('pameran') }}"
                            class="inline-flex items-center justify-center px-5 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/25 text-xs sm:text-sm font-bold backdrop-blur-xs transition-colors whitespace-nowrap">
                            Lihat Agenda Pameran
                        </a>
                    </div>
                </div>
            </div>

            <!-- 4 KPI Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#767586] block">Dokter Hewan Siaga</span>
                        <div class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#2a14b4] tabular-nums">{{ $vetsCount }}</div>
                        <span class="text-[11px] sm:text-xs text-[#464554] mt-0.5 block">Tenaga Medis Puskeswan</span>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-[#e2e7ff] text-[#2a14b4] flex items-center justify-center shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                    </div>
                </div>

                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#767586] block">Populasi E-Tag &amp; Kasus</span>
                        <div class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#013a85] tabular-nums">{{ $livestockCount }} / {{ $healthReportsCount }}</div>
                        <span class="text-[11px] sm:text-xs text-[#464554] mt-0.5 block">Ternak / Laporan Medis</span>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg>
                    </div>
                </div>

                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#767586] block">Sentra Produksi</span>
                        <div class="mt-1 text-2xl sm:text-3xl font-extrabold text-emerald-700 tabular-nums">{{ $centersCount }}</div>
                        <span class="text-[11px] sm:text-xs text-[#464554] mt-0.5 block">Tersebar di {{ $regionCount }} Kab/Kota</span>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                    </div>
                </div>

                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#767586] block">Agenda Expo &amp; Pameran</span>
                        <div class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#131b2e] tabular-nums">{{ $exhibitionsCount }}</div>
                        <span class="text-[11px] sm:text-xs text-[#464554] mt-0.5 block">Event &amp; Promosi Ternak</span>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 2. MODUL KESEHATAN TERNAK & TELEMEDISIN DOKTER HEWAN -->
    <section class="px-4 sm:px-6 md:px-8 lg:px-12 py-10 sm:py-12 bg-white border-b border-indigo-100/70">
        <div class="max-w-[1180px] mx-auto space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div class="max-w-2xl">
                    <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-[#2a14b4]">KESEHATAN HEWAN &amp; TELEMEDISIN</span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#131b2e] mt-1">
                        Konsultasi Dokter Puskeswan, Penugasan Otomatis &amp; Rekam Medis SOAP
                    </h2>
                    <p class="text-xs sm:text-sm text-[#464554] mt-1.5 leading-relaxed">
                        Laporan ternak sakit langsung didistribusikan otomatis ke dokter hewan aktif dengan beban kasus terendah (<em>Least Workload First</em>), lengkap dengan konsultasi jadwal, pengajuan kunjungan kandang, dan dokumen rekam medis digital.
                    </p>
                </div>
                <a href="{{ route('konsultasi') }}" class="text-xs sm:text-sm font-bold text-indigo-700 hover:text-indigo-800 inline-flex items-center gap-1 shrink-0">
                    <span>Masuk Layanan Konsultasi</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                @forelse($veterinarians as $vet)
                    <article class="p-5 bg-[#faf8ff] rounded-2xl border border-indigo-100/90 shadow-2xs flex items-start gap-3.5 hover:border-indigo-300 transition-colors">
                        <div class="w-11 h-11 rounded-xl bg-linear-to-tr from-[#1e1b4b] to-[#2a14b4] text-white font-bold text-sm flex items-center justify-center shrink-0">
                            {{ $vet->initials }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-[#131b2e] truncate">{{ $vet->name }}</h3>
                            <p class="text-xs text-indigo-700 font-semibold mt-0.5">{{ $vet->specialization ?? 'Dokter Hewan Dinas' }}</p>
                            <p class="text-[11px] text-[#767586] mt-1">{{ $vet->puskeswan ?? 'Puskeswan Disnak Jatim' }}</p>
                            <span class="inline-block mt-2 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                {{ $vet->status_label }}
                            </span>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-6 text-center text-xs text-[#767586] bg-[#faf8ff] rounded-2xl border border-indigo-100">
                        Data dokter hewan dinas siap tersedia setelah login ke portal konsultasi.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 3. RUJUKAN HARGA PASAR & SENTRA PRODUKSI -->
    <section class="px-4 sm:px-6 md:px-8 lg:px-12 py-10 sm:py-12 bg-[#faf8ff] border-b border-indigo-100/70">
        <div class="max-w-[1180px] mx-auto space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-[#2a14b4]">TRANSPARANSI PASAR DAERAH</span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#131b2e] mt-1">Rujukan Harga Komoditas &amp; Sentra Jawa Timur</h2>
                </div>
                <a href="{{ route('harga-komoditas') }}" class="text-xs sm:text-sm font-bold text-indigo-700 hover:text-indigo-800 inline-flex items-center gap-1">
                    <span>Buka Tabel Harga Lengkap</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-[#f2f3ff] text-[#2a14b4] text-[11px] uppercase tracking-wider font-bold border-b border-indigo-100">
                        <tr>
                            <th class="px-4 py-3">Komoditas</th>
                            <th class="px-4 py-3">Wilayah</th>
                            <th class="px-4 py-3">Harga Peternak</th>
                            <th class="px-4 py-3">Harga Konsumen</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-indigo-100/70 bg-white">
                        @forelse($latestPrices as $price)
                            <tr class="hover:bg-[#faf8ff] transition-colors">
                                <td class="px-4 py-3 font-semibold text-[#131b2e]">{{ $price->commodity?->name ?? 'Komoditas Ternak' }}</td>
                                <td class="px-4 py-3 text-[#464554]">{{ $price->region?->name ?? 'Jawa Timur' }}</td>
                                <td class="px-4 py-3 font-bold text-[#013a85] tabular-nums">Rp {{ number_format($price->farmer_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 font-semibold text-[#131b2e] tabular-nums">Rp {{ number_format($price->consumer_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ ucfirst(str_replace('_', ' ', $price->status ?? 'stabil')) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-xs text-[#767586]">Belum ada data harga tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- 4. PAMERAN & AGENDA KEGIATAN TERPADU -->
    <section class="px-4 sm:px-6 md:px-8 lg:px-12 py-10 sm:py-12 bg-white border-b border-indigo-100/70">
        <div class="max-w-[1180px] mx-auto space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-[#2a14b4]">PROMOSI &amp; TEMU BISNIS</span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#131b2e] mt-1">Pameran Ternak &amp; Agenda Kegiatan Dinas</h2>
                </div>
                <a href="{{ route('pameran') }}" class="text-xs sm:text-sm font-bold text-indigo-700 hover:text-indigo-800 inline-flex items-center gap-1">
                    <span>Buka Pameran &amp; Kalender</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                @forelse($exhibitions as $exhibition)
                    <article class="p-5 sm:p-6 bg-[#faf8ff] rounded-2xl border border-indigo-100/90 flex flex-col justify-between gap-4 hover:border-indigo-300 transition-colors">
                        <div class="space-y-2">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#e2e7ff] text-[#2a14b4] text-[10px] font-bold">
                                {{ $exhibition->start_date ? $exhibition->start_date->format('d M Y') : 'Terjadwal' }}
                            </span>
                            <h3 class="text-base font-bold text-[#131b2e]">{{ $exhibition->title }}</h3>
                            <p class="text-xs text-[#464554] line-clamp-2 leading-relaxed">{{ $exhibition->description }}</p>
                        </div>
                        <div class="pt-3 border-t border-indigo-100/70 flex items-center justify-between text-[11px] text-[#767586]">
                            <span class="truncate">{{ $exhibition->location }}</span>
                            <a href="{{ route('pameran') }}" class="font-bold text-indigo-700 hover:underline shrink-0">Detail &rarr;</a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-8 text-center text-xs text-[#767586] bg-[#faf8ff] rounded-2xl border border-indigo-100">
                        Belum ada agenda pameran terjadwal saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <x-public-cta />
@endsection
