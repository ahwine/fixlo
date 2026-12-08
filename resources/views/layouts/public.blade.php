<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fixlo')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=4">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=4">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=4">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=4">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
@php
    $activeNav = match (true) {
        request()->is('guides*') || request()->is('devices*') || request()->is('repair-guides*') || request()->is('brands*') => 'panduan',
        request()->is('troubleshoot*') => 'troubleshoot',
        request()->is('essentials*') => 'essentials',
        request()->is('community*') => 'community',
        request()->is('service-centers*') => 'service',
        default => '',
    };
@endphp
<body
    class="bg-white text-[#101a2c] antialiased font-sans flex flex-col min-h-screen"
    x-data="{
        activeNav: '{{ $activeNav }}',
        hoveredNav: null,
        navOpen: false,
        megaOpen: false,
        megaPinned: false,
        megaCloseTimer: null,
        selectedNav() {
            if (this.hoveredNav !== null) {
                return this.hoveredNav;
            }
            if (this.megaOpen) {
                return 'panduan';
            }
            return this.activeNav;
        },
        enterPanduan() {
            clearTimeout(this.megaCloseTimer);
            this.hoveredNav = 'panduan';
            this.megaOpen = true;
        },
        leavePanduan() {
            if (this.hoveredNav === 'panduan') {
                this.hoveredNav = null;
            }
            if (this.megaPinned) {
                return;
            }
            clearTimeout(this.megaCloseTimer);
            this.megaCloseTimer = setTimeout(() => {
                if (!this.megaPinned && this.hoveredNav !== 'panduan') {
                    this.megaOpen = false;
                }
            }, 90);
        },
        enterMegaPanel() {
            clearTimeout(this.megaCloseTimer);
            this.hoveredNav = null;
            this.megaOpen = true;
        },
        leaveMegaPanel() {
            if (this.megaPinned) {
                return;
            }
            clearTimeout(this.megaCloseTimer);
            this.megaCloseTimer = setTimeout(() => {
                if (!this.megaPinned && this.hoveredNav !== 'panduan') {
                    this.megaOpen = false;
                }
            }, 90);
        },
        enterSiblingNav(key) {
            clearTimeout(this.megaCloseTimer);
            this.hoveredNav = key;
            if (!this.megaPinned) {
                this.megaOpen = false;
            }
        },
        leaveSiblingNav(key) {
            if (this.hoveredNav === key) {
                this.hoveredNav = null;
            }
        },
        clearHoverOutsideNav() {
            this.hoveredNav = null;
            if (!this.megaPinned) {
                clearTimeout(this.megaCloseTimer);
                this.megaOpen = false;
            }
        },
        togglePinMega() {
            clearTimeout(this.megaCloseTimer);
            if (this.megaOpen && this.megaPinned) {
                this.megaPinned = false;
                this.megaOpen = false;
            } else {
                this.megaPinned = true;
                this.megaOpen = true;
            }
        },
        closeMegaAll() {
            clearTimeout(this.megaCloseTimer);
            this.megaPinned = false;
            this.megaOpen = false;
        }
    }"
>

    <!-- Header Gelap Matte (#11161d) dengan Seleksi Blok Hover Penuh -->
    <header
        class="sticky top-0 z-40 w-full bg-[#11161d] text-white border-b border-[#232d3b]"
        @keydown.escape.window="closeMegaAll(); navOpen = false"
        @click.outside="closeMegaAll()"
    >
        <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-7 xl:px-12">
            <div class="flex items-center justify-between gap-4 lg:gap-6 h-16">

                <!-- Kiri: Logo Hexagon Amber Isometrik + Navigasi Seleksi Tunggal Instan 0ms -->
                <div class="flex items-stretch gap-3 xl:gap-5 h-full flex-shrink-0">
                    <a
                        href="{{ route('home') }}"
                        @mouseenter="clearHoverOutsideNav()"
                        class="flex items-center pr-2 hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#ffad20]"
                    >
                        <x-fixlo-logo variant="white" class="h-[26px] sm:h-7 w-auto" />
                    </a>

                    <nav
                        aria-label="Navigasi utama"
                        @mouseleave="hoveredNav = null"
                        class="hidden lg:flex items-stretch h-full text-[14px] font-bold"
                    >
                        <div
                            class="relative flex items-stretch h-full"
                            @mouseenter="enterPanduan()"
                            @mousemove="if (hoveredNav !== 'panduan') enterPanduan()"
                            @mouseleave="leavePanduan()"
                        >
                            <button
                                type="button"
                                @click="togglePinMega()"
                                @focus="hoveredNav = 'panduan'"
                                @blur="if (hoveredNav === 'panduan') hoveredNav = null"
                                :aria-expanded="megaOpen.toString()"
                                aria-controls="desktop-guide-mega"
                                class="h-full px-5 inline-flex items-center justify-center rounded-none text-white active:bg-[#2c3849] transition-none cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#ffad20]"
                                :class="selectedNav() === 'panduan' ? 'bg-[#232d3b]' : 'bg-transparent'"
                            >
                                <span>Panduan</span>
                            </button>
                        </div>

                        <a
                            href="{{ route('troubleshoot.index') }}"
                            @mouseenter="enterSiblingNav('troubleshoot')"
                            @mousemove="if (hoveredNav !== 'troubleshoot') enterSiblingNav('troubleshoot')"
                            @mouseleave="leaveSiblingNav('troubleshoot')"
                            @focus="enterSiblingNav('troubleshoot')"
                            @blur="leaveSiblingNav('troubleshoot')"
                            class="h-full px-5 inline-flex items-center justify-center rounded-none text-white active:bg-[#2c3849] transition-none focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#ffad20]"
                            :class="selectedNav() === 'troubleshoot' ? 'bg-[#232d3b]' : 'bg-transparent'"
                        >
                            Cek Gejala
                        </a>
                        <a
                            href="{{ route('essentials.index') }}"
                            @mouseenter="enterSiblingNav('essentials')"
                            @mousemove="if (hoveredNav !== 'essentials') enterSiblingNav('essentials')"
                            @mouseleave="leaveSiblingNav('essentials')"
                            @focus="enterSiblingNav('essentials')"
                            @blur="leaveSiblingNav('essentials')"
                            class="h-full px-5 inline-flex items-center justify-center rounded-none text-white active:bg-[#2c3849] transition-none focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#ffad20]"
                            :class="selectedNav() === 'essentials' ? 'bg-[#232d3b]' : 'bg-transparent'"
                        >
                            Peralatan
                        </a>
                        <a
                            href="{{ route('community.index') }}"
                            @mouseenter="enterSiblingNav('community')"
                            @mousemove="if (hoveredNav !== 'community') enterSiblingNav('community')"
                            @mouseleave="leaveSiblingNav('community')"
                            @focus="enterSiblingNav('community')"
                            @blur="leaveSiblingNav('community')"
                            class="h-full px-5 inline-flex items-center justify-center rounded-none text-white active:bg-[#2c3849] transition-none focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#ffad20]"
                            :class="selectedNav() === 'community' ? 'bg-[#232d3b]' : 'bg-transparent'"
                        >
                            Komunitas
                        </a>
                        <a
                            href="{{ route('service-centers.index') }}"
                            @mouseenter="enterSiblingNav('service')"
                            @mousemove="if (hoveredNav !== 'service') enterSiblingNav('service')"
                            @mouseleave="leaveSiblingNav('service')"
                            @focus="enterSiblingNav('service')"
                            @blur="leaveSiblingNav('service')"
                            class="h-full px-5 inline-flex items-center justify-center rounded-none text-white active:bg-[#2c3849] transition-none focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#ffad20]"
                            :class="selectedNav() === 'service' ? 'bg-[#232d3b]' : 'bg-transparent'"
                        >
                            Service Center
                        </a>
                    </nav>
                </div>

                <!-- Tengah: Search Bar Siku Tajam (0px) dengan Shortcut "/" -->
                <div class="hidden md:block flex-1 max-w-[450px] xl:max-w-[520px]" @mouseenter="clearHoverOutsideNav()">
                    <form action="{{ route('search') }}" method="GET" role="search" class="relative flex items-center bg-[#f4f6f9] focus-within:bg-white rounded-none border border-[#2d3d5b] focus-within:border-[#ffad20]">
                        <label for="header-search-input" class="sr-only">Cari perangkat, model, gejala, atau panduan</label>
                        <svg class="w-4 h-4 text-[#4b5668] ml-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input
                            id="header-search-input"
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari perangkat, nomor model, atau panduan..."
                            class="w-full bg-transparent text-[#101a2c] placeholder-[#4b5668] text-[13.5px] px-2.5 py-2 border-0 focus:ring-0"
                        >
                        <kbd
                            title="Tekan / untuk fokus mencari"
                            aria-hidden="true"
                            class="mr-2.5 px-1.5 py-0.5 text-[11px] font-mono font-bold text-[#4b5668] bg-white border border-[#cbd5e1] rounded-none flex-shrink-0"
                        >/</kbd>
                    </form>
                </div>

                <!-- Kanan: Tombol Masuk & Daftar Siku Tajam Industrial (0px Non-Rounded) -->
                <div class="hidden lg:flex items-center gap-2 text-xs font-extrabold flex-shrink-0">
                    @auth
                        <a href="{{ route('community.guides.create') }}" class="px-4 h-10 inline-flex items-center rounded-none border border-[#3a4d70] bg-[#141f35] hover:border-white text-white uppercase tracking-[0.8px] transition-colors">
                            Tulis Panduan
                        </a>
                        <a href="{{ route('dashboard') }}" class="px-3.5 h-10 inline-flex items-center rounded-none border border-transparent hover:border-[#3a4d70] text-slate-100 hover:text-[#ffad20] uppercase tracking-[0.8px] transition-colors">
                            Akun Saya
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-3 h-10 inline-flex items-center rounded-none text-[#c3cfdf] hover:text-white uppercase tracking-[0.8px] transition-colors">
                                Keluar
                            </button>
                        </form>
                    @else
                        <div class="inline-flex items-stretch">
                            <a
                                href="{{ route('login') }}"
                                class="px-4 h-10 inline-flex items-center justify-center rounded-none border border-[#3d5073] hover:border-white bg-transparent hover:bg-white/5 text-white uppercase tracking-[0.9px] transition-colors"
                            >
                                Masuk
                            </a>
                            <a
                                href="{{ route('register') }}"
                                class="px-4 h-10 inline-flex items-center justify-center rounded-none border border-[#ffad20] bg-[#ffad20] hover:bg-[#ffc04d] text-[#0b111e] uppercase tracking-[0.9px] transition-colors"
                            >
                                Daftar
                            </a>
                        </div>
                    @endauth
                </div>

                <!-- Tombol Mobile (0px Sharp) -->
                <div class="flex items-center gap-2 lg:hidden">
                    <a
                        href="{{ route('search') }}"
                        aria-label="Cari di Fixlo"
                        class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-none border border-[#2d3e5e] text-slate-100 hover:bg-[#17233a]"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </a>
                    <button
                        type="button"
                        @click="navOpen = !navOpen"
                        :aria-expanded="navOpen.toString()"
                        aria-controls="mobile-nav-drawer"
                        class="inline-flex items-center gap-2 px-3.5 h-11 rounded-none border border-[#2d3e5e] text-slate-100 hover:bg-[#17233a] text-xs font-extrabold uppercase tracking-wider"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span>Menu</span>
                    </button>
                </div>

            </div>
        </div>

        <!-- Mega-Menu Panduan 6 Kolom Editorial dengan Banner SVG Horizontal Sejajar Teks -->
        @if(isset($navCategories) && $navCategories->isNotEmpty())
            <div
                id="desktop-guide-mega"
                x-show="megaOpen"
                @mouseenter="enterMegaPanel()"
                @mouseleave="leaveMegaPanel()"
                style="display: none;"
                class="hidden lg:block absolute top-full left-0 right-0 bg-white text-[#101a2c] border-b border-[#cfd6e0] shadow-xl"
            >
                <div class="w-full max-w-[1400px] mx-auto px-8 pt-6 pb-6">
                    <div class="grid grid-cols-6 gap-6">
                        @foreach($navCategories as $navCat)
                            <div class="flex flex-col">
                                <a
                                    href="{{ route('guides.category', $navCat->slug) }}"
                                    class="block text-[11.5px] font-extrabold uppercase tracking-[1.4px] text-[#0b111e] hover:text-[#245cd7] mb-2.5"
                                >
                                    {{ $navCat->name }}
                                </a>

                                <a
                                    href="{{ route('guides.category', $navCat->slug) }}"
                                    class="block w-full mb-2.5 hover:opacity-95 transition-opacity"
                                >
                                    <x-mega-category-banner :slug="$navCat->slug" />
                                </a>

                                <ul class="space-y-0 text-[13px] leading-[1.35]">
                                    @foreach($navCat->navBrands as $navBrand)
                                        <li>
                                            <a
                                                href="{{ route('guides.brand', [$navCat->slug, $navBrand->slug]) }}"
                                                class="block py-[3px] font-medium text-[#3e4a5c] hover:text-[#0b111e] hover:underline"
                                            >
                                                {{ $navBrand->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                    <li class="pt-1.5">
                                        <a
                                            href="{{ route('guides.category', $navCat->slug) }}"
                                            class="inline-block text-xs font-extrabold text-[#0b111e] hover:text-[#245cd7] hover:underline"
                                        >
                                            Semua {{ $navCat->name }}
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Baris Bawah Mega-Menu yang Bersih & Terarah -->
                <div class="w-full bg-[#f4f6f9] border-t border-[#e2e7ef]">
                    <div class="w-full max-w-[1400px] mx-auto px-8 py-3 flex items-center gap-2 text-[13px]">
                        <span class="text-[#4b5668]">Tidak menemukan merek atau model perangkatmu?</span>
                        <a
                            href="{{ route('guides.index') }}"
                            class="font-extrabold text-[#0b111e] underline underline-offset-4 hover:text-[#245cd7]"
                        >
                            Telusuri katalog perangkat
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Drawer Navigasi Mobile -->
        <div
            id="mobile-nav-drawer"
            x-show="navOpen"
            style="display: none;"
            class="lg:hidden bg-[#121c30] border-t border-[#243654] px-4 py-4 space-y-2 text-sm font-bold"
        >
            <form action="{{ route('search') }}" method="GET" role="search" class="md:hidden pb-2">
                <label for="mobile-search-input" class="sr-only">Cari perangkat atau panduan</label>
                <div class="flex">
                    <input
                        id="mobile-search-input"
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari perangkat, model, atau gejala..."
                        class="flex-1 bg-white text-[#101a2c] placeholder-[#4b5668] text-sm px-3 py-2.5 rounded-none border-0"
                    >
                    <button type="submit" class="px-4 py-2.5 min-h-[44px] rounded-none bg-[#ffad20] text-[#0b111e] font-extrabold text-xs uppercase tracking-wider">
                        Cari
                    </button>
                </div>
            </form>

            <a href="{{ route('guides.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-none hover:bg-[#1a2945] {{ request()->is('guides*') ? 'text-[#ffad20] bg-[#1a2945]' : 'text-slate-100' }}">Panduan</a>
            <a href="{{ route('troubleshoot.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-none hover:bg-[#1a2945] {{ request()->is('troubleshoot*') ? 'text-[#ffad20] bg-[#1a2945]' : 'text-slate-100' }}">Cek Gejala</a>
            <a href="{{ route('essentials.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-none hover:bg-[#1a2945] {{ request()->is('essentials*') ? 'text-[#ffad20] bg-[#1a2945]' : 'text-slate-100' }}">Peralatan</a>
            <a href="{{ route('community.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-none hover:bg-[#1a2945] {{ request()->is('community*') ? 'text-[#ffad20] bg-[#1a2945]' : 'text-slate-100' }}">Komunitas</a>
            <a href="{{ route('service-centers.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-none hover:bg-[#1a2945] {{ request()->is('service-centers*') ? 'text-[#ffad20] bg-[#1a2945]' : 'text-slate-100' }}">Service Center</a>

            <div class="pt-3 mt-2 border-t border-[#243654] flex flex-wrap gap-2">
                @auth
                    <a href="{{ route('community.guides.create') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-none border border-[#3d5073] text-white text-xs uppercase tracking-wider font-extrabold">Tulis Panduan</a>
                    <a href="{{ route('dashboard') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-none bg-white text-[#0b111e] text-xs uppercase tracking-wider font-extrabold">Akun Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 min-h-[44px] rounded-none border border-[#3d5073] text-[#c3cfdf] text-xs uppercase tracking-wider">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 min-h-[44px] inline-flex items-center rounded-none border border-[#3d5073] text-white text-xs uppercase tracking-wider font-extrabold">Masuk</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 min-h-[44px] inline-flex items-center rounded-none bg-[#ffad20] text-[#0b111e] text-xs uppercase tracking-wider font-extrabold">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-grow">
        @if(session('success'))
            <div class="max-w-[1360px] mx-auto px-4 sm:px-8 pt-6">
                <div class="bg-emerald-50 border border-emerald-300 text-emerald-950 rounded-none px-4 py-3 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-[1360px] mx-auto px-4 sm:px-8 pt-6">
                <div class="bg-rose-50 border border-rose-300 text-rose-950 rounded-none px-4 py-3 text-sm font-semibold">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-[#11161d] text-white border-t border-[#232d3b] py-11 mt-16">
        <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-7">
            <div class="space-y-2.5">
                <a href="{{ route('home') }}" class="inline-flex items-center hover:opacity-90 transition-opacity">
                    <x-fixlo-logo variant="white" class="h-7 w-auto" />
                </a>
                <p class="text-[13px] text-[#bac7da]">
                    Dokumentasi servis perangkat, cek gejala kerusakan, dan direktori pusat servis resmi.
                </p>
            </div>
            <div class="flex flex-wrap gap-x-6 gap-y-2 text-[13px] text-slate-200 font-semibold items-center">
                <a href="{{ route('guides.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Panduan</a>
                <a href="{{ route('troubleshoot.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Cek Gejala</a>
                <a href="{{ route('essentials.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Peralatan</a>
                <a href="{{ route('community.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Komunitas</a>
                <a href="{{ route('service-centers.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Service Center</a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('keydown', function (e) {
            if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;
            const tag = (document.activeElement && document.activeElement.tagName || '').toLowerCase();
            if (tag === 'input' || tag === 'textarea' || tag === 'select' || (document.activeElement && document.activeElement.isContentEditable)) return;
            const searchInput = document.getElementById('header-search-input');
            if (searchInput && searchInput.offsetParent !== null) {
                e.preventDefault();
                searchInput.focus();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
