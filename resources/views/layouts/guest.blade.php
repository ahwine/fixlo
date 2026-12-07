<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Fixlo') }} - Akun</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-900 bg-[#f8fafc]">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

        <aside class="hidden lg:flex lg:col-span-5 bg-[#0c1527] text-white p-12 xl:p-16 flex-col justify-between">
            <div>
                <a href="{{ route('home') }}" class="inline-block hover:opacity-90 transition-opacity">
                    <img src="{{ asset('images/fixlo-logo-white.png') }}" alt="Fixlo" width="130" height="40" class="h-9 xl:h-10 w-auto">
                </a>
            </div>

            <div class="space-y-4 my-auto py-12">
                <p class="text-3xl xl:text-4xl font-extrabold tracking-tight leading-snug text-white">
                    Simpan panduan favorit dan bagikan pengalaman servismu.
                </p>
                <p class="text-slate-300 text-sm xl:text-base leading-relaxed">
                    Membaca panduan dan cek gejala tetap gratis tanpa akun. Masuk jika ingin menyimpan panduan atau menulis panduan baru untuk komunitas.
                </p>
            </div>

            <div class="text-xs text-slate-300 font-medium">
                Panduan servis gadget oleh komunitas.
            </div>
        </aside>

        <main class="lg:col-span-7 flex flex-col justify-center items-center p-6 sm:p-12 lg:p-16">
            <div class="lg:hidden mb-8 text-center">
                <a href="{{ route('home') }}" class="inline-block hover:opacity-90 transition-opacity">
                    <img src="{{ asset('images/fixlo-logo.png') }}" alt="Fixlo" width="120" height="36" class="h-9 w-auto mx-auto">
                </a>
            </div>

            <div class="w-full max-w-md">
                {{ $slot }}
            </div>
        </main>

    </div>
</body>
</html>
