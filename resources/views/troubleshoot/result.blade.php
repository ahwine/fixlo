@extends('layouts.public')

@section('title', 'Hasil Diagnosa: ' . $result->name . ' - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">

    <div class="space-y-4">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-slate-600 font-medium flex flex-wrap items-center gap-2">
            <a href="{{ route('troubleshoot.index') }}" class="hover:text-blue-600">Diagnosa</a>
            <span>/</span>
            <a href="{{ route('troubleshoot.flow', ['flow_slug' => $flow->slug]) }}" class="hover:text-blue-600">{{ $flow->name }}</a>
            <span>/</span>
            <span class="text-slate-900 font-bold">Kemungkinan Penyebab</span>
        </nav>

        <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs sm:text-sm">
            <span class="bg-slate-200 text-slate-800 font-semibold px-4 py-1.5 rounded-full">1 Perangkat{{ $device ? ': ' . $device->name : '' }}</span>
            <span class="bg-slate-200 text-slate-800 font-semibold px-4 py-1.5 rounded-full">2 Kenali masalah</span>
            <span class="bg-blue-600 text-white font-semibold px-4 py-1.5 rounded-full">3 Kemungkinan solusi</span>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <span class="inline-block bg-emerald-100 text-emerald-900 text-xs font-bold px-3 py-1 rounded">
                Kemungkinan penyebab berdasarkan jawabanmu
            </span>
            <a href="{{ route('troubleshoot.flow', ['flow_slug' => $flow->slug, 'restart' => 1, 'device' => $device?->id]) }}" class="text-xs font-bold text-blue-700 hover:underline">
                Ulangi Diagnosa
            </a>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            {{ $result->name }}
        </h1>
        <p class="text-sm sm:text-base text-slate-700 leading-relaxed max-w-4xl">
            {{ $result->summary }}
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

        <div class="lg:col-span-2 space-y-8">
            @if($result->causes->isNotEmpty())
                <section class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4">
                    <h2 class="text-lg font-bold text-slate-900">Rincian Kemungkinan Penyebab</h2>
                    <div class="space-y-3">
                        @foreach($result->causes as $cause)
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-sm font-bold text-slate-900">{{ $cause->cause_name }}</h3>
                                    @if($cause->probability)
                                        <span class="text-xs font-bold text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded">Indikasi {{ $cause->probability }}%</span>
                                    @endif
                                </div>
                                @if($cause->description)
                                    <p class="text-xs sm:text-sm text-slate-700 mt-1">{{ $cause->description }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="space-y-4">
                <h2 class="text-lg font-bold text-slate-900">Rekomendasi Panduan Servis</h2>
                @if($result->guides->isNotEmpty())
                    <div class="space-y-4">
                        @foreach($result->guides as $guide)
                            <a href="{{ route('repair-guides.show', $guide->slug) }}" class="block bg-white rounded-2xl border border-slate-200 hover:border-blue-500 transition-colors p-6 group">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2 mb-2 text-xs">
                                            @if($guide->difficulty === 'easy')
                                                <span class="bg-emerald-100 text-emerald-800 font-bold px-2.5 py-0.5 rounded">Mudah</span>
                                            @elseif($guide->difficulty === 'moderate')
                                                <span class="bg-amber-100 text-amber-800 font-bold px-2.5 py-0.5 rounded">Sedang</span>
                                            @else
                                                <span class="bg-rose-100 text-rose-800 font-bold px-2.5 py-0.5 rounded">Sulit</span>
                                            @endif
                                            <span class="text-slate-600 font-semibold">{{ $guide->estimated_minutes ?? 30 }} menit</span>
                                            <span class="text-slate-600">{{ $guide->steps->count() }} langkah</span>
                                        </div>
                                        <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors mb-1">
                                            {{ $guide->title }}
                                        </h3>
                                        <p class="text-xs sm:text-sm text-slate-600 line-clamp-2">{{ $guide->summary }}</p>
                                    </div>
                                    <span class="text-blue-700 font-bold text-xs sm:text-sm flex-shrink-0">Buka Panduan</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white p-8 rounded-2xl border border-slate-200 text-center space-y-4">
                        <p class="text-sm text-slate-700">Kerusakan pada komponen ini lebih aman diperiksa langsung oleh teknisi bersertifikat.</p>
                        <a href="{{ route('service-centers.index', ['brand' => $device?->brand_id]) }}" class="inline-flex items-center bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-6 py-2.5 min-h-[44px] rounded-lg text-sm transition-colors">
                            Cari Service Center Terdekat
                        </a>
                    </div>
                @endif
            </section>
        </div>

        <aside class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-3 text-xs sm:text-sm">
                <h2 class="font-bold text-slate-900 text-base">Rincian Estimasi</h2>

                @if($result->severity)
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-600">Tingkat Kerusakan:</span>
                    <span class="font-bold text-slate-900">
                        {{ $result->severity === 'low' ? 'Rendah' : ($result->severity === 'medium' ? 'Sedang' : 'Tinggi') }}
                    </span>
                </div>
                @endif

                @if($result->affected_component)
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-600">Komponen Terkait:</span>
                    <span class="font-bold text-slate-900">{{ $result->affected_component }}</span>
                </div>
                @endif

                @if($result->estimated_minutes)
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-600">Perkiraan Waktu:</span>
                    <span class="font-bold text-slate-900">{{ $result->estimated_minutes }} menit</span>
                </div>
                @endif

                @if($result->estimated_cost_min || $result->estimated_cost_max)
                <div class="flex justify-between border-b border-slate-100 pb-2">
                    <span class="text-slate-600">Kisaran Biaya:</span>
                    <span class="font-bold text-slate-900">
                        Rp {{ number_format((float) ($result->estimated_cost_min ?? 0), 0, ',', '.') }}
                        @if($result->estimated_cost_max)
                            - Rp {{ number_format((float) $result->estimated_cost_max, 0, ',', '.') }}
                        @endif
                    </span>
                </div>
                @endif

                @if($result->repairability_score)
                <div class="flex justify-between items-center pt-1">
                    <span class="text-slate-600">Kemudahan Servis:</span>
                    <span class="text-lg font-extrabold text-blue-700">{{ number_format((float) $result->repairability_score, 1) }} / 10</span>
                </div>
                @endif
            </div>

            @if($brandCenters->isNotEmpty())
                <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-3">
                    <h2 class="text-sm font-bold text-slate-900">Service Center {{ $device?->brand?->name }}</h2>
                    <div class="space-y-3">
                        @foreach($brandCenters as $center)
                            <div class="text-xs border-t border-slate-100 pt-2.5 first:border-t-0 first:pt-0">
                                <p class="font-bold text-slate-900">{{ $center->name }}</p>
                                <p class="text-slate-600 mt-0.5">{{ $center->city }}</p>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('service-centers.index', ['brand' => $device?->brand_id]) }}" class="inline-block text-xs font-bold text-blue-700 hover:underline">
                        Lihat di Peta Service Center
                    </a>
                </div>
            @endif

            <div class="bg-[#0c1527] text-white rounded-2xl p-6 space-y-3">
                <h2 class="text-sm font-bold text-white">Ragu membongkar sendiri?</h2>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Serahkan pemeriksaan perangkat ke pusat servis resmi agar garansi dan komponen tetap terjaga.
                </p>
                <a href="{{ route('service-centers.index', ['brand' => $device?->brand_id]) }}" class="inline-flex items-center text-sm font-bold text-amber-400 hover:text-amber-300 transition-colors">
                    Cari service center resmi
                </a>
            </div>
        </aside>

    </div>

</div>
@endsection
