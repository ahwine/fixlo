<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Admin - Fixlo')</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=2">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 text-slate-900 antialiased font-sans flex min-h-screen" x-data="{ mobileMenuOpen: false }">

        <aside class="w-64 bg-[#0c1527] text-white hidden md:flex flex-col flex-shrink-0">
            <div class="h-16 flex items-center px-6 border-b border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <x-fixlo-logo variant="white" class="h-7 w-auto" />
                    <span class="text-[11px] bg-slate-800 text-slate-200 font-bold px-2 py-0.5 rounded border border-slate-700">Admin</span>
                </a>
            </div>
            <nav aria-label="Navigasi Admin" class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:text-white hover:bg-slate-800' }} transition-colors">
                    Ringkasan
                </a>

                <p class="px-3.5 pt-4 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Katalog Perangkat</p>
                <a href="{{ route('admin.categories.index') }}" class="block px-3.5 py-2 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }} transition-colors">Kategori</a>
                <a href="{{ route('admin.brands.index') }}" class="block px-3.5 py-2 rounded-lg {{ request()->routeIs('admin.brands.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }} transition-colors">Merek</a>
                <a href="{{ route('admin.devices.index') }}" class="block px-3.5 py-2 rounded-lg {{ request()->routeIs('admin.devices.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }} transition-colors">Perangkat</a>
                <a href="{{ route('admin.problems.index') }}" class="block px-3.5 py-2 rounded-lg {{ request()->routeIs('admin.problems.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }} transition-colors">Masalah Umum</a>

                <p class="px-3.5 pt-4 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Konten Servis</p>
                <a href="{{ route('admin.guides.index') }}" class="block px-3.5 py-2 rounded-lg {{ request()->routeIs('admin.guides.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }} transition-colors">Panduan Servis</a>
                <a href="{{ route('admin.troubleshoot.index') }}" class="block px-3.5 py-2 rounded-lg {{ request()->routeIs('admin.troubleshoot.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }} transition-colors">Alur Diagnosa</a>
                <a href="{{ route('admin.tools.index') }}" class="block px-3.5 py-2 rounded-lg {{ request()->routeIs('admin.tools.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }} transition-colors">Perkakas</a>
                <a href="{{ route('admin.parts.index') }}" class="block px-3.5 py-2 rounded-lg {{ request()->routeIs('admin.parts.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }} transition-colors">Suku Cadang</a>

                <p class="px-3.5 pt-4 pb-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider">Direktori & Akun</p>
                <a href="{{ route('admin.service-centers.index') }}" class="block px-3.5 py-2 rounded-lg {{ request()->routeIs('admin.service-centers.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }} transition-colors">Service Center</a>
                <a href="{{ route('admin.users.index') }}" class="block px-3.5 py-2 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-slate-800 text-white font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800' }} transition-colors">Pengguna</a>
            </nav>
            <div class="p-4 border-t border-slate-800">
                <a href="{{ url('/') }}" class="flex items-center text-sm text-slate-300 hover:text-white transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Lihat Situs Publik
                </a>
            </div>
        </aside>

        <div x-show="mobileMenuOpen" @keydown.escape.window="mobileMenuOpen = false" style="display: none;" class="fixed inset-0 z-50 md:hidden flex">
            <div @click="mobileMenuOpen = false" class="fixed inset-0 bg-slate-950/60"></div>
            <div class="relative w-72 max-w-full bg-[#0c1527] text-white flex flex-col h-full p-5 overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                    <span class="font-bold text-base">Menu Admin Fixlo</span>
                    <button type="button" @click="mobileMenuOpen = false" aria-label="Tutup menu admin" class="p-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <nav class="mt-4 space-y-1.5 text-sm">
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-lg hover:bg-slate-800">Ringkasan</a>
                    <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2.5 rounded-lg hover:bg-slate-800">Kategori</a>
                    <a href="{{ route('admin.brands.index') }}" class="block px-3 py-2.5 rounded-lg hover:bg-slate-800">Merek</a>
                    <a href="{{ route('admin.devices.index') }}" class="block px-3 py-2.5 rounded-lg hover:bg-slate-800">Perangkat</a>
                    <a href="{{ route('admin.problems.index') }}" class="block px-3 py-2.5 rounded-lg hover:bg-slate-800">Masalah Umum</a>
                    <a href="{{ route('admin.guides.index') }}" class="block px-3 py-2.5 rounded-lg hover:bg-slate-800">Panduan Servis</a>
                    <a href="{{ route('admin.troubleshoot.index') }}" class="block px-3 py-2.5 rounded-lg hover:bg-slate-800">Alur Diagnosa</a>
                    <a href="{{ route('admin.tools.index') }}" class="block px-3 py-2.5 rounded-lg hover:bg-slate-800">Perkakas</a>
                    <a href="{{ route('admin.parts.index') }}" class="block px-3 py-2.5 rounded-lg hover:bg-slate-800">Suku Cadang</a>
                    <a href="{{ route('admin.service-centers.index') }}" class="block px-3 py-2.5 rounded-lg hover:bg-slate-800">Service Center</a>
                    <a href="{{ route('admin.users.index') }}" class="block px-3 py-2.5 rounded-lg hover:bg-slate-800">Pengguna</a>
                    <a href="{{ url('/') }}" class="block px-3 py-2.5 rounded-lg text-amber-400 hover:bg-slate-800 mt-4">Lihat Situs Publik</a>
                </nav>
            </div>
        </div>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6">
                <div class="flex items-center gap-3 md:hidden">
                    <button type="button" @click="mobileMenuOpen = true" aria-label="Buka menu admin" class="p-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <span class="text-base font-bold text-slate-900">Fixlo Admin</span>
                </div>
                <div class="hidden md:block text-sm text-slate-500">
                    Panel Pengelolaan Data Servis Gadget
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-semibold text-slate-700">{{ Auth::user()->name ?? 'Admin' }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-slate-600 hover:text-slate-900 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 transition-colors">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 p-4 sm:p-6">
                @if(session('success'))
                    <div class="mb-5 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-5 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-5 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm">
                        <p class="font-bold mb-1">Periksa kembali isian formulir:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </body>
</html>
