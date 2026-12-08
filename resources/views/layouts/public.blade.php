<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fixlo - Panduan Perbaikan & Cek Gejala Perangkat')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-white text-[#101a2c] antialiased font-sans flex flex-col min-h-screen" x-data="{ navOpen: false, megaOpen: false }">

    <!-- Header Gelap Melebar Penuh (Industrial Sharp Layout) -->
    <header class="sticky top-0 z-40 w-full bg-[#101a2c] text-white border-b border-[#1e2d47]" @keydown.escape.window="megaOpen = false; navOpen = false">
        <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-7 xl:px-12">
            <div class="flex items-center justify-between gap-4 lg:gap-7 h-16">

                <!-- Kiri: Logo + Navigasi Utama -->
                <div class="flex items-center gap-6 xl:gap-8 flex-shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center py-1 hover:opacity-90 transition-opacity">
                        <img src="{{ asset('images/fixlo-logo-white.png') }}" alt="Fixlo" width="118" height="35" fetchpriority="high" class="h-7 sm:h-8 w-auto">
                    </a>

                    <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-5 xl:gap-6 text-[13.5px] font-bold">
                        <div
                            class="relative"
                            @mouseenter="megaOpen = true"
                            @mouseleave="megaOpen = false"
                        >
                            <div class="inline-flex items-center gap-0.5">
                                <a
                                    href="{{ route('guides.index') }}"
                                    class="py-2.5 transition-colors {{ request()->is('guides*') || request()->is('devices*') || request()->is('repair-guides*') || request()->is('brands*') ? 'text-[#ffad20]' : 'text-slate-100 hover:text-[#ffad20]' }}"
                                >
                                    Panduan
                                </a>
                                <button
                                    type="button"
                                    @click="megaOpen = !megaOpen"
                                    :aria-expanded="megaOpen.toString()"
                                    aria-controls="desktop-guide-mega"
                                    aria-label="Buka daftar kategori panduan"
                                    class="p-1 min-h-[44px] inline-flex items-center text-slate-300 hover:text-[#ffad20]"
                                >
                                    <svg class="w-3.5 h-3.5 transition-transform" :class="megaOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <a href="{{ route('troubleshoot.index') }}" class="py-2.5 transition-colors {{ request()->is('troubleshoot*') ? 'text-[#ffad20]' : 'text-slate-100 hover:text-[#ffad20]' }}">
                            Cek Gejala
                        </a>
                        <a href="{{ route('essentials.index') }}" class="py-2.5 transition-colors {{ request()->is('essentials*') ? 'text-[#ffad20]' : 'text-slate-100 hover:text-[#ffad20]' }}">
                            Peralatan
                        </a>
                        <a href="{{ route('community.index') }}" class="py-2.5 transition-colors {{ request()->is('community*') ? 'text-[#ffad20]' : 'text-slate-100 hover:text-[#ffad20]' }}">
                            Komunitas
                        </a>
                        <a href="{{ route('service-centers.index') }}" class="py-2.5 transition-colors {{ request()->is('service-centers*') ? 'text-[#ffad20]' : 'text-slate-100 hover:text-[#ffad20]' }}">
                            Service Center
                        </a>
                    </nav>
                </div>

                <!-- Tengah: Search Bar Tegas dengan Placeholder & Shortcut "/" -->
                <div class="hidden md:block flex-1 max-w-[460px] xl:max-w-[540px]">
                    <form action="{{ route('search') }}" method="GET" role="search" class="relative flex items-center bg-[#f4f6f9] focus-within:bg-white rounded-[3px] border border-[#2a3c5c] focus-within:border-[#ffad20]">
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
                            class="mr-2.5 px-1.5 py-0.5 text-[11px] font-mono font-bold text-[#4b5668] bg-white border border-[#cbd5e1] rounded-[2px] flex-shrink-0"
                        >/</kbd>
                    </form>
                </div>

                <!-- Kanan: Aksi Pengguna -->
                <div class="hidden lg:flex items-center gap-3.5 text-[13.5px] font-bold flex-shrink-0">
                    @auth
                        <a href="{{ route('community.guides.create') }}" class="px-3.5 py-2 min-h-[40px] inline-flex items-center rounded-[3px] border border-[#34496e] bg-[#17263f] hover:bg-[#1f3252] text-white text-xs font-bold transition-colors">
                            Tulis Panduan
                        </a>
                        <a href="{{ route('dashboard') }}" class="px-2 py-2 text-slate-100 hover:text-[#ffad20] transition-colors">
                            Akun Saya
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-2 py-2 text-xs font-semibold text-[#c3cfdf] hover:text-white transition-colors">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-2.5 py-2 min-h-[44px] inline-flex items-center text-slate-100 hover:text-[#ffad20] transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 min-h-[40px] inline-flex items-center justify-center rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-[13px] transition-colors">
                            Daftar
                        </a>
                    @endauth
                </div>

                <!-- Tombol Mobile -->
                <div class="flex items-center gap-2 lg:hidden">
                    <a
                        href="{{ route('search') }}"
                        aria-label="Cari di Fixlo"
                        class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-[3px] border border-[#2c3f61] text-slate-100 hover:bg-[#192842]"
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
                        class="inline-flex items-center gap-2 px-3.5 py-2 min-h-[44px] rounded-[3px] border border-[#2c3f61] text-slate-100 hover:bg-[#192842] text-sm font-bold"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span>Menu</span>
                    </button>
                </div>

            </div>
        </div>

        <!-- Mega-Menu Panduan Desktop (Tajam 0px, Lebar Terpisah dari Header) -->
        @if(isset($navCategories) && $navCategories->isNotEmpty())
            <div
                id="desktop-guide-mega"
                x-show="megaOpen"
                @mouseenter="megaOpen = true"
                @mouseleave="megaOpen = false"
                style="display: none;"
                class="hidden lg:block absolute top-full left-0 right-0 bg-white text-[#101a2c] border-b-2 border-[#101a2c] shadow-lg py-6 px-8"
            >
                <div class="max-w-[1360px] mx-auto grid grid-cols-6 gap-6">
                    @foreach($navCategories as $navCat)
                        <div class="space-y-1.5 border-l border-[#dfe4ec] pl-4 first:border-l-0 first:pl-0">
                            <a href="{{ route('guides.category', $navCat->slug) }}" class="block font-extrabold text-sm text-[#101a2c] hover:text-[#245cd7]">
                                {{ $navCat->name }}
                            </a>
                            @foreach($navCat->navBrands as $navBrand)
                                <a href="{{ route('guides.brand', [$navCat->slug, $navBrand->slug]) }}" class="block text-[13px] text-[#4b5668] hover:text-[#245cd7] py-0.5">
                                    {{ $navBrand->name }}
                                </a>
                            @endforeach
                            <a href="{{ route('guides.category', $navCat->slug) }}" class="inline-block text-xs font-extrabold text-[#245cd7] hover:underline pt-1">
                                Lihat semua
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Drawer Navigasi Mobile -->
        <div
            id="mobile-nav-drawer"
            x-show="navOpen"
            style="display: none;"
            class="lg:hidden bg-[#152238] border-t border-[#243654] px-4 py-4 space-y-2 text-sm font-bold"
        >
            <form action="{{ route('search') }}" method="GET" role="search" class="md:hidden pb-2">
                <label for="mobile-search-input" class="sr-only">Cari perangkat atau panduan</label>
                <div class="flex gap-1.5">
                    <input
                        id="mobile-search-input"
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari perangkat, model, atau gejala..."
                        class="flex-1 bg-white text-[#101a2c] placeholder-[#4b5668] text-sm px-3 py-2.5 rounded-[3px] border-0"
                    >
                    <button type="submit" class="px-4 py-2.5 min-h-[44px] rounded-[3px] bg-[#ffad20] text-[#101a2c] font-extrabold text-xs">
                        Cari
                    </button>
                </div>
            </form>

            <a href="{{ route('guides.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-[3px] hover:bg-[#1d2e4a] {{ request()->is('guides*') ? 'text-[#ffad20] bg-[#1d2e4a]' : 'text-slate-100' }}">Panduan</a>
            <a href="{{ route('troubleshoot.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-[3px] hover:bg-[#1d2e4a] {{ request()->is('troubleshoot*') ? 'text-[#ffad20] bg-[#1d2e4a]' : 'text-slate-100' }}">Cek Gejala</a>
            <a href="{{ route('essentials.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-[3px] hover:bg-[#1d2e4a] {{ request()->is('essentials*') ? 'text-[#ffad20] bg-[#1d2e4a]' : 'text-slate-100' }}">Peralatan</a>
            <a href="{{ route('community.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-[3px] hover:bg-[#1d2e4a] {{ request()->is('community*') ? 'text-[#ffad20] bg-[#1d2e4a]' : 'text-slate-100' }}">Komunitas</a>
            <a href="{{ route('service-centers.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-[3px] hover:bg-[#1d2e4a] {{ request()->is('service-centers*') ? 'text-[#ffad20] bg-[#1d2e4a]' : 'text-slate-100' }}">Service Center</a>

            <div class="pt-3 mt-2 border-t border-[#243654] flex flex-wrap gap-2">
                @auth
                    <a href="{{ route('community.guides.create') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-[3px] border border-[#364d75] text-white font-bold">Tulis Panduan</a>
                    <a href="{{ route('dashboard') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-[3px] bg-white text-[#101a2c] font-bold">Akun Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 min-h-[44px] rounded-[3px] border border-[#364d75] text-[#c3cfdf]">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-[3px] border border-[#364d75] text-white">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-[3px] bg-[#ffad20] text-[#101a2c] font-extrabold">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-grow">
        @if(session('success'))
            <div class="max-w-[1360px] mx-auto px-4 sm:px-8 pt-6">
                <div class="bg-emerald-50 border border-emerald-300 text-emerald-950 rounded-[3px] px-4 py-3 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-[1360px] mx-auto px-4 sm:px-8 pt-6">
                <div class="bg-rose-50 border border-rose-300 text-rose-950 rounded-[3px] px-4 py-3 text-sm font-semibold">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-[#101a2c] text-white border-t border-[#1e2d47] py-11 mt-16">
        <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-7">
            <div class="space-y-2">
                <a href="{{ route('home') }}" class="inline-flex items-center hover:opacity-90 transition-opacity">
                    <img src="{{ asset('images/fixlo-logo-white.png') }}" alt="Fixlo" width="106" height="32" class="h-7 sm:h-8 w-auto">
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
