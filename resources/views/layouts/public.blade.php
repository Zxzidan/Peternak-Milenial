<!DOCTYPE html>
<html lang="id" class="scroll-smooth overflow-x-hidden">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Peternak Milenial Jatim — Dinas Peternakan Provinsi Jawa Timur')</title>
    <meta name="description" content="@yield('meta_description', 'Portal terpadu Dinas Peternakan Provinsi Jawa Timur: Marketplace komoditas ASUH, LMS & Bimtek bersertifikat, layanan dokter hewan Puskeswan, dan rujukan harga pasar.')">

    <!-- Typography: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600;1,700&display=swap"
        rel="stylesheet">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800" rel="stylesheet" />

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --font-primary: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            --color-bg-primary: #faf8ff;
            --color-text-primary: #131b2e;
            --color-text-secondary: #464554;
            --color-text-softer: #767586;
            --color-border-subtle: #e2e7ff;
            --color-brand: #2a14b4;
        }

        html,
        body {
            max-width: 100%;
            overflow-x: hidden;
            background-color: var(--color-bg-primary);
            color: var(--color-text-primary);
            font-family: var(--font-primary);
        }

        body {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        details[open] summary ~ * {
            animation: accordion-expand 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes accordion-expand {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            details[open] summary ~ * {
                animation: none;
            }
        }
    </style>
    @stack('styles')
</head>

<body class="bg-[#faf8ff] text-[#131b2e] selection:bg-indigo-700 selection:text-white flex flex-col min-h-screen relative overflow-x-hidden">

    @php
        $publicNavItems = [
            ['route' => 'landing', 'label' => 'Beranda', 'match' => 'landing'],
            ['route' => 'overview.marketplace', 'label' => 'Marketplace', 'match' => 'overview.marketplace*'],
            ['route' => 'overview.lms', 'label' => 'LMS & Bimtek', 'match' => 'overview.lms'],
            ['route' => 'overview.layanan', 'label' => 'Layanan & Harga', 'match' => 'overview.layanan'],
            ['route' => 'faq', 'label' => 'Pusat Informasi', 'match' => 'faq'],
        ];
    @endphp

    <!-- 1. STICKY NAVIGATION BAR -->
    <header class="sticky top-0 z-50 w-full h-[68px] bg-white/95 backdrop-blur-[12px] border-b border-indigo-100/80 px-4 sm:px-6 md:px-8 lg:px-12 flex items-center shadow-[0px_4px_16px_rgba(42,20,180,0.04)] transition-all">
        <div class="max-w-[1180px] mx-auto w-full flex items-center justify-between gap-4">

            <!-- Brand Logo & Wordmark -->
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5 shrink-0 group focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-700 rounded-lg" title="Peternak Milenial Jawa Timur">
                <img src="{{ asset('img/Peternak Milenial.png') }}" alt="Peternak Milenial Jawa Timur Logo"
                    class="h-8 sm:h-9 w-auto max-w-[140px] sm:max-w-none object-contain transition-transform duration-200 group-hover:scale-[1.02]" />
            </a>

            <!-- Desktop Navigation Links (>= 1024px) -->
            <nav class="hidden lg:flex items-center gap-5 xl:gap-7 text-xs lg:text-[13.5px] font-medium text-[#464554]" aria-label="Navigasi Utama">
                @foreach ($publicNavItems as $item)
                    @php $isActive = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                        class="{{ $isActive ? 'text-[#2a14b4] font-semibold relative after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-linear-to-r after:from-indigo-700 after:to-[#2a14b4] after:rounded-full' : 'hover:text-[#2a14b4]' }} transition-colors py-1 whitespace-nowrap">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Action Buttons (Desktop & Tablet) -->
            <div class="hidden sm:flex items-center gap-2.5 lg:gap-3 shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-indigo-700 hover:bg-indigo-800 text-white shadow-sm shadow-indigo-950/20 transition-all duration-200 active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-700">
                        <span>Buka Dashboard</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" id="nav-masuk-btn"
                        class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs sm:text-sm font-medium text-[#464554] hover:text-[#2a14b4] hover:bg-[#eaedff]/60 transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-700">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" id="nav-login-btn"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-indigo-700 hover:bg-indigo-800 text-white shadow-sm shadow-indigo-950/20 transition-all duration-200 active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-700">
                        <span>Daftar Akun</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger Toggle (< 1024px) -->
            <button type="button" onclick="togglePublicMobileMenu()" id="mobile-menu-btn"
                class="lg:hidden p-2 rounded-xl text-[#464554] hover:text-[#2a14b4] hover:bg-[#eaedff]/60 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-700"
                aria-label="Buka menu navigasi" aria-expanded="false">
                <svg id="hamburger-icon" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

        </div>
    </header>

    <!-- Mobile Navigation Drawer Backdrop & Drawer (< 1024px) -->
    <div id="mobile-menu-backdrop" onclick="closePublicMobileMenu()" class="fixed inset-0 bg-slate-900/30 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity" aria-hidden="true"></div>
    <div id="mobile-menu" class="fixed top-[68px] left-0 right-0 bg-white/98 backdrop-blur-xl border-b border-indigo-100 shadow-2xl z-40 hidden lg:hidden px-5 py-6 transition-all">
        <nav class="flex flex-col gap-2 text-sm font-medium text-[#464554]">
            @foreach ($publicNavItems as $item)
                @php $isActive = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}" onclick="closePublicMobileMenu()"
                    class="py-2.5 px-3.5 rounded-xl transition-colors {{ $isActive ? 'bg-[#e2e7ff] text-[#2a14b4] font-semibold' : 'hover:bg-[#faf8ff] hover:text-[#2a14b4]' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="pt-4 mt-2 border-t border-slate-100 flex flex-col gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}" class="w-full text-center py-2.5 rounded-xl text-sm font-bold bg-indigo-700 text-white shadow-sm">
                        Buka Dashboard
                    </a>
                @else
                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="{{ route('login') }}" class="w-full text-center py-2.5 rounded-xl text-sm font-medium text-[#464554] border border-slate-200 hover:bg-slate-50 transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="w-full text-center py-2.5 rounded-xl text-sm font-bold bg-indigo-700 text-white shadow-sm">
                            Daftar Akun
                        </a>
                    </div>
                @endauth
            </div>
        </nav>
    </div>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="w-full bg-[#f2f3ff] border-t border-indigo-100/70 px-4 sm:px-6 md:px-8 lg:px-12 py-8 sm:py-10 text-xs text-[#464554]">
        <div class="max-w-[1180px] mx-auto w-full flex flex-col md:flex-row items-center justify-between gap-5 sm:gap-6 text-center md:text-left">

            <!-- Brand Identity Lockup -->
            <div class="flex flex-col sm:flex-row items-center gap-3 sm:gap-4">
                <a href="{{ route('landing') }}" class="flex items-center gap-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-700 rounded-lg">
                    <img src="{{ asset('img/Peternak Milenial.png') }}" alt="Peternak Milenial Logo" class="h-7 sm:h-8 w-auto object-contain" />
                </a>
                <span class="hidden sm:inline-block w-px h-4 bg-indigo-200" aria-hidden="true"></span>
                <p class="text-[11.5px] sm:text-xs text-[#767586]">
                    &copy; {{ date('Y') }} Dinas Peternakan Provinsi Jawa Timur. Seluruh Hak Cipta Dilindungi.
                </p>
            </div>

            <!-- Supporting Official Links -->
            <div class="flex flex-wrap items-center justify-center md:justify-end gap-4 sm:gap-5 text-[11.5px] sm:text-xs text-[#464554]">
                <a href="{{ route('landing') }}" class="hover:text-[#2a14b4] transition-colors">Beranda</a>
                <a href="{{ route('overview.marketplace') }}" class="hover:text-[#2a14b4] transition-colors">Marketplace</a>
                <a href="{{ route('overview.lms') }}" class="hover:text-[#2a14b4] transition-colors">LMS &amp; Bimtek</a>
                <a href="{{ route('overview.layanan') }}" class="hover:text-[#2a14b4] transition-colors">Layanan &amp; Harga</a>
                <a href="{{ route('faq') }}" class="hover:text-[#2a14b4] transition-colors">Pusat Informasi</a>
                <a href="mailto:disnak@jatimprov.go.id" class="hover:text-[#2a14b4] transition-colors">disnak@jatimprov.go.id</a>
            </div>

        </div>
    </footer>

    <!-- Interactive Client Scripts for Drawer -->
    <script>
        function togglePublicMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const backdrop = document.getElementById('mobile-menu-backdrop');
            const btn = document.getElementById('mobile-menu-btn');
            const hamburgerIcon = document.getElementById('hamburger-icon');
            const closeIcon = document.getElementById('close-icon');

            if (menu) {
                const isOpening = menu.classList.contains('hidden');
                menu.classList.toggle('hidden');
                if (backdrop) backdrop.classList.toggle('hidden', !isOpening);
                if (btn) btn.setAttribute('aria-expanded', isOpening ? 'true' : 'false');
                if (hamburgerIcon && closeIcon) {
                    hamburgerIcon.classList.toggle('hidden', isOpening);
                    closeIcon.classList.toggle('hidden', !isOpening);
                }
            }
        }

        function closePublicMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const backdrop = document.getElementById('mobile-menu-backdrop');
            const btn = document.getElementById('mobile-menu-btn');
            const hamburgerIcon = document.getElementById('hamburger-icon');
            const closeIcon = document.getElementById('close-icon');

            if (menu) menu.classList.add('hidden');
            if (backdrop) backdrop.classList.add('hidden');
            if (btn) btn.setAttribute('aria-expanded', 'false');
            if (hamburgerIcon) hamburgerIcon.classList.remove('hidden');
            if (closeIcon) closeIcon.classList.add('hidden');
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePublicMobileMenu();
            }
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                closePublicMobileMenu();
            }
        });
    </script>
    @stack('scripts')
</body>

</html>
