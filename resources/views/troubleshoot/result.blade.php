@extends('layouts.public')

@section('title', 'Hasil Diagnosa: ' . $result->name . ' - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-6">

    <!-- Breadcrumb & Indikator Tahapan -->
    <div class="space-y-4">
        <div class="text-xs sm:text-sm text-slate-500 font-medium flex items-center gap-2">
            <a href="/troubleshoot" class="hover:text-blue-600">Diagnosa</a>
            <span>/</span>
            <span class="text-slate-900 font-bold">Hasil Solusi</span>
        </div>

        <!-- 3 Tahapan Indikator (Tahap 3 Aktif) -->
        <div class="flex items-center gap-2 sm:gap-3 text-xs sm:text-sm">
            <span class="bg-slate-200 text-slate-600 font-semibold px-4 py-1.5 rounded-full">
                1 Perangkat
            </span>
            <span class="bg-slate-200 text-slate-600 font-semibold px-4 py-1.5 rounded-full">
                2 Kenali masalah
            </span>
            <span class="bg-blue-600 text-white font-semibold px-4 py-1.5 rounded-full shadow-sm">
                3 Solusi
            </span>
        </div>
    </div>

    <!-- Header Kesimpulan -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
        <span class="inline-block bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full mb-3">
            Diagnosa Selesai
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-2">
            {{ $result->name }}
        </h1>
        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
            {{ $result->summary }}
        </p>
    </div>

    <!-- 2 Kolom Konten -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <!-- Sisi Kiri: Rekomendasi Panduan (2 Kolom) -->
        <div class="lg:col-span-2 space-y-4">
            <h2 class="text-lg font-bold text-slate-900">Rekomendasi Panduan Servis</h2>

            @if($result->guides->count() > 0)
                <div class="space-y-4">
                    @foreach($result->guides as $guide)
                        <a href="/repair-guides/{{ $guide->slug }}" class="block bg-white rounded-2xl shadow-sm border border-slate-200 hover:border-blue-400 hover:shadow-md transition-all p-6 group">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2 mb-2 text-xs">
                                        @if($guide->difficulty == 'easy')
                                            <span class="bg-emerald-100 text-emerald-700 font-bold px-2.5 py-0.5 rounded">Mudah</span>
                                        @elseif($guide->difficulty == 'moderate')
                                            <span class="bg-amber-100 text-amber-700 font-bold px-2.5 py-0.5 rounded">Sedang</span>
                                        @else
                                            <span class="bg-rose-100 text-rose-700 font-bold px-2.5 py-0.5 rounded">Sulit</span>
                                        @endif
                                        <span class="text-slate-500 font-medium">{{ $guide->estimated_minutes ?? 30 }} menit</span>
                                    </div>
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors mb-1">
                                        {{ $guide->title }}
                                    </h3>
                                    <p class="text-xs text-slate-500 line-clamp-2">{{ $guide->summary }}</p>
                                </div>
                                <span class="text-blue-600 font-bold text-sm hidden sm:inline-block">
                                    Baca &rarr;
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="bg-white p-8 rounded-2xl border border-slate-200 text-center space-y-4 shadow-sm">
                    <p class="text-sm text-slate-600">Kerusakan ini disarankan untuk diperiksa langsung oleh teknisi bersertifikat.</p>
                    <a href="/service-centers" class="inline-block bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold px-6 py-2.5 rounded-lg text-sm transition-all shadow-sm">
                        Cari Service Center Terdekat
                    </a>
                </div>
            @endif
        </div>

        <!-- Sisi Kanan: Detail & Rekomendasi (1 Kolom) -->
        <div class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4 text-xs sm:text-sm">
                <h3 class="font-bold text-slate-900 text-base mb-2">Rincian Teknis</h3>
                
                @if($result->severity)
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-500">Tingkat Kerusakan:</span>
                    <span class="font-bold text-slate-800 capitalize">{{ $result->severity }}</span>
                </div>
                @endif
                
                @if($result->affected_component)
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-500">Komponen Terkait:</span>
                    <span class="font-bold text-slate-800">{{ $result->affected_component }}</span>
                </div>
                @endif

                @if($result->repairability_score)
                <div class="flex justify-between items-center pt-1">
                    <span class="text-slate-500">Skor Kemudahan Servis:</span>
                    <span class="text-lg font-extrabold text-blue-600">{{ $result->repairability_score }} / 10</span>
                </div>
                @endif
            </div>

            <!-- Card Service Center -->
            <div class="bg-[#0c1527] text-white rounded-2xl p-6 shadow-sm">
                <h3 class="text-sm font-bold text-white mb-2">Butuh Bantuan Teknisi?</h3>
                <p class="text-xs text-slate-300 leading-relaxed mb-4">
                    Jika tidak yakin memperbaiki sendiri, serahkan pada pusat servis resmi.
                </p>
                <a href="/service-centers" class="text-sm font-bold text-amber-400 hover:text-amber-300 transition-colors inline-flex items-center gap-1">
                    Cari service center resmi &rarr;
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
