@extends('layouts.public')

@section('title', $device->name . ' - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8" x-data="{ activeTab: 'problems' }">

    <!-- Breadcrumb -->
    <div class="text-xs sm:text-sm text-slate-500 font-medium flex items-center gap-2">
        <a href="/devices" class="hover:text-blue-600">Perangkat</a>
        <span>/</span>
        @if($device->category)
            <a href="/devices/{{ $device->category->slug }}" class="hover:text-blue-600">{{ $device->category->name }}</a>
            <span>/</span>
        @endif
        <span class="text-slate-900 font-bold">{{ $device->name }}</span>
    </div>

    <!-- Header Box Perangkat (Sesuai Foto 3) -->
    <div class="flex flex-col sm:flex-row gap-6 sm:gap-8 items-start sm:items-center">
        <!-- Foto Perangkat -->
        <div class="w-36 h-36 sm:w-44 sm:h-44 bg-slate-100 border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400 font-medium text-sm flex-shrink-0 shadow-sm">
            [Foto]
        </div>

        <!-- Detail Perangkat -->
        <div class="space-y-3">
            <span class="text-xs sm:text-sm font-bold text-blue-600 uppercase tracking-wider block">
                {{ $device->brand?->name ?? 'MEREK' }}
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                {{ $device->name }}
            </h1>

            <!-- Badges Model & Rilis -->
            <div class="flex flex-wrap items-center gap-2 pt-1 pb-2">
                <span class="bg-slate-100 text-slate-700 text-xs font-semibold px-3 py-1 rounded-md border border-slate-200">
                    Model {{ $device->model_number ?? 'RMX1825' }}
                </span>
                <span class="bg-slate-100 text-slate-700 text-xs font-semibold px-3 py-1 rounded-md border border-slate-200">
                    Rilis {{ $device->release_year ?? '2018' }}
                </span>
            </div>

            <!-- Tombol Mulai Diagnosa -->
            <div>
                <a href="/troubleshoot" class="inline-block bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-6 py-2.5 rounded-lg text-sm transition-all shadow-sm">
                    Mulai diagnosa
                </a>
            </div>
        </div>
    </div>

    <!-- Tab Bar Navigasi -->
    <div class="border-b border-slate-200 flex space-x-8 text-sm font-bold pt-4">
        <button 
            @click="activeTab = 'problems'"
            :class="activeTab === 'problems' ? 'border-b-2 border-blue-600 text-blue-600 pb-3' : 'text-slate-500 hover:text-slate-800 pb-3'"
            class="transition-colors focus:outline-none">
            Masalah umum
        </button>
        <button 
            @click="activeTab = 'guides'"
            :class="activeTab === 'guides' ? 'border-b-2 border-blue-600 text-blue-600 pb-3' : 'text-slate-500 hover:text-slate-800 pb-3'"
            class="transition-colors focus:outline-none">
            Panduan servis
        </button>
        <button 
            @click="activeTab = 'info'"
            :class="activeTab === 'info' ? 'border-b-2 border-blue-600 text-blue-600 pb-3' : 'text-slate-500 hover:text-slate-800 pb-3'"
            class="transition-colors focus:outline-none">
            Info perangkat
        </button>
    </div>

    <!-- Konten Tab 2 Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start pt-2">

        <!-- Sisi Kiri: Konten Tab Aktif (2 Kolom) -->
        <div class="lg:col-span-2">
            
            <!-- Tab 1: Masalah Umum -->
            <div x-show="activeTab === 'problems'" class="space-y-4">
                @if($problems->count() > 0)
                    @foreach($problems as $prob)
                        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex items-center justify-between hover:border-slate-300 transition-colors">
                            <div>
                                <h3 class="text-base font-bold text-slate-900 mb-1">
                                    {{ $prob->name }}
                                </h3>
                                <p class="text-xs text-slate-500">
                                    {{ $prob->short_description ?? 'Diagnosa 4 langkah' }}
                                </p>
                            </div>
                            <a href="/troubleshoot/f/{{ $prob->slug }}?device={{ $device->id }}" class="text-sm font-bold text-blue-600 hover:text-blue-700">
                                Diagnosa
                            </a>
                        </div>
                    @endforeach
                @else
                    <!-- Fallback / Preset sesuai Foto 3 jika DB belum diisi Problem -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex items-center justify-between hover:border-slate-300 transition-colors">
                        <div>
                            <h3 class="text-base font-bold text-slate-900 mb-1">
                                [Masalah: baterai cepat habis]
                            </h3>
                            <p class="text-xs text-slate-500">
                                Diagnosa 4 langkah
                            </p>
                        </div>
                        <a href="/troubleshoot" class="text-sm font-bold text-blue-600 hover:text-blue-700">
                            Diagnosa
                        </a>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex items-center justify-between hover:border-slate-300 transition-colors">
                        <div>
                            <h3 class="text-base font-bold text-slate-900 mb-1">
                                [Masalah: tidak bisa dicas]
                            </h3>
                            <p class="text-xs text-slate-500">
                                [jumlah langkah]
                            </p>
                        </div>
                        <a href="/troubleshoot" class="text-sm font-bold text-blue-600 hover:text-blue-700">
                            Diagnosa
                        </a>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex items-center justify-between hover:border-slate-300 transition-colors">
                        <div>
                            <h3 class="text-base font-bold text-slate-900 mb-1">
                                [Masalah: layar bermasalah]
                            </h3>
                            <p class="text-xs text-slate-500">
                                [jumlah langkah]
                            </p>
                        </div>
                        <a href="/troubleshoot" class="text-sm font-bold text-blue-600 hover:text-blue-700">
                            Diagnosa
                        </a>
                    </div>
                @endif
            </div>

            <!-- Tab 2: Panduan Servis -->
            <div x-show="activeTab === 'guides'" style="display: none;" class="space-y-4">
                @php
                    $deviceGuides = \App\Models\RepairGuide::where('device_id', $device->id)->get();
                @endphp
                @if($deviceGuides->count() > 0)
                    @foreach($deviceGuides as $dg)
                        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex items-center justify-between">
                            <div>
                                <h3 class="text-base font-bold text-slate-900 mb-1">{{ $dg->title }}</h3>
                                <p class="text-xs text-slate-500">{{ $dg->summary }}</p>
                            </div>
                            <a href="/repair-guides/{{ $dg->slug }}" class="text-sm font-bold text-blue-600 hover:text-blue-700">
                                Baca Panduan
                            </a>
                        </div>
                    @endforeach
                @else
                    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm text-center text-slate-500 text-sm">
                        Belum ada panduan mandiri khusus untuk perangkat ini.
                    </div>
                @endif
            </div>

            <!-- Tab 3: Info Perangkat -->
            <div x-show="activeTab === 'info'" style="display: none;" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
                <h3 class="text-base font-bold text-slate-900">Deskripsi Perangkat</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ $device->description ?? 'Informasi spesifikasi lengkap perangkat belum ditambahkan.' }}
                </p>
                <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-100 text-xs">
                    <div>
                        <span class="block text-slate-400">Nomor Model:</span>
                        <span class="font-bold text-slate-800">{{ $device->model_number ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="block text-slate-400">Tahun Rilis:</span>
                        <span class="font-bold text-slate-800">{{ $device->release_year ?? '-' }}</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Sisi Kanan: Sidebar (1 Kolom Sesuai Foto 3) -->
        <div class="space-y-6">

            <!-- Card: Panduan untuk perangkat ini -->
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 mb-3">Panduan untuk perangkat ini</h3>
                <div class="space-y-2 border-t border-slate-100 pt-3">
                    <p class="text-sm font-bold text-slate-800">[Judul panduan]</p>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="bg-emerald-100 text-emerald-700 font-semibold px-2 py-0.5 rounded">
                            Mudah
                        </span>
                        <span class="text-slate-500 font-medium">60 menit</span>
                    </div>
                </div>
            </div>

            <!-- Card: Tidak bisa diperbaiki sendiri? -->
            <div class="bg-[#0c1527] text-white rounded-2xl p-6 shadow-sm">
                <h3 class="text-sm font-bold text-white mb-2">Tidak bisa diperbaiki sendiri?</h3>
                <p class="text-xs text-slate-300 leading-relaxed mb-4">
                    Temukan service center resmi {{ $device->brand?->name ?? '' }} terdekat.
                </p>
                <a href="/service-centers?brand={{ $device->brand_id }}" class="text-sm font-bold text-amber-400 hover:text-amber-300 transition-colors inline-flex items-center gap-1">
                    Cari service center &rarr;
                </a>
            </div>

        </div>

    </div>

</div>
@endsection
