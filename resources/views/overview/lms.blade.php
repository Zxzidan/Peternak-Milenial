@extends('layouts.public')

@section('title', 'Overview LMS & Bimtek — Peternak Milenial Dinas Peternakan Jawa Timur')

@section('content')
    @php
        $leadTraining = $featuredTrainings->first();
        $otherTrainings = $featuredTrainings->skip(1);
        $materialCovers = [
            'img/hiasan baru 2.jpg',
            'img/peternakan1.jpeg',
            'img/peternakan2.webp',
            'img/hiasan baru 1.jpg',
        ];
    @endphp

    <!-- 1. EDITORIAL SPLIT HERO + INTEGRATED METRICS -->
    <section class="bg-white border-b border-slate-200/80 px-4 sm:px-6 md:px-8 lg:px-12 pt-8 pb-12 sm:pt-10 sm:pb-14 lg:pt-12 lg:pb-16">
        <div class="max-w-[1180px] mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <!-- Left: Headline, Value & Quiet Metrics Strip -->
                <div class="lg:col-span-6 space-y-6">
                    <div class="space-y-4">
                        <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-semibold text-slate-900 tracking-[-0.025em] leading-[1.15]">
                            Pembelajaran Mandiri, Kelas Zoom &amp; E-Sertifikat Resmi
                        </h1>

                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                            Learning Management System Dinas Peternakan Provinsi Jawa Timur dengan video praktik kandang, silabus pakan dan biosekuriti, evaluasi otomatis, serta E-Sertifikat ber-QR resmi.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <a href="{{ route('pelatihan') }}"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#013a85] hover:bg-[#022f6e] text-white text-sm font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#013a85] focus-visible:ring-offset-2 whitespace-nowrap">
                            <span>Masuk Ruang Belajar LMS</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        @guest
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 text-sm font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#013a85] focus-visible:ring-offset-2 whitespace-nowrap">
                                Daftar Akun Peternak
                            </a>
                        @endguest
                    </div>

                    <!-- Quiet Metrics Strip -->
                    <dl class="pt-6 border-t border-slate-200/80 grid grid-cols-2 sm:grid-cols-4 gap-x-5 gap-y-4">
                        <div>
                            <dt class="text-xs text-slate-500">Program Bimtek</dt>
                            <dd class="mt-1 text-2xl font-semibold text-[#013a85] tabular-nums">{{ $openTrainingsCount }}</dd>
                            <p class="text-[11px] text-slate-500 mt-0.5">Daring &amp; tatap muka</p>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Modul Video &amp; PDF</dt>
                            <dd class="mt-1 text-2xl font-semibold text-slate-900 tabular-nums">{{ $materialsCount }}</dd>
                            <p class="text-[11px] text-slate-500 mt-0.5">Kurikulum terstruktur</p>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Kuis Evaluasi</dt>
                            <dd class="mt-1 text-2xl font-semibold text-slate-900 tabular-nums">{{ $quizzesCount }}</dd>
                            <p class="text-[11px] text-slate-500 mt-0.5">Penilaian otomatis</p>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">E-Sertifikat Terbit</dt>
                            <dd class="mt-1 text-2xl font-semibold text-[#04793f] tabular-nums">{{ $certificatesCount }}</dd>
                            <p class="text-[11px] text-slate-500 mt-0.5">Verifikasi QR resmi</p>
                        </div>
                    </dl>
                </div>

                <!-- Right: Real Livestock Barn Scene + Live Schedule Preview Card -->
                <div class="lg:col-span-6">
                    <div class="relative rounded-2xl overflow-hidden border border-slate-200/90 bg-slate-100 shadow-sm">
                        <img
                            src="{{ asset('img/hiasan baru 2.jpg') }}"
                            alt="Manajemen kandang sapi perah modern dan biosekuriti peternak muda Jawa Timur"
                            class="w-full h-[300px] sm:h-[360px] lg:h-[400px] object-cover object-center"
                        >
                        <div class="absolute inset-0 bg-linear-to-t from-slate-950/70 via-slate-950/15 to-transparent pointer-events-none"></div>

                        <!-- Docked Real Class Preview -->
                        <div class="absolute inset-x-4 bottom-4 sm:inset-x-5 sm:bottom-5 rounded-xl bg-white/95 backdrop-blur-xs border border-slate-200/90 p-4 shadow-sm">
                            @if($leadTraining)
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0 space-y-1">
                                        <div class="flex flex-wrap items-center gap-2 text-xs">
                                            <span class="inline-flex items-center gap-1.5 font-medium text-[#04793f]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#04793f]"></span>
                                                {{ $leadTraining->isZoomOnline() ? 'Kelas Zoom Daring' : 'Bimtek Tatap Muka' }}
                                            </span>
                                            <span class="text-slate-300">&bull;</span>
                                            <span class="text-slate-500 tabular-nums">
                                                {{ $leadTraining->start_date ? $leadTraining->start_date->format('d M Y') : 'Terjadwal' }}
                                            </span>
                                        </div>
                                        <p class="text-sm font-semibold text-slate-900 truncate">{{ $leadTraining->title }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $leadTraining->instructor }} &bull; {{ $leadTraining->location }}</p>
                                    </div>
                                    <a href="{{ route('pelatihan') }}"
                                        class="shrink-0 inline-flex items-center px-3.5 py-2 rounded-lg bg-[#013a85] hover:bg-[#022f6e] text-white text-xs font-medium transition-colors">
                                        Detail
                                    </a>
                                </div>
                            @else
                                <div class="flex items-center justify-between gap-4">
                                    <div class="space-y-0.5">
                                        <p class="text-xs font-medium text-[#013a85]">Pembelajaran Berbasis Praktik Lapangan</p>
                                        <p class="text-sm font-semibold text-slate-900">Kurikulum Nutrisi, Biosekuriti &amp; Manajemen Kandang</p>
                                    </div>
                                    <a href="{{ route('pelatihan') }}"
                                        class="shrink-0 inline-flex items-center px-3.5 py-2 rounded-lg bg-[#013a85] hover:bg-[#022f6e] text-white text-xs font-medium transition-colors">
                                        Buka LMS
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. SIKLUS PEMBELAJARAN 4 TAHAP BERURUTAN -->
    <section class="px-4 sm:px-6 md:px-8 lg:px-12 py-12 sm:py-16 bg-[#f8fafc] border-b border-slate-200/80">
        <div class="max-w-[1180px] mx-auto space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="max-w-2xl space-y-1.5">
                    <p class="text-xs font-medium text-[#013a85]">Alur pembelajaran LMS</p>
                    <h2 class="text-2xl sm:text-3xl font-semibold text-slate-900 tracking-[-0.02em]">
                        Siklus pembelajaran komprehensif bagi peternak muda
                    </h2>
                </div>
                <p class="text-sm text-slate-600 max-w-md">
                    Setiap tahapan saling terhubung mulai dari akses video materi hingga penerbitan sertifikat kompetensi resmi.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 bg-white rounded-2xl border border-slate-200/90 divide-y sm:divide-y-0 sm:divide-x divide-slate-200/80 overflow-hidden">
                <article class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-slate-400 tabular-nums">01</span>
                        <svg class="w-4.5 h-4.5 text-[#013a85]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z"/>
                        </svg>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-base font-semibold text-slate-900">Video &amp; Modul Mandiri</h3>
                        <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                            Pelajari formulasi pakan silase, higienitas pemerahan susu, dan manajemen kandang dengan pelacakan progres otomatis.
                        </p>
                    </div>
                </article>

                <article class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-slate-400 tabular-nums">02</span>
                        <svg class="w-4.5 h-4.5 text-[#013a85]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-base font-semibold text-slate-900">Zoom &amp; Bimtek Lapangan</h3>
                        <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                            Ikuti sesi interaktif Zoom Meeting atau Bimbingan Teknis tatap muka BBPP Batu dan Dinas dengan tiket registrasi digital.
                        </p>
                    </div>
                </article>

                <article class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-slate-400 tabular-nums">03</span>
                        <svg class="w-4.5 h-4.5 text-[#013a85]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664"/>
                        </svg>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-base font-semibold text-slate-900">Kuis Evaluasi Otomatis</h3>
                        <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                            Kerjakan evaluasi pilihan ganda di akhir modul dengan skor instan serta ringkasan pembahasan dari narasumber ahli.
                        </p>
                    </div>
                </article>

                <article class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-slate-400 tabular-nums">04</span>
                        <svg class="w-4.5 h-4.5 text-[#04793f]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="space-y-1.5">
                        <h3 class="text-base font-semibold text-slate-900">E-Sertifikat Resmi Dinas</h3>
                        <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                            Unduh sertifikat kompetensi resmi berbentuk PDF berstempel Dinas Peternakan Jawa Timur dengan nomor registrasi unik.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- 3. JADWAL BIMTEK & KELAS ZOOM (ASYMMETRIC SPOTLIGHT + SCHEDULE LIST) -->
    <section class="px-4 sm:px-6 md:px-8 lg:px-12 py-12 sm:py-16 bg-white border-b border-slate-200/80">
        <div class="max-w-[1180px] mx-auto space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-[#013a85]">Jadwal pelatihan terdekat</p>
                    <h2 class="text-2xl sm:text-3xl font-semibold text-slate-900 tracking-[-0.02em]">
                        Jadwal Bimbingan Teknis &amp; Kelas Zoom
                    </h2>
                </div>
                <a href="{{ route('pelatihan', ['tab' => 'zoom']) }}"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-[#013a85] hover:text-[#022f6e] transition-colors shrink-0">
                    <span>Buka jadwal lengkap</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            @if($featuredTrainings->isNotEmpty())
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                    <!-- Lead Spotlight Training -->
                    @if($leadTraining)
                        @php
                            $quotaTotal = max((int) ($leadTraining->quota ?? 0), 1);
                            $quotaRemaining = max((int) ($leadTraining->remaining_quota ?? 0), 0);
                            $filledPercent = min(100, max(0, (int) round((($quotaTotal - $quotaRemaining) / $quotaTotal) * 100)));
                        @endphp
                        <article class="{{ $otherTrainings->isNotEmpty() ? 'lg:col-span-5' : 'lg:col-span-12' }} rounded-2xl bg-[#062656] text-white p-6 sm:p-7 flex flex-col justify-between gap-6">
                            <div class="space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 text-white font-medium">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $leadTraining->isZoomOnline() ? 'bg-sky-300' : 'bg-emerald-300' }}"></span>
                                        {{ $leadTraining->isZoomOnline() ? 'Kelas Zoom Daring' : 'Bimtek Tatap Muka' }}
                                    </span>
                                    @if($leadTraining->has_certificate)
                                        <span class="text-emerald-200 font-medium">Bersertifikat resmi</span>
                                    @endif
                                </div>

                                <div class="space-y-2.5">
                                    <h3 class="text-xl sm:text-2xl font-semibold text-white leading-snug">
                                        {{ $leadTraining->title }}
                                    </h3>
                                    <p class="text-xs sm:text-sm text-slate-200 leading-relaxed line-clamp-3">
                                        {{ $leadTraining->description }}
                                    </p>
                                </div>

                                <dl class="pt-4 border-t border-white/15 grid grid-cols-2 gap-4 text-xs">
                                    <div>
                                        <dt class="text-slate-300">Jadwal pelaksanaan</dt>
                                        <dd class="mt-1 font-medium text-white tabular-nums">
                                            {{ $leadTraining->start_date ? $leadTraining->start_date->format('d M Y') : 'Terjadwal' }}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt class="text-slate-300">Lokasi / platform</dt>
                                        <dd class="mt-1 font-medium text-white truncate">{{ $leadTraining->location }}</dd>
                                    </div>
                                    <div class="col-span-2">
                                        <dt class="text-slate-300">Narasumber</dt>
                                        <dd class="mt-1 font-medium text-white">{{ $leadTraining->instructor }}</dd>
                                    </div>
                                </dl>
                            </div>

                            <div class="space-y-4 pt-4 border-t border-white/15">
                                @if($leadTraining->quota)
                                    <div class="space-y-1.5">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="text-slate-300">Ketersediaan kuota</span>
                                            <span class="font-medium text-white tabular-nums">Sisa {{ $quotaRemaining }} dari {{ $quotaTotal }}</span>
                                        </div>
                                        <div class="h-1.5 w-full rounded-full bg-white/15 overflow-hidden">
                                            <div class="h-full rounded-full bg-emerald-400" style="width: {{ $filledPercent }}%"></div>
                                        </div>
                                    </div>
                                @endif

                                <a href="{{ route('pelatihan') }}"
                                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white hover:bg-slate-100 text-[#062656] text-sm font-semibold transition-colors">
                                    <span>Ikuti Kelas Ini</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endif

                    <!-- Additional Scheduled Trainings -->
                    @if($otherTrainings->isNotEmpty())
                        <div class="lg:col-span-7 flex flex-col gap-4">
                            @foreach($otherTrainings as $training)
                                <article class="p-5 bg-[#f8fafc] hover:bg-white rounded-2xl border border-slate-200/90 hover:border-[#013a85]/35 transition-colors flex flex-col sm:flex-row sm:items-center gap-4">
                                    <!-- Crisp Calendar Date Tile -->
                                    <div class="w-16 shrink-0 rounded-xl bg-white border border-slate-200/90 py-2.5 px-2 text-center">
                                        @if($training->start_date)
                                            <span class="block text-xl font-semibold text-slate-900 leading-none tabular-nums">{{ $training->start_date->format('d') }}</span>
                                            <span class="block text-[11px] font-medium text-slate-500 mt-1">{{ $training->start_date->format('M Y') }}</span>
                                        @else
                                            <span class="block text-xs font-medium text-slate-600">Jadwal</span>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1 space-y-1.5">
                                        <div class="flex flex-wrap items-center gap-2 text-xs">
                                            <span class="inline-flex items-center gap-1.5 font-medium {{ $training->isZoomOnline() ? 'text-[#013a85]' : 'text-[#04793f]' }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $training->isZoomOnline() ? 'bg-[#013a85]' : 'bg-[#04793f]' }}"></span>
                                                {{ $training->isZoomOnline() ? 'Kelas Zoom Daring' : 'Bimtek Tatap Muka' }}
                                            </span>
                                            @if($training->has_certificate)
                                                <span class="text-slate-300">&bull;</span>
                                                <span class="text-slate-600">Bersertifikat</span>
                                            @endif
                                        </div>
                                        <h3 class="text-base font-semibold text-slate-900 leading-snug">{{ $training->title }}</h3>
                                        <p class="text-xs text-slate-600 line-clamp-1">{{ $training->instructor }} &bull; {{ $training->location }}</p>
                                    </div>

                                    <div class="shrink-0 flex sm:flex-col items-center sm:items-end justify-between gap-2 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-200/80">
                                        @if($training->quota)
                                            <span class="text-xs text-slate-500 tabular-nums">Sisa {{ $training->remaining_quota }} kursi</span>
                                        @endif
                                        <a href="{{ route('pelatihan') }}"
                                            class="inline-flex items-center gap-1 px-4 py-2 rounded-xl bg-white hover:bg-[#013a85] text-[#013a85] hover:text-white border border-slate-300 hover:border-[#013a85] text-xs font-medium transition-colors whitespace-nowrap">
                                            <span>Ikuti Kelas</span>
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="py-12 text-center text-sm text-slate-500 bg-[#f8fafc] rounded-2xl border border-slate-200/80">
                    Belum ada program Bimtek terjadwal saat ini.
                </div>
            @endif
        </div>
    </section>

    <!-- 4. KATALOG MATERI VIDEO & SILABUS PEMBELAJARAN MANDIRI -->
    <section class="px-4 sm:px-6 md:px-8 lg:px-12 py-12 sm:py-16 bg-[#f8fafc] border-b border-slate-200/80">
        <div class="max-w-[1180px] mx-auto space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="space-y-1.5">
                    <p class="text-xs font-medium text-[#04793f]">Modul e-learning mandiri</p>
                    <h2 class="text-2xl sm:text-3xl font-semibold text-slate-900 tracking-[-0.02em]">
                        Materi Video &amp; Silabus Pembelajaran Mandiri
                    </h2>
                </div>
                <a href="{{ route('pelatihan') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-medium text-[#013a85] hover:text-[#022f6e] transition-colors shrink-0">
                    <span>Akses semua modul</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @forelse($featuredMaterials as $material)
                    @php
                        $coverImg = $materialCovers[$loop->index % count($materialCovers)];
                    @endphp
                    <article class="bg-white rounded-2xl border border-slate-200/90 hover:border-[#013a85]/35 overflow-hidden transition-colors flex flex-col justify-between group">
                        <div>
                            <div class="relative h-40 w-full bg-slate-100 overflow-hidden">
                                <img
                                    src="{{ asset($coverImg) }}"
                                    alt="{{ $material->title }}"
                                    class="w-full h-full object-cover"
                                >
                                <div class="absolute inset-0 bg-slate-950/35 group-hover:bg-slate-950/45 transition-colors"></div>

                                <a href="{{ route('pelatihan') }}" aria-label="Tonton {{ $material->title }}"
                                    class="absolute inset-0 flex items-center justify-center">
                                    <span class="w-11 h-11 rounded-full bg-white/95 text-[#013a85] flex items-center justify-center shadow-sm">
                                        <svg class="w-4 h-4 ml-0.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                            <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                        </svg>
                                    </span>
                                </a>

                                <span class="absolute bottom-2.5 right-2.5 px-2 py-0.5 rounded-md bg-slate-950/80 text-white text-[11px] font-medium tabular-nums">
                                    {{ $material->duration ?? 'Video' }}
                                </span>
                            </div>

                            <div class="p-4 sm:p-5 space-y-2">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-medium text-[#013a85] truncate">
                                        {{ $material->topic ?? ($material->category ?? 'Materi Ternak') }}
                                    </span>
                                    <span class="text-slate-400 shrink-0">{{ $material->level ?? 'Umum' }}</span>
                                </div>
                                <h3 class="text-sm sm:text-[15px] font-semibold text-slate-900 line-clamp-2 leading-snug">
                                    {{ $material->title }}
                                </h3>
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                    {{ $material->description }}
                                </p>
                            </div>
                        </div>

                        <div class="px-4 sm:px-5 py-3 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                            <span class="text-slate-600 truncate">{{ $material->instructor_name ?? 'Narasumber Dinas' }}</span>
                            @if($material->quiz)
                                <span class="text-[#04793f] font-medium shrink-0">Termasuk kuis</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-12 text-center text-sm text-slate-500 bg-white rounded-2xl border border-slate-200/80">
                        Belum ada modul pembelajaran untuk ditampilkan saat ini.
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
                    <p class="text-xs font-medium text-emerald-300">Gratis untuk peternak Jawa Timur</p>
                    <h2 class="text-2xl sm:text-3xl font-semibold text-white tracking-[-0.02em] leading-snug">
                        Tingkatkan kompetensi usaha ternak bersama ahli Dinas Peternakan
                    </h2>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Daftar akun Peternak Milenial untuk menonton seluruh video pembelajaran, mengikuti sesi Bimtek Zoom maupun lapangan, mengerjakan kuis evaluasi, dan mengunduh E-Sertifikat resmi.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                    @auth
                        <a href="{{ route('pelatihan') }}"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-white hover:bg-slate-100 text-[#062656] text-sm font-semibold transition-colors whitespace-nowrap">
                            <span>Buka Ruang Belajar</span>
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
