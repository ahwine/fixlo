@extends('layouts.public')

@section('title', 'Hasil Pemeriksaan: ' . $result->name . ' - Fixlo')

@section('content')

<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-7 sm:py-9">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-3 flex flex-wrap items-center gap-1.5 font-semibold">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('troubleshoot.index') }}" class="font-bold text-[#245cd7] hover:underline">Cek Gejala</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('troubleshoot.flow', ['flow_slug' => $flow->slug]) }}" class="font-bold text-[#245cd7] hover:underline">{{ $flow->name }}</a>
        </nav>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight leading-tight">
            Hasil pemeriksaan awal
        </h1>
        <p class="mt-1.5 text-sm text-[#4b5668]">
            Rekomendasi tindakan berdasarkan jawabanmu, bukan diagnosis pasti.
        </p>
    </div>
</div>

<!-- Workspace 2 Kolom Menyebar -->
<div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-8 sm:py-10 space-y-10">

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <div class="lg:col-span-8 border border-[#dfe4ec] rounded-[3px] p-6 sm:p-8 bg-white space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="inline-block bg-[#fff3db] border border-[#f2d291] text-[#7c4a00] text-[11px] font-extrabold px-2.5 py-0.5 rounded-[2px]">
                    Kemungkinan penyebab berdasarkan jawabanmu
                </span>
                <a href="{{ route('troubleshoot.flow', ['flow_slug' => $flow->slug, 'restart' => 1, 'device' => $device?->id]) }}" class="text-xs font-extrabold text-[#245cd7] hover:underline py-1">
                    Ulangi pemeriksaan
                </a>
            </div>

            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#101a2c] tracking-tight">
                {{ $result->name }}
            </h2>

            <p class="text-sm sm:text-[15px] text-[#4b5668] leading-relaxed">
                {{ $result->summary }}
            </p>

            @if($result->causes->isNotEmpty())
                <div class="pt-4 border-t border-[#dfe4ec] space-y-2.5">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#4b5668]">Rincian indikasi penyebab</h3>
                    @foreach($result->causes as $cause)
                        <div class="p-3.5 rounded-[3px] bg-[#f4f6f9] border border-[#dfe4ec] text-xs sm:text-[13px]">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-extrabold text-[#101a2c]">{{ $cause->cause_name }}</span>
                                @if($cause->probability)
                                    <span class="font-extrabold text-[#245cd7]">Indikasi {{ $cause->probability }}%</span>
                                @endif
                            </div>
                            @if($cause->description)
                                <p class="text-[#4b5668] mt-1">{{ $cause->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="pt-3 flex flex-wrap items-center gap-3">
                @if($result->guides->isNotEmpty())
                    <a href="{{ route('repair-guides.show', $result->guides->first()->slug) }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
                        Buka panduan rekomendasi
                    </a>
                    <a href="{{ route('service-centers.index', ['brand' => $device?->brand_id]) }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-white hover:bg-[#f4f6f9] border border-[#cfd6e0] text-[#101a2c] font-extrabold text-sm transition-colors">
                        Cari service center
                    </a>
                @else
                    <a href="{{ route('service-centers.index', ['brand' => $device?->brand_id]) }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
                        Cari service center
                    </a>
                @endif
                <a href="{{ route('community.index') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-white hover:bg-[#f4f6f9] border border-[#cfd6e0] text-[#101a2c] font-extrabold text-sm transition-colors">
                    Halaman komunitas
                </a>
            </div>
        </div>

        <aside class="lg:col-span-4 bg-[#f4f6f9] border border-[#dfe4ec] rounded-[3px] p-6 space-y-4">
            <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#4b5668]">Ringkasan Estimasi</h2>
            <dl class="space-y-2 text-[13px] text-[#4b5668]">
                @if($result->severity)
                    <div class="flex justify-between pb-2 border-b border-[#dfe4ec]">
                        <dt>Tingkat risiko:</dt>
                        <dd class="font-extrabold text-[#101a2c]">{{ $result->severity === 'low' ? 'Rendah' : ($result->severity === 'medium' ? 'Sedang' : 'Tinggi') }}</dd>
                    </div>
                @endif
                @if($result->affected_component)
                    <div class="flex justify-between pb-2 border-b border-[#dfe4ec]">
                        <dt>Komponen:</dt>
                        <dd class="font-extrabold text-[#101a2c]">{{ $result->affected_component }}</dd>
                    </div>
                @endif
                @if($result->estimated_minutes)
                    <div class="flex justify-between pb-2 border-b border-[#dfe4ec]">
                        <dt>Estimasi waktu:</dt>
                        <dd class="font-extrabold text-[#101a2c]">{{ $result->estimated_minutes }} menit</dd>
                    </div>
                @endif
            </dl>
            <p class="text-xs text-[#4b5668] leading-relaxed">
                Jika perangkat masih dalam masa garansi resmi atau kamu belum memiliki peralatan yang sesuai, serahkan pemeriksaan ke pusat servis resmi.
            </p>
        </aside>

    </div>

    @if($result->guides->isNotEmpty())
        <section class="pt-4">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight mb-5 pb-3 border-b border-[#dfe4ec]">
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
