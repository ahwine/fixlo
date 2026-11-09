@extends('layouts.public')

@section('title', 'Fixlo - Temukan Kerusakannya. Perbaiki Masalahnya.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16 space-y-16">

    <!-- Hero Section -->
    <section class="text-center space-y-4 max-w-3xl mx-auto">
        <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
            Temukan kerusakannya.<br>Perbaiki masalahnya.
        </h1>
        <p class="text-slate-600 text-sm sm:text-base max-w-2xl mx-auto">
            Diagnosa gratis, panduan servis mandiri, dan service center resmi dalam satu tempat. Tanpa daftar.
        </p>

        <!-- 3 Langkah Sederhana -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-6 text-left">
            <div class="bg-white border-t-4 border-blue-600 rounded-xl p-4 shadow-sm border-x border-b border-slate-200">
                <span class="text-blue-600 font-bold text-sm block">01</span>
                <span class="text-slate-900 font-bold text-sm block mt-1">Pilih perangkat</span>
            </div>
            <div class="bg-white border-t-4 border-blue-600 rounded-xl p-4 shadow-sm border-x border-b border-slate-200">
                <span class="text-blue-600 font-bold text-sm block">02</span>
                <span class="text-slate-900 font-bold text-sm block mt-1">Kenali masalahnya</span>
            </div>
            <div class="bg-white border-t-4 border-blue-600 rounded-xl p-4 shadow-sm border-x border-b border-slate-200">
                <span class="text-blue-600 font-bold text-sm block">03</span>
                <span class="text-slate-900 font-bold text-sm block mt-1">Temukan solusi</span>
            </div>
        </div>

        <!-- Box Pencarian Nomor Model -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm mt-8 text-left">
            <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-6">
                <!-- Sisi Kiri: Input Model -->
                <div class="flex-1">
                    <label class="block text-sm font-bold text-slate-900 mb-2">Punya nomor model?</label>
                    <form action="/search" method="GET" class="flex gap-2">
                        <input 
                            type="text" 
                            name="q" 
                            placeholder="Contoh: RMX1825" 
                            class="flex-1 border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-slate-400"
                        >
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm transition-colors">
                            Mulai
                        </button>
                    </form>
                </div>

                <!-- Pemisah ATAU -->
                <div class="text-slate-400 font-bold text-xs uppercase text-center flex items-center justify-center">
                    <span class="px-2">ATAU</span>
                </div>

                <!-- Sisi Kanan: Belum Tahu -->
                <div class="flex-1">
                    <span class="block text-sm font-bold text-slate-900 mb-1">Belum tahu nomor modelnya?</span>
                    <p class="text-xs text-slate-500">
                        jelajahi berdasarkan jenis perangkat di bawah ini.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3 Action Cards (Diagnosa, Panduan, Service Center) -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
            <div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Diagnosa Kerusakan</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                    Jawab pertanyaan ya atau tidak, penyebab masalah muncul langsung.
                </p>
            </div>
            <a href="/troubleshoot" class="text-blue-600 hover:text-blue-700 font-semibold text-sm inline-flex items-center gap-1">
                Mulai diagnosa &rarr;
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
            <div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Panduan Servis</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                    Langkah demi langkah dengan foto, daftar alat, dan estimasi waktu.
                </p>
            </div>
            <a href="/repair-guides" class="text-blue-600 hover:text-blue-700 font-semibold text-sm inline-flex items-center gap-1">
                Lihat panduan &rarr;
            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
            <div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Cari Service Center</h3>
                <p class="text-slate-600 text-sm leading-relaxed mb-6">
                    Tidak sanggup memperbaiki sendiri? Temukan pusat servis resmi terdekat.
                </p>
            </div>
            <a href="/service-centers" class="text-blue-600 hover:text-blue-700 font-semibold text-sm inline-flex items-center gap-1">
                Cari terdekat &rarr;
            </a>
        </div>
    </section>

    <!-- Jelajahi Berdasarkan Perangkat -->
    <section class="space-y-6">
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Jelajahi berdasarkan perangkat</h2>
        
        @php
            $dbCategories = \App\Models\DeviceCategory::withCount('devices')->get();
        @endphp

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @if($dbCategories->count() > 0)
                @foreach($dbCategories as $index => $cat)
                    <a href="/devices/{{ $cat->slug }}" class="bg-white border {{ $index == 0 ? 'border-blue-600 ring-1 ring-blue-600' : 'border-slate-200' }} rounded-xl p-5 text-center hover:border-blue-500 hover:shadow-sm transition-all flex flex-col items-center justify-center">
                        <span class="text-2xl font-black {{ $index == 0 ? 'text-blue-600' : 'text-slate-700' }} mb-2">
                            {{ strtoupper(substr($cat->name, 0, 2)) }}
                        </span>
                        <span class="text-sm font-bold text-slate-900 block">{{ $cat->name }}</span>
                        <span class="text-xs text-slate-400 mt-1 block">
                            {{ $cat->devices_count > 0 ? $cat->devices_count . ' perangkat' : 'Segera hadir' }}
                        </span>
                    </a>
                @endforeach
            @else
                <!-- Mock Preset sesuai Foto Desain jika DB masih kosong -->
                <a href="/devices" class="bg-white border-2 border-blue-600 rounded-xl p-5 text-center hover:shadow-sm transition-all flex flex-col items-center justify-center">
                    <span class="text-2xl font-black text-blue-600 mb-2">HP</span>
                    <span class="text-sm font-bold text-slate-900 block">Handphone</span>
                    <span class="text-xs text-slate-400 mt-1 block">1 perangkat</span>
                </a>
                <div class="bg-white border border-slate-200 rounded-xl p-5 text-center flex flex-col items-center justify-center opacity-75">
                    <span class="text-2xl font-black text-slate-400 mb-2">LT</span>
                    <span class="text-sm font-bold text-slate-700 block">Laptop</span>
                    <span class="text-xs text-slate-400 mt-1 block">Segera hadir</span>
                </div>
                <div class="bg-white border border-slate-200 rounded-xl p-5 text-center flex flex-col items-center justify-center opacity-75">
                    <span class="text-2xl font-black text-slate-400 mb-2">TB</span>
                    <span class="text-sm font-bold text-slate-700 block">Tablet</span>
                    <span class="text-xs text-slate-400 mt-1 block">Segera hadir</span>
                </div>
                <div class="bg-white border border-slate-200 rounded-xl p-5 text-center flex flex-col items-center justify-center opacity-75">
                    <span class="text-2xl font-black text-slate-400 mb-2">TV</span>
                    <span class="text-sm font-bold text-slate-700 block">TV</span>
                    <span class="text-xs text-slate-400 mt-1 block">Segera hadir</span>
                </div>
                <div class="bg-white border border-slate-200 rounded-xl p-5 text-center flex flex-col items-center justify-center opacity-75">
                    <span class="text-2xl font-black text-slate-400 mb-2">KL</span>
                    <span class="text-sm font-bold text-slate-700 block">Kulkas</span>
                    <span class="text-xs text-slate-400 mt-1 block">Segera hadir</span>
                </div>
                <div class="bg-white border border-slate-200 rounded-xl p-5 text-center flex flex-col items-center justify-center opacity-75">
                    <span class="text-2xl font-black text-slate-400 mb-2">MC</span>
                    <span class="text-sm font-bold text-slate-700 block">Mesin cuci</span>
                    <span class="text-xs text-slate-400 mt-1 block">Segera hadir</span>
                </div>
            @endif
        </div>
    </section>

    <!-- Panduan Terbaru -->
    <section class="space-y-6">
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Panduan terbaru</h2>

        @php
            $dbGuides = \App\Models\RepairGuide::with('device.brand')->latest()->take(3)->get();
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @if($dbGuides->count() > 0)
                @foreach($dbGuides as $guide)
                    <a href="/repair-guides/{{ $guide->slug }}" class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col">
                        <div class="bg-slate-100 h-44 flex items-center justify-center text-slate-400 text-sm font-medium">
                            [Foto panduan]
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-xs font-bold text-blue-600 uppercase tracking-wider block mb-1">
                                    {{ $guide->device?->name ?? 'PERANGKAT' }}
                                </span>
                                <h3 class="text-base font-bold text-slate-900 line-clamp-2 mb-4">
                                    {{ $guide->title }}
                                </h3>
                            </div>
                            <div class="flex items-center gap-3 text-xs">
                                @if($guide->difficulty == 'easy')
                                    <span class="bg-emerald-100 text-emerald-700 font-semibold px-2.5 py-0.5 rounded">Mudah</span>
                                @elseif($guide->difficulty == 'moderate')
                                    <span class="bg-amber-100 text-amber-700 font-semibold px-2.5 py-0.5 rounded">Sedang</span>
                                @else
                                    <span class="bg-rose-100 text-rose-700 font-semibold px-2.5 py-0.5 rounded">Sulit</span>
                                @endif
                                <span class="text-slate-500 font-medium">{{ $guide->estimated_minutes ? $guide->estimated_minutes . ' menit' : '30 menit' }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            @else
                <!-- Mock Cards sesuai Foto 1 -->
                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col">
                    <div class="bg-slate-100 h-44 flex items-center justify-center text-slate-400 text-sm font-medium">
                        [Foto panduan]
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-xs font-bold text-blue-600 uppercase tracking-wider block mb-1">REALME 3</span>
                            <h3 class="text-base font-bold text-slate-900 mb-4">[Judul panduan servis]</h3>
                        </div>
                        <div class="flex items-center gap-3 text-xs">
                            <span class="bg-emerald-100 text-emerald-700 font-semibold px-2.5 py-0.5 rounded">Mudah</span>
                            <span class="text-slate-500 font-medium">60 menit</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col">
                    <div class="bg-slate-100 h-44 flex items-center justify-center text-slate-400 text-sm font-medium">
                        [Foto panduan]
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-xs font-bold text-blue-600 uppercase tracking-wider block mb-1">[PERANGKAT]</span>
                            <h3 class="text-base font-bold text-slate-900 mb-4">[Judul panduan servis]</h3>
                        </div>
                        <div class="flex items-center gap-3 text-xs">
                            <span class="bg-amber-100 text-amber-700 font-semibold px-2.5 py-0.5 rounded">Sedang</span>
                            <span class="text-slate-500 font-medium">[waktu]</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col">
                    <div class="bg-slate-100 h-44 flex items-center justify-center text-slate-400 text-sm font-medium">
                        [Foto panduan]
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-xs font-bold text-blue-600 uppercase tracking-wider block mb-1">[PERANGKAT]</span>
                            <h3 class="text-base font-bold text-slate-900 mb-4">[Judul panduan servis]</h3>
                        </div>
                        <div class="flex items-center gap-3 text-xs">
                            <span class="bg-rose-100 text-rose-700 font-semibold px-2.5 py-0.5 rounded">Sulit</span>
                            <span class="text-slate-500 font-medium">[waktu]</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

</div>
@endsection
