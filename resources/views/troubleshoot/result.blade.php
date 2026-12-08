@extends('layouts.public')

@section('title', 'Hasil Pemeriksaan: ' . $result->name . ' - Fixlo')

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-8">

    <div class="pt-10 sm:pt-12 pb-7">
        <nav aria-label="Breadcrumb" class="text-[13px] text-[#556070] mb-5 flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('troubleshoot.index') }}" class="font-bold text-[#245cd7] hover:underline">Cek Gejala</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('troubleshoot.flow', ['flow_slug' => $flow->slug]) }}" class="font-bold text-[#245cd7] hover:underline">{{ $flow->name }}</a>
        </nav>
        <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
            Hasil pemeriksaan awal
        </h1>
        <p class="mt-2 text-sm sm:text-[15px] text-[#556070]">
            Rekomendasi berdasarkan jawabanmu, bukan diagnosis pasti.
        </p>
    </div>

    <div class="border border-[#e4e8ee] rounded-xl p-6 sm:p-8 max-w-[750px] mx-auto bg-white space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="inline-block bg-[#fff0d4] text-[#885300] text-[11px] font-bold px-2.5 py-1 rounded-[5px]">
                Kemungkinan penyebab berdasarkan jawabanmu
            </span>
            <a href="{{ route('troubleshoot.flow', ['flow_slug' => $flow->slug, 'restart' => 1, 'device' => $device?->id]) }}" class="text-xs font-bold text-[#245cd7] hover:underline py-1">
                Ulangi pemeriksaan
            </a>
        </div>

        <h2 class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] tracking-tight">
            {{ $result->name }}
        </h2>

        <p class="text-sm sm:text-[15px] text-[#556070] leading-relaxed">
            {{ $result->summary }}
        </p>

        @if($result->severity || $result->affected_component || $result->estimated_minutes)
            <div class="flex flex-wrap items-center gap-2 pt-1">
                @if($result->severity)
                    <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2.5 py-1 rounded-[5px]">
                        Tingkat risiko: {{ $result->severity === 'low' ? 'Rendah' : ($result->severity === 'medium' ? 'Sedang' : 'Tinggi') }}
                    </span>
                @endif
                @if($result->affected_component)
                    <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2.5 py-1 rounded-[5px]">
                        Komponen: {{ $result->affected_component }}
                    </span>
                @endif
                @if($result->estimated_minutes)
                    <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2.5 py-1 rounded-[5px]">
                        Estimasi {{ $result->estimated_minutes }} menit
                    </span>
                @endif
            </div>
        @endif

        @if($result->causes->isNotEmpty())
            <div class="pt-3 border-t border-[#e4e8ee] space-y-2.5">
                <h3 class="text-sm font-bold text-[#101a2c]">Rincian indikasi penyebab:</h3>
                @foreach($result->causes as $cause)
                    <div class="p-3.5 rounded-lg bg-[#f5f7fa] text-xs sm:text-[13px]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-[#101a2c]">{{ $cause->cause_name }}</span>
                            @if($cause->probability)
                                <span class="font-bold text-[#245cd7]">Indikasi {{ $cause->probability }}%</span>
                            @endif
                        </div>
                        @if($cause->description)
                            <p class="text-[#556070] mt-1">{{ $cause->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <div class="pt-3 flex flex-wrap items-center gap-3">
            @if($result->guides->isNotEmpty())
                <a href="{{ route('repair-guides.show', $result->guides->first()->slug) }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-[#ffad20] hover:bg-[#f3a112] text-[#142033] font-bold text-sm transition-colors">
                    Buka panduan rekomendasi
                </a>
                <a href="{{ route('service-centers.index', ['brand' => $device?->brand_id]) }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-white hover:bg-[#f5f7fa] border border-[#cdd5df] text-[#101a2c] font-bold text-sm transition-colors">
                    Cari service center
                </a>
            @else
                <a href="{{ route('service-centers.index', ['brand' => $device?->brand_id]) }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-[#ffad20] hover:bg-[#f3a112] text-[#142033] font-bold text-sm transition-colors">
                    Cari service center
                </a>
            @endif
            <a href="{{ route('community.index') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-white hover:bg-[#f5f7fa] border border-[#cdd5df] text-[#101a2c] font-bold text-sm transition-colors">
                Tanya komunitas
            </a>
        </div>
    </div>

    @if($result->guides->isNotEmpty())
        <section class="pt-12 max-w-[1020px] mx-auto">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight mb-5">
                Panduan perbaikan terkait
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($result->guides as $guide)
                    @include('partials.guide-card', ['guide' => $guide, 'variant' => $loop->index, 'showSummary' => true])
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
