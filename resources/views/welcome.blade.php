@extends('layouts.public')

@section('title', 'Fixlo - Panduan Servis & Diagnosa Gadget')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-14 space-y-16">

    <!-- Hero & Pencarian Model (Fokus Utama) -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-5">
            <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Pahami kerusakan gadgetmu sebelum membawanya ke tempat servis.
            </h1>
            <p class="text-slate-700 text-base sm:text-lg leading-relaxed max-w-2xl">
                Telusuri masalah umum, ikuti diagnosa interaktif, pelajari panduan perbaikan langkah demi langkah lengkap dengan daftar perkakas, atau temukan service center resmi terdekat.
            </p>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 shadow-sm">
                <form action="{{ route('search') }}" method="GET" class="space-y-3">
                    <label for="hero-model-search" class="block text-sm font-bold text-slate-900">
                        Cari nama perangkat, kode model, atau gejala kerusakan
                    </label>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input
                            id="hero-model-search"
                            type="search"
                            name="q"
                            placeholder="Contoh: iPhone 13, A2633, baterai cepat habis, ThinkPad"
                            class="flex-1 border border-slate-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-500"
                        >
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 min-h-[44px] rounded-lg text-sm transition-colors">
                            Cari Solusi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Panel Aksi Cepat (Asimetris terhadap kolom kiri) -->
        <div class="lg:col-span-5 bg-[#0c1527] text-white rounded-2xl p-6 sm:p-8 space-y-5">
            <h2 class="text-lg font-bold text-white">Mulai dari kondisi gadgetmu</h2>
            <div class="space-y-3">
                <a href="{{ route('troubleshoot.index') }}" class="block p-4 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700 transition-colors">
                    <span class="block text-sm font-bold text-amber-400">Diagnosa Kerusakan Terpandu</span>
                    <span class="block text-xs text-slate-300 mt-1">Jawab beberapa pertanyaan singkat untuk menemukan kemungkinan penyebab kerusakan.</span>
                </a>
                <a href="{{ route('repair-guides.index') }}" class="block p-4 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700 transition-colors">
                    <span class="block text-sm font-bold text-white">Panduan Servis Mandiri</span>
                    <span class="block text-xs text-slate-300 mt-1">Instruksi bertahap ala panduan teknisi dengan daftar obeng, suku cadang, dan peringatan.</span>
                </a>
                <a href="{{ route('service-centers.index') }}" class="block p-4 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700 transition-colors">
                    <span class="block text-sm font-bold text-white">Direktori Service Center Resmi</span>
                    <span class="block text-xs text-slate-300 mt-1">
                        @if($serviceCenterCount > 0)
                            Tersedia {{ $serviceCenterCount }} lokasi pusat servis terverifikasi lengkap dengan peta.
                        @else
                            Cari pusat servis resmi dan authorized berdasarkan merek dan kota.
                        @endif
                    </span>
                </a>
            </div>
        </div>
    </section>

    <!-- Jelajahi Berdasarkan Kategori Gadget -->
    <section class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Jelajahi berdasarkan kategori gadget</h2>
                <p class="text-sm text-slate-600 mt-1">Fokus saat ini mencakup handphone, tablet, dan laptop, serta akan terus bertambah untuk perangkat lain.</p>
            </div>
            <a href="{{ route('devices.index') }}" class="text-sm font-bold text-blue-600 hover:underline">Lihat semua kategori</a>
        </div>

        @if($categories->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($categories as $category)
                    <a href="{{ route('devices.category', $category->slug) }}" class="bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-6 transition-colors flex items-start gap-4 group">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            @if(str_contains(strtolower($category->slug), 'tablet'))
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            @elseif(str_contains(strtolower($category->slug), 'laptop'))
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            @else
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{{ $category->name }}</h3>
                            <p class="text-xs font-semibold text-slate-600 mt-0.5">
                                {{ $category->devices_count > 0 ? $category->devices_count . ' model terdaftar' : 'Segera hadir' }}
                            </p>
                            @if($category->description)
                                <p class="text-xs text-slate-600 mt-2 line-clamp-2">{{ $category->description }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center">
                <p class="text-sm font-semibold text-slate-700">Belum ada kategori perangkat di database.</p>
                <p class="text-xs text-slate-600 mt-1">Jalankan seeder atau tambahkan kategori Handphone, Tablet, dan Laptop melalui panel Admin.</p>
            </div>
        @endif
    </section>

    <!-- Perangkat Populer & Skor Kemudahan Servis -->
    @if($featuredDevices->isNotEmpty())
        <section class="space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Perangkat terdaftar</h2>
                    <p class="text-sm text-slate-600 mt-1">Lihat daftar masalah umum, spesifikasi, dan skor kemudahan perbaikan tiap perangkat.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($featuredDevices as $device)
                    @php
                        $score = $device->overallRepairabilityScore();
                        $imgUrl = \App\Support\MediaStorage::url($device->image);
                    @endphp
                    <a href="{{ route('devices.show', $device->slug) }}" class="bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-5 transition-colors flex flex-col justify-between group">
                        <div>
                            <div class="aspect-video bg-slate-100 rounded-xl mb-4 overflow-hidden flex items-center justify-center border border-slate-200/70">
                                @if($imgUrl)
                                    <img src="{{ $imgUrl }}" alt="{{ $device->name }}" width="320" height="180" loading="lazy" class="w-full h-full object-cover">
                                @else
                                    <span class="text-xs font-bold text-slate-600">{{ $device->category?->name ?? 'Gadget' }}</span>
                                @endif
                            </div>
                            <span class="text-xs font-bold text-blue-700 uppercase">{{ $device->brand?->name ?? 'Merek' }}</span>
                            <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-600 mt-1">{{ $device->name }}</h3>
                            <p class="text-xs text-slate-600 mt-1">Model {{ $device->model_number ?? '-' }} / {{ $device->release_year ?? '-' }}</p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-600 font-medium">Skor Servis</span>
                            <span class="font-bold {{ $score !== null ? 'text-blue-700' : 'text-slate-600' }}">
                                {{ $score !== null ? number_format($score, 1) . ' / 10' : 'Belum dinilai' }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Panduan Servis Terbaru -->
    <section class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Panduan servis terbaru</h2>
                <p class="text-sm text-slate-600 mt-1">Panduan langkah demi langkah lengkap dengan estimasi waktu dan daftar perkakas.</p>
            </div>
            <a href="{{ route('repair-guides.index') }}" class="text-sm font-bold text-blue-600 hover:underline">Lihat semua panduan</a>
        </div>

        @if($recentGuides->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($recentGuides as $guide)
                    <a href="{{ route('repair-guides.show', $guide->slug) }}" class="bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-6 transition-colors flex flex-col justify-between group">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3 text-xs">
                                <span class="font-bold text-blue-700 uppercase">{{ $guide->device?->name ?? 'Perangkat Umum' }}</span>
                                <span class="text-slate-600 font-medium">{{ $guide->steps_count }} langkah</span>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 mb-2">{{ $guide->title }}</h3>
                            <p class="text-sm text-slate-600 line-clamp-2 mb-5">{{ $guide->summary }}</p>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-slate-100 text-xs">
                            @if($guide->difficulty === 'easy')
                                <span class="bg-emerald-100 text-emerald-800 font-bold px-2.5 py-1 rounded">Mudah</span>
                            @elseif($guide->difficulty === 'moderate')
                                <span class="bg-amber-100 text-amber-800 font-bold px-2.5 py-1 rounded">Sedang</span>
                            @else
                                <span class="bg-rose-100 text-rose-800 font-bold px-2.5 py-1 rounded">Sulit</span>
                            @endif
                            <span class="text-slate-700 font-semibold">{{ $guide->estimated_minutes ? $guide->estimated_minutes . ' menit' : '30 menit' }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center">
                <p class="text-sm font-semibold text-slate-700">Belum ada panduan servis yang diterbitkan.</p>
                <p class="text-xs text-slate-600 mt-1">Tambahkan panduan melalui panel Admin atau jalankan seeder.</p>
            </div>
        @endif
    </section>

</div>
@endsection
