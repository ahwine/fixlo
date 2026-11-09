<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Fixlo') }} - Autentikasi</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-800 bg-[#f8fafc]">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        
        <!-- Sisi Kiri: Branding Gelap (Sesuai Foto 4) -->
        <div class="hidden lg:flex lg:col-span-5 bg-[#0c1527] text-white p-12 xl:p-16 flex-col justify-between relative overflow-hidden">
            <!-- Logo Fixlo Official -->
            <div>
                <a href="/" class="inline-block hover:opacity-90 transition-opacity">
                    <img src="{{ asset('images/fixlo-logo-white.png') }}" alt="Fixlo" class="h-9 xl:h-10 w-auto">
                </a>
            </div>

            <!-- Pesan Utama -->
            <div class="space-y-4 my-auto py-12">
                <h1 class="text-3xl xl:text-4xl font-extrabold tracking-tight leading-snug">
                    Simpan riwayat diagnosa dan panduan favoritmu.
                </h1>
                <p class="text-slate-400 text-sm xl:text-base leading-relaxed">
                    Diagnosa tetap gratis tanpa akun. Daftar kalau kamu ingin menyimpan hasilnya.
                </p>
            </div>

            <!-- Footer Sisi Kiri -->
            <div class="text-xs text-slate-500 font-medium">
                Temukan kerusakan. Perbaiki masalahnya.
            </div>
        </div>

        <!-- Sisi Kanan: Formulir Putih -->
        <div class="lg:col-span-7 flex flex-col justify-center items-center p-6 sm:p-12 lg:p-16">
            <!-- Mobile Header Logo -->
            <div class="lg:hidden mb-8 text-center">
                <a href="/" class="inline-block hover:opacity-90 transition-opacity">
                    <img src="{{ asset('images/fixlo-logo.png') }}" alt="Fixlo" class="h-9 w-auto mx-auto">
                </a>
            </div>

            <div class="w-full max-w-md">
                {{ $slot }}
            </div>
        </div>

    </div>
</body>
</html>
