@props([
    'badge' => 'Program Pembinaan Terpadu Dinas Peternakan Jatim',
    'title' => 'Wujudkan Peternakan Tangguh & Modern di Jawa Timur',
    'description' => 'Daftarkan kelompok atau unit usaha peternakan Anda sekarang untuk mendapatkan akses bimbingan teknis, pengawasan medis 24 jam, dan integrasi pasar daerah.',
    'primaryRoute' => route('register'),
    'primaryLabel' => 'Daftar Akun Sekarang',
    'secondaryRoute' => route('login'),
    'secondaryLabel' => 'Masuk ke Portal',
])

<section class="py-12 sm:py-16 lg:py-20 px-4 sm:px-6 md:px-8 lg:px-12 w-full bg-[#faf8ff]">
    <div class="max-w-[1180px] mx-auto w-full">
        <div
            class="max-w-[940px] mx-auto px-6 sm:px-10 md:px-14 lg:px-16 py-10 sm:py-14 lg:py-16 relative bg-linear-to-r from-[#1e1b4b] via-indigo-900 to-[#2a14b4] rounded-2xl sm:rounded-3xl overflow-hidden shadow-[0_20px_40px_-15px_rgba(42,20,180,0.35)] flex flex-col items-center text-center">

            <!-- Ambient Soft Glow Overlays -->
            <div class="absolute -top-32 -left-32 w-80 h-80 bg-white/10 rounded-full blur-[48px] pointer-events-none" aria-hidden="true"></div>
            <div class="absolute -right-32 -bottom-32 w-80 h-80 bg-indigo-500/20 rounded-full blur-[48px] pointer-events-none" aria-hidden="true"></div>

            <div class="flex flex-col max-w-2xl items-center gap-3.5 sm:gap-4 relative z-10">
                <span class="inline-block px-3 py-1 rounded-full bg-white/15 backdrop-blur-xs text-[11px] sm:text-xs font-semibold text-white border border-white/25 shadow-xs">
                    {{ $badge }}
                </span>

                <h2 class="font-extrabold text-white text-xl sm:text-2xl md:text-3xl lg:text-4xl text-center tracking-tight leading-tight sm:leading-[1.2]">
                    {{ $title }}
                </h2>

                <div class="w-full bg-white/10 backdrop-blur-xs rounded-xl px-4 py-2.5 sm:px-5 sm:py-3.5 my-1 sm:my-2 border border-white/15">
                    <p class="font-normal text-white/95 text-xs sm:text-sm md:text-[14.5px] text-center leading-relaxed">
                        {{ $description }}
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 sm:gap-3.5 w-full sm:w-auto pt-2 sm:pt-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="inline-flex items-center justify-center gap-2 px-6 sm:px-8 py-3 sm:py-3.5 bg-white hover:bg-[#f2f3ff] text-[#2a14b4] rounded-xl font-bold text-xs sm:text-sm shadow-[0_8px_16px_-4px_rgba(0,0,0,0.15)] transition-all duration-200 active:scale-[0.98] group text-center focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            <span>Buka Dashboard Sistem</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5"
                                fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ $secondaryRoute }}"
                            class="inline-flex items-center justify-center px-5 sm:px-7 py-3 sm:py-3.5 bg-white/15 hover:bg-white/25 text-white border border-white/25 rounded-xl font-semibold text-xs sm:text-sm backdrop-blur-xs transition-colors duration-200 active:scale-[0.98] text-center focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            {{ $secondaryLabel }}
                        </a>
                        <a href="{{ $primaryRoute }}"
                            class="inline-flex items-center justify-center gap-2 px-6 sm:px-8 py-3 sm:py-3.5 bg-white hover:bg-[#f2f3ff] text-[#2a14b4] rounded-xl font-bold text-xs sm:text-sm shadow-[0_8px_16px_-4px_rgba(0,0,0,0.15)] transition-all duration-200 active:scale-[0.98] group text-center focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            <span>{{ $primaryLabel }}</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5"
                                fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>
