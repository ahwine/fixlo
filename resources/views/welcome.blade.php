@extends('layouts.public')

@section('title', 'Fixlo - Panduan Servis Gadget oleh Komunitas')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-14 space-y-16">

    <!-- 1. Hero & Penghubung Aspek Utama Fixlo -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-5">
            <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Pelajari cara memperbaiki gadgetmu, atau temukan teknisi resminya.
            </h1>
            <p class="text-slate-700 text-base sm:text-lg leading-relaxed max-w-2xl">
                Fixlo menghimpun panduan perbaikan langkah demi langkah dari tim dan komunitas untuk handphone, tablet, laptop, PC, Mac, hingga konsol game.
            </p>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm">
                <form action="{{ route('search') }}" method="GET" class="space-y-3">
                    <label for="hero-model-search" class="block text-sm font-bold text-slate-900">
                        Cari model gadget, gejala kerusakan, atau perkakas
                    </label>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input
                            id="hero-model-search"
                            type="search"
                            name="q"
                            placeholder="Contoh: iPhone 13, PS5, VivoBook 14, pasta termal"
                            class="flex-1 border border-slate-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-500"
                        >
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 min-h-[44px] rounded-lg text-sm transition-colors">
                            Cari Panduan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Akses Cepat Aspek Fixlo (Guide, Cek Gejala, Service Center, Forum Segera Hadir) -->
        <div class="lg:col-span-5 bg-[#0c1527] text-white rounded-2xl p-6 sm:p-7 space-y-3.5">
            <h2 class="text-base font-bold text-white">Jelajahi Ekosistem Fixlo</h2>
            <a href="{{ route('guides.index') }}" class="block p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700 transition-colors">
                <span class="block text-sm font-bold text-amber-400">Repair Guides (Panduan Servis)</span>
                <span class="block text-xs text-slate-300 mt-0.5">Telusuri berdasarkan Kategori, Brand, lalu Model perangkat.</span>
            </a>
            <a href="{{ route('troubleshoot.index') }}" class="block p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700 transition-colors">
                <span class="block text-sm font-bold text-white">Cek Gejala Cepat (Diagnosa)</span>
                <span class="block text-xs text-slate-300 mt-0.5">Jawab 2-3 pertanyaan singkat untuk diarahkan ke panduan atau teknisi.</span>
            </a>
            <a href="{{ route('service-centers.index') }}" class="block p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700 transition-colors">
                <span class="block text-sm font-bold text-white">Service Center Resmi & Authorized</span>
                <span class="block text-xs text-slate-300 mt-0.5">
                    {{ $serviceCenterCount > 0 ? $serviceCenterCount . ' lokasi terverifikasi di Indonesia lengkap dengan peta.' : 'Cari lokasi pusat servis resmi terdekat.' }}
                </span>
            </a>
            <div class="p-3.5 rounded-xl bg-slate-900/70 border border-slate-800">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-sm font-bold text-slate-200">Forum Konsultasi Komunitas</span>
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-slate-800 text-amber-300 border border-slate-700">Segera Hadir</span>
                </div>
                <span class="block text-xs text-slate-300 mt-0.5">Ruang diskusi tanya-jawab kerusakan gadget bersama teknisi dan sesama pengguna.</span>
            </div>
        </div>
    </section>

    <!-- 2. Bagian Repair Guides Komunitas dengan Kotak Kategori Gadget -->
    <section class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div class="space-y-1 max-w-2xl">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Panduan servis gadget yang disusun bersama komunitas
                </h2>
                <p class="text-sm sm:text-base text-slate-700">
                    Pilih kategori perangkat di bawah untuk mulai menelusuri dari Brand hingga Model gadgetmu.
                </p>
            </div>
            <a href="{{ route('guides.index') }}" class="text-sm font-bold text-blue-700 hover:underline flex-shrink-0">
                Buka direktori Guide
            </a>
        </div>

        @if($categories->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($categories as $category)
                    @php $guideCount = (int) ($publishedGuideCounts[$category->id] ?? 0); @endphp
                    <a href="{{ route('guides.category', $category->slug) }}" class="bg-white border border-slate-200 hover:border-blue-600 rounded-2xl p-5 text-center transition-colors flex flex-col items-center justify-center gap-3 group min-h-[152px]">
                        <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-800 group-hover:bg-blue-600 group-hover:text-white flex items-center justify-center transition-colors">
                            <x-gadget-icon :slug="$category->slug" class="w-7 h-7" />
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-slate-900 group-hover:text-blue-700">{{ $category->name }}</h3>
                            <p class="text-xs text-slate-600 mt-0.5">
                                {{ $category->devices_count }} model / {{ $guideCount }} guide
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center text-sm text-slate-600">
                Belum ada kategori gadget di database.
            </div>
        @endif
    </section>

    <!-- 3. Bagian Self-Service Essentials -->
    <section class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-10 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div class="space-y-1 max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Self-Service Essentials</span>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                    Peralatan dasar sebelum mulai membongkar gadget
                </h2>
                <p class="text-sm text-slate-700">
                    Kenali perkakas esensial seperti obeng presisi, opening tools, spudger, hingga pembersih pasta termal beserta panduan yang memakainya.
                </p>
            </div>
            <a href="{{ route('essentials.index') }}" class="text-sm font-bold text-blue-700 hover:underline flex-shrink-0">
                Lihat semua perkakas
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($essentials as $tool)
                <a href="{{ route('essentials.show', $tool->slug) }}" class="bg-slate-50 hover:bg-blue-50/40 border border-slate-200 hover:border-blue-400 rounded-2xl p-5 flex flex-col justify-between transition-colors group">
                    <div class="space-y-2">
                        <div class="w-10 h-10 rounded-lg bg-white border border-slate-200 text-blue-700 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14.7 6.3a4 4 0 01-5.4 5.4L4 17l3 3 5.3-5.3a4 4 0 005.4-5.4l-2.2 2.2-1.8-1.8 2.2-2.2z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-700">{{ $tool->name }}</h3>
                        <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                            {{ $tool->description ?? 'Peralatan penting untuk membongkar dan merawat gadget secara aman.' }}
                        </p>
                    </div>
                    <p class="text-xs font-bold text-blue-700 mt-4 pt-3 border-t border-slate-200/80">
                        Dipakai di {{ $tool->guides_count }} panduan
                    </p>
                </a>
            @endforeach
        </div>
    </section>

    <!-- 4. Strip Ringkas di Bawah Essentials (Compact Field) -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-[#0c1527] text-white rounded-2xl px-6 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-white">Pernah memperbaiki gadget sendiri?</h2>
                <p class="text-xs text-slate-300 mt-1">Tulis panduan langkah demi langkahmu. Setelah ditinjau Admin, panduanmu akan membantu pengguna lain.</p>
            </div>
            <a href="{{ route('community.guides.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs transition-colors flex-shrink-0">
                Tulis Panduan
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl px-6 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Ragu bongkar sendiri atau masih garansi?</h2>
                <p class="text-xs text-slate-600 mt-1">Cek lokasi service center resmi dan authorized di kotamu lengkap dengan jam buka dan arah peta.</p>
            </div>
            <a href="{{ route('service-centers.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition-colors flex-shrink-0">
                Cari Service Center
            </a>
        </div>
    </section>

    <!-- 5. Panduan Terbaru -->
    @if($recentGuides->isNotEmpty())
        <section class="space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Panduan servis terbaru</h2>
                    <p class="text-sm text-slate-600 mt-1">Panduan terverifikasi dari tim Fixlo dan kontributor komunitas.</p>
                </div>
                <a href="{{ route('repair-guides.index') }}" class="text-sm font-bold text-blue-700 hover:underline">Lihat semua panduan</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($recentGuides as $guide)
                    <a href="{{ route('repair-guides.show', $guide->slug) }}" class="bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-6 transition-colors flex flex-col justify-between group">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-3 text-xs">
                                <span class="font-bold text-blue-700 uppercase">{{ $guide->device?->name ?? 'Gadget' }}</span>
                                @if($guide->is_community)
                                    <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-800 font-bold border border-indigo-200">Kontribusi Komunitas</span>
                                @endif
                            </div>
                            <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-blue-600 mb-2">{{ $guide->title }}</h3>
                            <p class="text-sm text-slate-600 line-clamp-2 mb-4">{{ $guide->summary }}</p>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-slate-100 text-xs">
                            <span class="text-slate-600 font-semibold">{{ $guide->steps_count }} langkah</span>
                            <span class="text-slate-800 font-bold">{{ $guide->estimated_minutes ? $guide->estimated_minutes . ' menit' : '30 menit' }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
