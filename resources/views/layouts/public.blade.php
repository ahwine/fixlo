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

    <header class="sticky top-0 z-40 bg-white border-b border-[#e4e8ee]" @keydown.escape.window="megaOpen = false; navOpen = false">
        <div class="max-w-[1230px] mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between gap-4 sm:gap-7 py-3.5">

                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center py-1 hover:opacity-90 transition-opacity">
                        <img src="{{ asset('images/fixlo-logo.png') }}" alt="Fixlo" width="124" height="38" fetchpriority="high" class="h-8 sm:h-9 w-auto">
                    </a>
                </div>

                <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-6 flex-1 text-sm font-semibold text-[#101a2c]">
                    <div
                        class="relative"
                        @mouseenter="megaOpen = true"
                        @mouseleave="megaOpen = false"
                    >
                        <div class="inline-flex items-center gap-0.5">
                            <a
                                href="{{ route('guides.index') }}"
                                class="py-2.5 transition-colors {{ request()->is('guides*') || request()->is('devices*') || request()->is('repair-guides*') || request()->is('brands*') ? 'text-[#9a5a00]' : 'hover:text-[#9a5a00]' }}"
                            >
                                Panduan
                            </a>
                            <button
                                type="button"
                                @click="megaOpen = !megaOpen"
                                :aria-expanded="megaOpen.toString()"
                                aria-controls="desktop-guide-mega"
                                aria-label="Buka daftar kategori panduan"
                                class="p-1.5 min-h-[44px] inline-flex items-center text-[#556070] hover:text-[#9a5a00]"
                            >
                                <svg class="w-4 h-4 transition-transform" :class="megaOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <a href="{{ route('troubleshoot.index') }}" class="py-2.5 transition-colors {{ request()->is('troubleshoot*') ? 'text-[#9a5a00]' : 'hover:text-[#9a5a00]' }}">
                        Cek Gejala
                    </a>
                    <a href="{{ route('essentials.index') }}" class="py-2.5 transition-colors {{ request()->is('essentials*') ? 'text-[#9a5a00]' : 'hover:text-[#9a5a00]' }}">
                        Peralatan
                    </a>
                    <a href="{{ route('community.index') }}" class="py-2.5 transition-colors {{ request()->is('community*') ? 'text-[#9a5a00]' : 'hover:text-[#9a5a00]' }}">
                        Komunitas
                    </a>
                    <a href="{{ route('service-centers.index') }}" class="py-2.5 transition-colors {{ request()->is('service-centers*') ? 'text-[#9a5a00]' : 'hover:text-[#9a5a00]' }}">
                        Service Center
                    </a>
                </nav>

                <div class="hidden lg:flex items-center gap-3.5 text-sm font-semibold">
                    <a
                        href="{{ route('search') }}"
                        aria-label="Cari di Fixlo"
                        title="Cari"
                        class="inline-flex items-center justify-center w-11 h-11 rounded-lg hover:bg-[#f5f7fa] text-[#101a2c] transition-colors"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </a>

                    @auth
                        <a href="{{ route('community.guides.create') }}" class="px-3.5 py-2.5 min-h-[44px] inline-flex items-center rounded-lg border border-[#cdd5df] bg-white hover:bg-[#f5f7fa] text-[#101a2c] text-xs font-bold transition-colors">
                            Tulis Panduan
                        </a>
                        <a href="{{ route('dashboard') }}" class="py-2.5 hover:text-[#9a5a00] transition-colors">
                            Akun Saya
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="py-2.5 text-xs font-semibold text-[#556070] hover:text-[#101a2c] transition-colors">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-2 py-2.5 min-h-[44px] inline-flex items-center hover:text-[#9a5a00] transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-[#ffad20] hover:bg-[#f3a112] text-[#142033] font-bold text-xs sm:text-sm transition-colors">
                            Daftar
                        </a>
                    @endauth
                </div>

                <div class="flex items-center gap-2 lg:hidden">
                    <a
                        href="{{ route('search') }}"
                        aria-label="Cari di Fixlo"
                        class="inline-flex items-center justify-center w-11 h-11 rounded-lg border border-[#e4e8ee] text-[#101a2c] hover:bg-[#f5f7fa]"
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
                        class="inline-flex items-center gap-2 px-3.5 py-2 min-h-[44px] rounded-lg border border-[#cdd5df] text-[#101a2c] hover:bg-[#f5f7fa] text-sm font-semibold"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span>Menu</span>
                    </button>
                </div>

            </div>
        </div>

        <!-- Mega-Menu Panduan Desktop -->
        @if(isset($navCategories) && $navCategories->isNotEmpty())
            <div
                id="desktop-guide-mega"
                x-show="megaOpen"
                @mouseenter="megaOpen = true"
                @mouseleave="megaOpen = false"
                style="display: none;"
                class="hidden lg:block absolute top-full left-0 right-0 bg-white border-t border-b border-[#e4e8ee] shadow-lg py-6 px-6"
            >
                <div class="max-w-[1180px] mx-auto grid grid-cols-6 gap-5">
                    @foreach($navCategories as $navCat)
                        <div class="space-y-1.5">
                            <a href="{{ route('guides.category', $navCat->slug) }}" class="block font-bold text-sm text-[#101a2c] hover:text-[#9a5a00]">
                                {{ $navCat->name }}
                            </a>
                            @foreach($navCat->navBrands as $navBrand)
                                <a href="{{ route('guides.brand', [$navCat->slug, $navBrand->slug]) }}" class="block text-xs sm:text-[13px] text-[#556070] hover:text-[#245cd7] py-0.5">
                                    {{ $navBrand->name }}
                                </a>
                            @endforeach
                            <a href="{{ route('guides.category', $navCat->slug) }}" class="inline-block text-xs font-bold text-[#245cd7] hover:underline pt-1">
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
            class="lg:hidden bg-white border-t border-[#e4e8ee] px-4 py-4 space-y-1.5 text-sm font-semibold"
        >
            <a href="{{ route('guides.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-[#f5f7fa] {{ request()->is('guides*') ? 'text-[#9a5a00] bg-[#fff8eb]' : 'text-[#101a2c]' }}">Panduan</a>
            <a href="{{ route('troubleshoot.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-[#f5f7fa] {{ request()->is('troubleshoot*') ? 'text-[#9a5a00] bg-[#fff8eb]' : 'text-[#101a2c]' }}">Cek Gejala</a>
            <a href="{{ route('essentials.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-[#f5f7fa] {{ request()->is('essentials*') ? 'text-[#9a5a00] bg-[#fff8eb]' : 'text-[#101a2c]' }}">Peralatan</a>
            <a href="{{ route('community.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-[#f5f7fa] {{ request()->is('community*') ? 'text-[#9a5a00] bg-[#fff8eb]' : 'text-[#101a2c]' }}">Komunitas</a>
            <a href="{{ route('service-centers.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-[#f5f7fa] {{ request()->is('service-centers*') ? 'text-[#9a5a00] bg-[#fff8eb]' : 'text-[#101a2c]' }}">Service Center</a>

            <div class="pt-3 mt-2 border-t border-[#e4e8ee] flex flex-wrap gap-2">
                @auth
                    <a href="{{ route('community.guides.create') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-lg border border-[#cdd5df] text-[#101a2c] font-bold">Tulis Panduan</a>
                    <a href="{{ route('dashboard') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-lg bg-[#101a2c] text-white font-bold">Akun Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-[#cdd5df] text-[#556070]">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-lg border border-[#cdd5df] text-[#101a2c]">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-lg bg-[#ffad20] text-[#142033] font-bold">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-grow">
        @if(session('success'))
            <div class="max-w-[1230px] mx-auto px-4 sm:px-6 pt-6">
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-950 rounded-xl px-4 py-3 text-sm font-medium">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-[1230px] mx-auto px-4 sm:px-6 pt-6">
                <div class="bg-rose-50 border border-rose-200 text-rose-950 rounded-xl px-4 py-3 text-sm font-medium">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-[#101a2c] text-white py-11 mt-14">
        <div class="max-w-[1230px] mx-auto px-4 sm:px-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-7">
            <div class="space-y-2">
                <a href="{{ route('home') }}" class="inline-flex items-center hover:opacity-90 transition-opacity">
                    <img src="{{ asset('images/fixlo-logo-white.png') }}" alt="Fixlo" width="106" height="32" class="h-7 sm:h-8 w-auto">
                </a>
                <p class="text-[13px] text-[#bac7da]">
                    Perbaiki dengan percaya diri. Rawat perangkat lebih lama.
                </p>
            </div>
            <div class="flex flex-wrap gap-x-5 gap-y-2 text-[13px] text-slate-200 font-medium items-center">
                <a href="{{ route('guides.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Panduan</a>
                <a href="{{ route('troubleshoot.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Cek Gejala</a>
                <a href="{{ route('essentials.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Peralatan</a>
                <a href="{{ route('community.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Komunitas</a>
                <a href="{{ route('service-centers.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Service Center</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
