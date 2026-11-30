@extends('layouts.public')

@section('title', 'Pusat Informasi & FAQ — Peternak Milenial Dinas Peternakan Jawa Timur')

@section('content')
    <!-- CENTERED FAQ HERO SECTION & VERTICAL FAQ ACCORDION -->
    <section id="faq" aria-labelledby="faq-heading"
        class="relative flex flex-col w-full items-center px-4 sm:px-6 md:px-8 lg:px-12 py-16 sm:py-20 lg:py-24 bg-[#faf8ff] border-b border-indigo-100/70 overflow-hidden">

        <!-- Subtle ambient radial glows matching website theme -->
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[600px] h-[350px] bg-linear-to-b from-indigo-600/10 via-[#2a14b4]/5 to-transparent rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
        <div class="absolute top-1/3 -right-24 w-80 h-80 bg-[#2a14b4]/5 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
        <div class="absolute bottom-10 -left-24 w-80 h-80 bg-indigo-600/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

        <div class="max-w-[1180px] mx-auto w-full relative z-10 flex flex-col items-center">

            <!-- Centered FAQ Hero Header -->
            <header class="flex flex-col max-w-2xl items-center gap-2.5 sm:gap-3 text-center px-2 mb-10 sm:mb-12 lg:mb-14">
                <span class="inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-1 rounded-full text-[11px] sm:text-xs font-semibold tracking-wide uppercase bg-[#e2e7ff] text-[#2a14b4] border border-indigo-200/60 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#2a14b4] animate-pulse" aria-hidden="true"></span>
                    Pusat Informasi &amp; FAQ
                </span>

                <div class="w-full">
                    <h1 id="faq-heading"
                        class="font-extrabold text-[#131b2e] text-2xl sm:text-3xl md:text-4xl lg:text-[40px] tracking-[-0.8px] leading-tight sm:leading-[1.2]">
                        Frequently Asked <span class="text-indigo-700">Questions</span>
                    </h1>
                </div>

                <p class="font-normal text-[#464554] text-xs sm:text-sm md:text-[15px] text-center leading-relaxed max-w-xl">
                    Jawaban ringkas seputar tata cara pendaftaran akun, layanan dokter dinas gratis, dan rujukan pasar.
                </p>
            </header>

            <!-- Vertical FAQ Accordion Stack -->
            <div class="w-full max-w-[820px] flex flex-col gap-3.5 sm:gap-4">

                <!-- FAQ 1 (Open by default) -->
                <details open class="group bg-white rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.04)] open:border-indigo-400/80 open:shadow-[0_12px_32px_-6px_rgba(42,20,180,0.12)] transition-all duration-300 overflow-hidden">
                    <summary class="flex items-center justify-between gap-3.5 sm:gap-4 p-4.5 sm:p-5 md:p-6 cursor-pointer list-none select-none [&::-webkit-details-marker]:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/60 rounded-2xl transition-colors">
                        <div class="flex items-center gap-3 sm:gap-4 min-w-0 text-left">
                            <div class="w-9 sm:w-10 h-9 sm:h-10 rounded-xl bg-[#f2f3ff] text-[#2a14b4] border border-indigo-100/80 flex items-center justify-center shrink-0 transition-all duration-300 group-open:bg-linear-to-r group-open:from-indigo-700 group-open:to-[#2a14b4] group-open:text-white group-open:border-transparent group-open:shadow-xs">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                </svg>
                            </div>
                            <h3 class="font-semibold text-[#131b2e] text-sm sm:text-base md:text-[16.5px] leading-snug tracking-[-0.2px] group-hover:text-[#2a14b4] transition-colors">
                                Siapa saja yang berhak mendaftar di portal Peternak Milenial?
                            </h3>
                        </div>
                        <div class="w-7 sm:w-8 h-7 sm:h-8 rounded-lg flex items-center justify-center shrink-0 text-[#767586] group-open:text-[#2a14b4] group-hover:text-[#2a14b4] transition-colors" aria-hidden="true">
                            <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </summary>
                    <div class="px-4.5 sm:px-5 md:px-6 pb-5 sm:pb-6 pt-2 border-t border-indigo-50/80 text-left">
                        <p class="font-normal text-[#464554] text-xs sm:text-sm md:text-[14.5px] leading-relaxed">
                            Seluruh pemuda, wirausaha pemula, kelompok peternak rakyat, pelaku UMKM olahan ternak, serta masyarakat umum konsumen di 38 kabupaten/kota se-Jawa Timur dapat mendaftarkan akun secara mandiri tanpa pungutan biaya.
                        </p>
                        <div class="pt-3.5 mt-2 flex items-center">
                            <a href="#support" class="inline-flex items-center gap-1.5 font-semibold text-xs sm:text-[13px] text-[#2a14b4] hover:text-indigo-800 transition-colors group/link focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-700">
                                <span>Hubungi posko informasi</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover/link:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </details>

                <!-- FAQ 2 -->
                <details class="group bg-white rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.04)] open:border-indigo-400/80 open:shadow-[0_12px_32px_-6px_rgba(42,20,180,0.12)] transition-all duration-300 overflow-hidden">
                    <summary class="flex items-center justify-between gap-3.5 sm:gap-4 p-4.5 sm:p-5 md:p-6 cursor-pointer list-none select-none [&::-webkit-details-marker]:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/60 rounded-2xl transition-colors">
                        <div class="flex items-center gap-3 sm:gap-4 min-w-0 text-left">
                            <div class="w-9 sm:w-10 h-9 sm:h-10 rounded-xl bg-[#f2f3ff] text-[#2a14b4] border border-indigo-100/80 flex items-center justify-center shrink-0 transition-all duration-300 group-open:bg-linear-to-r group-open:from-indigo-700 group-open:to-[#2a14b4] group-open:text-white group-open:border-transparent group-open:shadow-xs">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <h3 class="font-semibold text-[#131b2e] text-sm sm:text-base md:text-[16.5px] leading-snug tracking-[-0.2px] group-hover:text-[#2a14b4] transition-colors">
                                Apakah layanan siaga darurat kesmavet dikenakan biaya?
                            </h3>
                        </div>
                        <div class="w-7 sm:w-8 h-7 sm:h-8 rounded-lg flex items-center justify-center shrink-0 text-[#767586] group-open:text-[#2a14b4] group-hover:text-[#2a14b4] transition-colors" aria-hidden="true">
                            <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </summary>
                    <div class="px-4.5 sm:px-5 md:px-6 pb-5 sm:pb-6 pt-2 border-t border-indigo-50/80 text-left">
                        <p class="font-normal text-[#464554] text-xs sm:text-sm md:text-[14.5px] leading-relaxed">
                            Layanan pelaporan kesehatan dan konsultasi penyakit ternak bersama dokter hewan Puskeswan dinas merupakan fasilitas pelayanan publik resmi dari Pemprov Jawa Timur dan sepenuhnya gratis.
                        </p>
                        <div class="pt-3.5 mt-2 flex items-center">
                            <a href="{{ route('overview.layanan') }}" class="inline-flex items-center gap-1.5 font-semibold text-xs sm:text-[13px] text-[#2a14b4] hover:text-indigo-800 transition-colors group/link focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-700">
                                <span>Lihat overview layanan dokter</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover/link:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </details>

                <!-- FAQ 3 -->
                <details class="group bg-white rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.04)] open:border-indigo-400/80 open:shadow-[0_12px_32px_-6px_rgba(42,20,180,0.12)] transition-all duration-300 overflow-hidden">
                    <summary class="flex items-center justify-between gap-3.5 sm:gap-4 p-4.5 sm:p-5 md:p-6 cursor-pointer list-none select-none [&::-webkit-details-marker]:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/60 rounded-2xl transition-colors">
                        <div class="flex items-center gap-3 sm:gap-4 min-w-0 text-left">
                            <div class="w-9 sm:w-10 h-9 sm:h-10 rounded-xl bg-[#f2f3ff] text-[#2a14b4] border border-indigo-100/80 flex items-center justify-center shrink-0 transition-all duration-300 group-open:bg-linear-to-r group-open:from-indigo-700 group-open:to-[#2a14b4] group-open:text-white group-open:border-transparent group-open:shadow-xs">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                </svg>
                            </div>
                            <h3 class="font-semibold text-[#131b2e] text-sm sm:text-base md:text-[16.5px] leading-snug tracking-[-0.2px] group-hover:text-[#2a14b4] transition-colors">
                                Bagaimana prosedur sertifikasi Nomor Kontrol Veteriner (NKV)?
                            </h3>
                        </div>
                        <div class="w-7 sm:w-8 h-7 sm:h-8 rounded-lg flex items-center justify-center shrink-0 text-[#767586] group-open:text-[#2a14b4] group-hover:text-[#2a14b4] transition-colors" aria-hidden="true">
                            <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </summary>
                    <div class="px-4.5 sm:px-5 md:px-6 pb-5 sm:pb-6 pt-2 border-t border-indigo-50/80 text-left">
                        <p class="font-normal text-[#464554] text-xs sm:text-sm md:text-[14.5px] leading-relaxed">
                            Setelah akun terdaftar, peternak dapat mengikuti modul video pembelajaran mandiri, kelas Zoom, dan Bimtek lapangan melalui fitur LMS serta mengerjakan kuis evaluasi untuk memperoleh E-Sertifikat resmi Dinas Peternakan Jatim.
                        </p>
                        <div class="pt-3.5 mt-2 flex items-center">
                            <a href="{{ route('overview.lms') }}" class="inline-flex items-center gap-1.5 font-semibold text-xs sm:text-[13px] text-[#2a14b4] hover:text-indigo-800 transition-colors group/link focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-700">
                                <span>Lihat overview LMS &amp; Bimtek</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover/link:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </details>

                <!-- FAQ 4 -->
                <details class="group bg-white rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.04)] open:border-indigo-400/80 open:shadow-[0_12px_32px_-6px_rgba(42,20,180,0.12)] transition-all duration-300 overflow-hidden">
                    <summary class="flex items-center justify-between gap-3.5 sm:gap-4 p-4.5 sm:p-5 md:p-6 cursor-pointer list-none select-none [&::-webkit-details-marker]:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/60 rounded-2xl transition-colors">
                        <div class="flex items-center gap-3 sm:gap-4 min-w-0 text-left">
                            <div class="w-9 sm:w-10 h-9 sm:h-10 rounded-xl bg-[#f2f3ff] text-[#2a14b4] border border-indigo-100/80 flex items-center justify-center shrink-0 transition-all duration-300 group-open:bg-linear-to-r group-open:from-indigo-700 group-open:to-[#2a14b4] group-open:text-white group-open:border-transparent group-open:shadow-xs">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                </svg>
                            </div>
                            <h3 class="font-semibold text-[#131b2e] text-sm sm:text-base md:text-[16.5px] leading-snug tracking-[-0.2px] group-hover:text-[#2a14b4] transition-colors">
                                Dari mana sumber data rujukan harga pasar harian?
                            </h3>
                        </div>
                        <div class="w-7 sm:w-8 h-7 sm:h-8 rounded-lg flex items-center justify-center shrink-0 text-[#767586] group-open:text-[#2a14b4] group-hover:text-[#2a14b4] transition-colors" aria-hidden="true">
                            <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5 transform transition-transform duration-300 ease-in-out group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </summary>
                    <div class="px-4.5 sm:px-5 md:px-6 pb-5 sm:pb-6 pt-2 border-t border-indigo-50/80 text-left">
                        <p class="font-normal text-[#464554] text-xs sm:text-sm md:text-[14.5px] leading-relaxed">
                            Data harga harian dihimpun setiap pagi oleh petugas pencatat harga dinas langsung dari pasar-pasar hewan utama dan koperasi peternak di seluruh 38 kabupaten/kota di Jawa Timur.
                        </p>
                        <div class="pt-3.5 mt-2 flex items-center">
                            <a href="{{ route('harga-komoditas') }}" class="inline-flex items-center gap-1.5 font-semibold text-xs sm:text-[13px] text-[#2a14b4] hover:text-indigo-800 transition-colors group/link focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-700">
                                <span>Pantau harga komoditas</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover/link:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </details>

            </div>

            <!-- Aside Support Banner -->
            <aside id="support"
                class="mt-8 sm:mt-10 flex flex-col sm:flex-row items-center justify-between gap-3.5 sm:gap-4 p-4.5 sm:p-5 w-full max-w-[820px] bg-white rounded-2xl border border-indigo-100/90 shadow-[0_2px_12px_rgba(42,20,180,0.04)] text-center sm:text-left">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-[#e2e7ff] text-[#2a14b4] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M12 18h.01" />
                        </svg>
                    </div>
                    <span class="font-medium text-[#464554] text-xs sm:text-sm">
                        Belum menemukan jawaban Anda?
                    </span>
                </div>
                <a href="mailto:disnak@jatimprov.go.id"
                    class="inline-flex items-center gap-1.5 font-semibold text-xs sm:text-[13px] text-[#2a14b4] hover:text-indigo-800 hover:underline transition-colors shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-700 rounded-sm">
                    <span>Hubungi posko siaga dinas sekarang (0800-1-DARURAT)</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </aside>

        </div>
    </section>

    <x-public-cta />
@endsection
