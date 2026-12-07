<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fixlo - Panduan Servis & Cek Gejala Gadget')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-[#f8fafc] text-slate-900 antialiased font-sans flex flex-col min-h-screen" x-data="{ navOpen: false }">
    <header class="w-full bg-[#0c1527] text-white sticky top-0 z-40 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20 gap-4">
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center hover:opacity-90 transition-opacity py-1">
                        <img src="{{ asset('images/fixlo-logo-white.png') }}" alt="Fixlo" width="120" height="36" class="h-8 md:h-9 w-auto" fetchpriority="high">
                    </a>
                </div>

                <div class="hidden md:block flex-1 max-w-md">
                    <form action="{{ route('search') }}" method="GET" role="search">
                        <label for="navbar-search-desktop" class="sr-only">Cari perangkat, model, atau panduan</label>
                        <input
                            id="navbar-search-desktop"
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari gadget, nomor model, atau panduan servis"
                            class="w-full bg-white text-slate-900 text-sm rounded-lg px-4 py-2 border-0 focus:ring-2 focus:ring-blue-500 placeholder-slate-500"
                        >
                    </form>
                </div>

                <nav aria-label="Navigasi utama" class="hidden lg:flex items-center space-x-5 text-sm font-semibold">
                    <a href="{{ route('guides.index') }}" class="py-2 hover:text-amber-400 transition-colors {{ request()->is('guides*') || request()->is('devices*') || request()->is('repair-guides*') ? 'text-amber-400' : 'text-slate-200' }}">Guide</a>
                    <a href="{{ route('essentials.index') }}" class="py-2 hover:text-amber-400 transition-colors {{ request()->is('essentials*') ? 'text-amber-400' : 'text-slate-200' }}">Essentials</a>
                    <a href="{{ route('troubleshoot.index') }}" class="py-2 hover:text-amber-400 transition-colors {{ request()->is('troubleshoot*') ? 'text-amber-400' : 'text-slate-200' }}">Cek Gejala</a>
                    <a href="{{ route('service-centers.index') }}" class="py-2 hover:text-amber-400 transition-colors {{ request()->is('service-centers*') ? 'text-amber-400' : 'text-slate-200' }}">Service Center</a>

                    @auth
                        <a href="{{ route('community.guides.create') }}" class="px-3.5 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition-colors">Tulis Panduan</a>
                        <a href="{{ route('dashboard') }}" class="py-2 hover:text-amber-400 text-slate-200 transition-colors">Akun Saya</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="py-2 text-xs text-slate-300 hover:text-white transition-colors">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="py-2 hover:text-amber-400 text-slate-200 transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-4 py-2 rounded-lg text-sm transition-colors">Daftar</a>
                    @endauth
                </nav>

                <button
                    type="button"
                    @click="navOpen = !navOpen"
                    :aria-expanded="navOpen.toString()"
                    aria-controls="mobile-nav-drawer"
                    class="lg:hidden inline-flex items-center gap-2 px-3 py-2 min-h-[44px] rounded-lg border border-slate-700 text-slate-200 hover:bg-slate-800 text-sm font-semibold"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span>Menu</span>
                </button>
            </div>

            <div class="md:hidden pb-3">
                <form action="{{ route('search') }}" method="GET" role="search">
                    <label for="navbar-search-mobile" class="sr-only">Cari perangkat, model, atau panduan</label>
                    <input
                        id="navbar-search-mobile"
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari gadget, model, atau panduan"
                        class="w-full bg-white text-slate-900 text-sm rounded-lg px-3.5 py-2 border-0 focus:ring-2 focus:ring-blue-500 placeholder-slate-500"
                    >
                </form>
            </div>
        </div>

        <div
            id="mobile-nav-drawer"
            x-show="navOpen"
            @keydown.escape.window="navOpen = false"
            style="display: none;"
            class="lg:hidden bg-[#0f1b33] border-t border-slate-800 px-4 py-4 space-y-1.5 text-sm font-semibold"
        >
            <a href="{{ route('guides.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-slate-800 {{ request()->is('guides*') ? 'text-amber-400 bg-slate-800/60' : 'text-slate-200' }}">Guide (Kategori & Model)</a>
            <a href="{{ route('essentials.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-slate-800 {{ request()->is('essentials*') ? 'text-amber-400 bg-slate-800/60' : 'text-slate-200' }}">Self-Service Essentials</a>
            <a href="{{ route('troubleshoot.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-slate-800 {{ request()->is('troubleshoot*') ? 'text-amber-400 bg-slate-800/60' : 'text-slate-200' }}">Cek Gejala Cepat</a>
            <a href="{{ route('service-centers.index') }}" class="block px-3 py-2.5 min-h-[44px] rounded-lg hover:bg-slate-800 {{ request()->is('service-centers*') ? 'text-amber-400 bg-slate-800/60' : 'text-slate-200' }}">Service Center Resmi</a>
            <div class="pt-3 border-t border-slate-800 flex flex-wrap gap-2">
                @auth
                    <a href="{{ route('community.guides.create') }}" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-blue-600 text-white font-bold">Tulis Panduan</a>
                    <a href="{{ route('dashboard') }}" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-slate-800 text-white">Akun Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-slate-700 text-slate-300">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2.5 min-h-[44px] rounded-lg border border-slate-700 text-slate-200">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2.5 min-h-[44px] rounded-lg bg-amber-500 text-slate-950 font-bold">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-grow">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-xl px-4 py-3 text-sm font-medium">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="bg-rose-50 border border-rose-200 text-rose-900 rounded-xl px-4 py-3 text-sm font-medium">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-[#0c1527] text-white py-10 border-t border-slate-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="space-y-2">
                <a href="{{ route('home') }}" class="inline-flex items-center hover:opacity-90 transition-opacity">
                    <img src="{{ asset('images/fixlo-logo-white.png') }}" alt="Fixlo" width="100" height="28" class="h-7 w-auto">
                </a>
                <p class="text-sm text-slate-300">
                    Pusat panduan servis mandiri, cek gejala, dan direktori service center resmi untuk perangkat gadget.
                </p>
            </div>
            <div class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-300 font-medium">
                <a href="{{ route('guides.index') }}" class="hover:text-amber-400 transition-colors">Guide</a>
                <a href="{{ route('essentials.index') }}" class="hover:text-amber-400 transition-colors">Essentials</a>
                <a href="{{ route('troubleshoot.index') }}" class="hover:text-amber-400 transition-colors">Cek Gejala</a>
                <a href="{{ route('service-centers.index') }}" class="hover:text-amber-400 transition-colors">Service Center</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
