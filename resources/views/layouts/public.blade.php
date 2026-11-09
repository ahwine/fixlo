<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fixlo - Temukan Kerusakannya. Perbaiki Masalahnya.')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased font-sans flex flex-col min-h-screen">
    <!-- Navbar Gelap sesuai Desain -->
    <header class="w-full bg-[#0c1527] text-white sticky top-0 z-50 border-b border-slate-800/80 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20 gap-4">
                
                <!-- Logo Official Fixlo (Logo + Nama) -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="flex items-center hover:opacity-90 transition-opacity">
                        <img src="{{ asset('images/fixlo-logo-white.png') }}" alt="Fixlo" class="h-8 md:h-9 w-auto">
                    </a>
                </div>

                <!-- Input Pencarian Navbar -->
                <div class="hidden sm:block flex-1 max-w-md">
                    <form action="/search" method="GET" class="relative">
                        <input 
                            type="text" 
                            name="q" 
                            value="{{ request('q') }}"
                            placeholder="Cari perangkat, masalah, atau panduan" 
                            class="w-full bg-white text-slate-900 text-sm rounded-md px-4 py-2 border-0 focus:ring-2 focus:ring-blue-500 placeholder-slate-400 shadow-sm"
                        >
                    </form>
                </div>

                <!-- Navigasi Menu -->
                <nav class="flex items-center space-x-3 sm:space-x-6 text-sm font-medium">
                    <a href="/devices" class="hover:text-amber-400 transition-colors {{ request()->is('devices*') ? 'text-amber-400' : 'text-slate-200' }}">Perangkat</a>
                    <a href="/troubleshoot" class="hover:text-amber-400 transition-colors {{ request()->is('troubleshoot*') ? 'text-amber-400' : 'text-slate-200' }}">Diagnosa</a>
                    <a href="/repair-guides" class="hover:text-amber-400 transition-colors {{ request()->is('repair-guides*') ? 'text-amber-400' : 'text-slate-200' }}">Panduan</a>
                    <a href="/service-centers" class="hover:text-amber-400 transition-colors {{ request()->is('service-centers*') ? 'text-amber-400' : 'text-slate-200' }}">Service Center</a>

                    @auth
                        <a href="{{ url('/dashboard') }}" class="hover:text-amber-400 text-slate-200 transition-colors">Akun Saya</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-xs text-slate-400 hover:text-white transition-colors">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-amber-400 text-slate-200 transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-semibold px-4 py-1.5 rounded-lg text-sm transition-all shadow-sm">Daftar</a>
                    @endauth
                </nav>

            </div>

            <!-- Mobile Search Bar -->
            <div class="sm:hidden pb-3">
                <form action="/search" method="GET">
                    <input 
                        type="text" 
                        name="q" 
                        value="{{ request('q') }}"
                        placeholder="Cari perangkat, masalah, atau panduan" 
                        class="w-full bg-white text-slate-900 text-sm rounded-md px-3.5 py-1.5 border-0 focus:ring-2 focus:ring-blue-500 placeholder-slate-400 shadow-sm"
                    >
                </form>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Gelap sesuai Desain -->
    <footer class="bg-[#0c1527] text-white py-8 border-t border-slate-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center space-x-2">
                <a href="/" class="flex items-center hover:opacity-90 transition-opacity">
                    <img src="{{ asset('images/fixlo-logo-white.png') }}" alt="Fixlo" class="h-7 w-auto">
                </a>
            </div>
            <p class="text-sm text-slate-400 font-medium">
                Temukan kerusakan. Perbaiki masalahnya.
            </p>
        </div>
    </footer>
</body>
</html>
