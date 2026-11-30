@extends('layouts.public')

@section('title', 'Overview LMS & Bimtek — Peternak Milenial Dinas Peternakan Jawa Timur')

@section('content')
    <!-- 1. HERO OVERVIEW BANNER + 4 KPI CARDS (Aligned with Marketplace Overview Theme) -->
    <section class="bg-[#faf8ff] py-6 sm:py-8 lg:py-10 px-4 sm:px-6 md:px-8 lg:px-12 border-b border-indigo-100/70">
        <div class="max-w-[1180px] mx-auto space-y-5 sm:space-y-6">

            <!-- Brand Gradient Hero Card (Exact Match with Landing & Public CTA Theme) -->
            <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-linear-to-r from-[#1e1b4b] via-indigo-900 to-[#2a14b4] text-white shadow-[0_14px_34px_-12px_rgba(42,20,180,0.32)] p-6 sm:p-8 lg:p-9">
                <div class="pointer-events-none absolute -right-12 -top-12 w-64 h-64 rounded-full bg-indigo-400/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -left-10 -bottom-12 w-56 h-56 rounded-full bg-white/10 blur-3xl"></div>

                <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="max-w-2xl space-y-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase bg-white/15 text-white border border-white/25">
                                <span class="w-1.5 h-1.5 rounded-full bg-cyan-300"></span>
                                LMS &amp; BIMBINGAN TEKNIS (BIMTEK)
                            </span>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/15 text-indigo-100 border border-white/20">
                                {{ $openTrainingsCount }} Program Terbuka
                            </span>
                        </div>

                        <h1 class="font-extrabold text-white text-2xl sm:text-3xl lg:text-[34px] tracking-tight leading-tight">
                            Pembelajaran Mandiri, Kelas Zoom &amp; E-Sertifikat Resmi
                        </h1>

                        <p class="text-xs sm:text-sm text-indigo-100/95 leading-relaxed max-w-xl">
                            Learning Management System (LMS) Dinas Peternakan Jawa Timur dengan video praktis, silabus pakan &amp; biosekuriti, kuis otomatis, dan E-Sertifikat ber-QR resmi.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                        <a href="{{ route('pelatihan') }}"
                            class="inline-flex items-center justify-center gap-2 px-5 sm:px-6 py-3.5 rounded-xl bg-white hover:bg-[#f2f3ff] text-[#2a14b4] text-xs sm:text-sm font-extrabold shadow-sm transition-all active:scale-[0.98] whitespace-nowrap">
                            <span>Masuk Ruang Belajar LMS</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        @guest
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center justify-center px-5 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/25 text-xs sm:text-sm font-bold backdrop-blur-xs transition-colors whitespace-nowrap">
                                Daftar Akun Peternak
                            </a>
                        @endguest
                    </div>
                </div>
            </div>

            <!-- 4 KPI Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#767586] block">Program Bimtek</span>
                        <div class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#2a14b4] tabular-nums">{{ $openTrainingsCount }}</div>
                        <span class="text-[11px] sm:text-xs text-[#464554] mt-0.5 block">Kelas Daring &amp; Tatap Muka</span>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-[#e2e7ff] text-[#2a14b4] flex items-center justify-center shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"/></svg>
                    </div>
                </div>

                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#767586] block">Modul Video &amp; PDF</span>
                        <div class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#013a85] tabular-nums">{{ $materialsCount }}</div>
                        <span class="text-[11px] sm:text-xs text-[#464554] mt-0.5 block">Kurikulum Terstruktur</span>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z"/></svg>
                    </div>
                </div>

                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#767586] block">Kuis Evaluasi</span>
                        <div class="mt-1 text-2xl sm:text-3xl font-extrabold text-amber-600 tabular-nums">{{ $quizzesCount }}</div>
                        <span class="text-[11px] sm:text-xs text-[#464554] mt-0.5 block">Penilaian Otomatis</span>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664"/></svg>
                    </div>
                </div>

                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#767586] block">E-Sertifikat Terbit</span>
                        <div class="mt-1 text-2xl sm:text-3xl font-extrabold text-emerald-700 tabular-nums">{{ $certificatesCount }}</div>
                        <span class="text-[11px] sm:text-xs text-[#464554] mt-0.5 block">Verifikasi QR &amp; E-Sign</span>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12"/></svg>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 2. EMPAT PILAR FITUR LMS -->
    <section class="px-4 sm:px-6 md:px-8 lg:px-12 py-10 sm:py-12 bg-white border-b border-indigo-100/70">
        <div class="max-w-[1180px] mx-auto space-y-6">
            <div class="max-w-2xl">
                <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-[#2a14b4]">PILAR UTAMA MODUL LMS</span>
                <h2 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-[#131b2e] mt-1">
                    Siklus Pembelajaran Komprehensif bagi Peternak Muda
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <article class="p-5 sm:p-6 bg-[#faf8ff] rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-[#e2e7ff] text-[#2a14b4] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-[#131b2e]">Video &amp; Modul Mandiri</h3>
                    <p class="text-xs text-[#464554] leading-relaxed">
                        Pelajari teknik formulasi pakan silase, higienitas pemerahan susu, dan manajemen kandang dengan pelacakan progres tonton otomatis.
                    </p>
                </article>

                <article class="p-5 sm:p-6 bg-[#faf8ff] rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-[#131b2e]">Zoom &amp; Bimtek Lapangan</h3>
                    <p class="text-xs text-[#464554] leading-relaxed">
                        Daftar sesi interaktif Zoom Meeting atau Bimbingan Teknis tatap muka BBPP Batu &amp; Dinas lengkap dengan tiket registrasi digital.
                    </p>
                </article>

                <article class="p-5 sm:p-6 bg-[#faf8ff] rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-[#131b2e]">Kuis Evaluasi Otomatis</h3>
                    <p class="text-xs text-[#464554] leading-relaxed">
                        Kerjakan soal pilihan ganda di akhir modul dengan penghitungan nilai instan serta pembahasan materi dari narasumber ahli.
                    </p>
                </article>

                <article class="p-5 sm:p-6 bg-[#faf8ff] rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.03)] space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-[#131b2e]">E-Sertifikat Resmi Dinas</h3>
                    <p class="text-xs text-[#464554] leading-relaxed">
                        Unduh sertifikat kompetensi resmi berbentuk PDF berstempel Dinas Peternakan Jatim dengan nomor registrasi unik.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <!-- 3. PREVIEW PROGRAM BIMTEK & MODUL PEMBELAJARAN -->
    <section class="px-4 sm:px-6 md:px-8 lg:px-12 py-10 sm:py-12 bg-[#faf8ff] border-b border-indigo-100/70">
        <div class="max-w-[1180px] mx-auto space-y-10">

            <!-- Preview Program Bimtek -->
            <div class="space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-indigo-700">PROGRAM BIMTEK</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-[#131b2e] mt-1">Jadwal Bimbingan Teknis &amp; Kelas Zoom</h2>
                    </div>
                    <a href="{{ route('pelatihan', ['tab' => 'zoom']) }}" class="text-xs sm:text-sm font-bold text-indigo-700 hover:text-indigo-800 inline-flex items-center gap-1">
                        <span>Buka Jadwal Lengkap</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                    @forelse($featuredTrainings as $training)
                        <article class="p-5 sm:p-6 bg-white rounded-2xl border border-indigo-100/90 shadow-2xs flex flex-col justify-between gap-4 hover:border-indigo-300 transition-colors">
                            <div class="space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $training->isZoomOnline() ? 'bg-indigo-100 text-indigo-700' : 'bg-emerald-100 text-emerald-700' }}">
                                        {{ $training->isZoomOnline() ? 'Kelas Zoom Daring' : 'Bimtek Tatap Muka' }}
                                    </span>
                                    @if($training->has_certificate)
                                        <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">
                                            ✓ Bersertifikat
                                        </span>
                                    @endif
                                </div>
                                <h3 class="text-base font-bold text-[#131b2e] leading-snug">{{ $training->title }}</h3>
                                <p class="text-xs text-[#464554] line-clamp-2 leading-relaxed">{{ $training->description }}</p>
                            </div>

                            <div class="pt-3 border-t border-indigo-50 flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#464554]">
                                <div>
                                    <span class="font-semibold text-[#131b2e]">{{ $training->instructor }}</span>
                                    <span class="block text-[#767586]">
                                        {{ $training->start_date ? $training->start_date->format('d M Y') : 'Terjadwal' }} &bull; {{ $training->location }}
                                    </span>
                                </div>
                                <a href="{{ route('pelatihan') }}" class="px-3.5 py-1.5 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white font-semibold transition-colors">
                                    Ikuti Kelas
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full py-8 text-center text-xs text-[#767586] bg-white rounded-2xl border border-indigo-100">
                            Belum ada program Bimtek terjadwal saat ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Preview Modul Video & Silabus -->
            <div class="space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-[0.08em] text-emerald-700">MODUL E-LEARNING</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-[#131b2e] mt-1">Materi Video &amp; Silabus Pembelajaran Mandiri</h2>
                    </div>
                    <a href="{{ route('pelatihan') }}" class="text-xs sm:text-sm font-bold text-indigo-700 hover:text-indigo-800 inline-flex items-center gap-1">
                        <span>Akses Semua Modul</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                    @forelse($featuredMaterials as $material)
                        <article class="bg-white rounded-2xl border border-indigo-100/90 overflow-hidden shadow-2xs hover:shadow-md hover:border-indigo-300 transition-all flex flex-col justify-between group">
                            <div>
                                <div class="relative h-36 w-full bg-linear-to-br from-[#eaedff] via-[#faf8ff] to-indigo-100/70 flex flex-col items-center justify-center p-4 text-center">
                                    <div class="w-9 h-9 rounded-full bg-white text-indigo-700 shadow-xs flex items-center justify-center mb-2 group-hover:scale-105 transition-transform">
                                        <svg class="w-4 h-4 ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/></svg>
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-white text-indigo-700 border border-indigo-100 text-[10px] font-bold mb-1">
                                        {{ $material->topic ?? ($material->category ?? 'Materi Ternak') }}
                                    </span>
                                    <span class="text-[11px] text-[#464554] font-medium">
                                        {{ $material->duration ?? 'Video Pembelajaran' }} &bull; {{ $material->level ?? 'Umum' }}
                                    </span>
                                </div>
                                <div class="p-4">
                                    <h3 class="text-sm font-bold text-[#131b2e] line-clamp-2 leading-snug">{{ $material->title }}</h3>
                                    <p class="text-[11px] text-[#767586] mt-1.5 line-clamp-2">{{ $material->description }}</p>
                                </div>
                            </div>
                            <div class="px-4 py-3 border-t border-indigo-50 flex items-center justify-between text-[11px]">
                                <span class="font-medium text-[#464554] truncate">{{ $material->instructor_name ?? 'Narasumber Dinas' }}</span>
                                @if($material->quiz)
                                    <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 font-semibold shrink-0">+ Kuis</span>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full py-8 text-center text-xs text-[#767586] bg-white rounded-2xl border border-indigo-100">
                            Belum ada modul pembelajaran untuk ditampilkan saat ini.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </section>

    <x-public-cta
        badge="Gratis untuk Peternak Jawa Timur"
        title="Tingkatkan Kompetensi Usaha Ternak Anda Bersama Ahli Dinas"
        description="Daftar akun Peternak Milenial sekarang untuk menonton seluruh video pembelajaran, mengikuti sesi Bimtek Zoom/offline, mengerjakan kuis evaluasi, dan mengunduh E-Sertifikat resmi."
    />
@endsection
