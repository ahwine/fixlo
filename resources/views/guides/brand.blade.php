@extends('layouts.public')

@section('title', $brand->name . ' - ' . $category->name . ' - Fixlo')

@section('content')

<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-8 sm:py-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-3 flex flex-wrap items-center gap-1.5 font-semibold">
                <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.index') }}" class="font-bold text-[#245cd7] hover:underline">Panduan</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.category', $category->slug) }}" class="font-bold text-[#245cd7] hover:underline">{{ $category->name }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ $brand->name }}</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight leading-tight">
                {{ $brand->name }} {{ $category->name }}
            </h1>
            <p class="mt-1.5 text-sm sm:text-[15px] text-[#4b5668]">
                @if(!empty($hasSeries))
                    Pilih seri produk {{ $brand->name }} untuk melihat daftar model perangkat yang didukung.
                @else
                    Pilih nomor atau nama model yang sesuai dengan perangkatmu.
                @endif
            </p>
        </div>

        <a href="{{ route('service-centers.index', ['brand' => $brand->id]) }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-none border border-[#cfd6e0] bg-white hover:bg-[#e9edf3] text-[#101a2c] text-xs sm:text-sm font-extrabold transition-colors self-start">
            Service center resmi {{ $brand->name }}
        </a>
    </div>
</div>

<div class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-10 space-y-10">

    @if(!empty($hasSeries) && $seriesGroups->isNotEmpty())
        <section>
            <div class="mb-5 pb-3 border-b border-[#dfe4ec] flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="uppercase font-extrabold tracking-[1.4px] text-[11px] text-[#7c4a00] mb-1">Kelompok Seri Model</p>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight">
                        Pilih Seri {{ $brand->name }}
                    </h2>
                </div>
                <span class="text-xs font-bold text-[#4b5668]">
                    {{ $seriesGroups->count() }} seri · {{ $devices->total() }} model
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach($seriesGroups as $group)
                    @php $sampleImg = \App\Support\MediaStorage::url($group['sample_image']); @endphp
                    <a
                        href="{{ route('guides.series', [$category->slug, $brand->slug, $group['slug']]) }}"
                        class="group fixlo-card-interactive overflow-hidden flex flex-col justify-between"
                    >
                        <div>
                            <div class="p-2.5 pb-0">
                                <div class="fixlo-card-media h-[186px] sm:h-[208px] bg-white border border-[#e8ecf2] flex items-center justify-center">
                                    @if($sampleImg)
                                        <img src="{{ $sampleImg }}" alt="{{ $group['name'] }}" width="360" height="270" loading="lazy" class="w-full h-full object-contain p-1.5 bg-white">
                                    @else
                                        <x-device-svg-illustration :category="$category->slug" :brand="$brand->slug" />
                                    @endif
                                </div>
                            </div>
                            <div class="p-4">
                                <h3 class="text-base sm:text-[17px] font-extrabold text-[#101a2c] group-hover:text-[#245cd7] transition-colors">
                                    {{ $group['name'] }}
                                </h3>
                                @if(!empty($group['sample_models']))
                                    <p class="mt-1.5 text-xs text-[#4b5668] line-clamp-2 leading-relaxed">
                                        Termasuk: {{ implode(', ', $group['sample_models']) }}
                                    </p>
                                @endif
                            </div>
                        </div>
                        <div class="px-4 py-3 border-t border-[#e8ecf2] flex items-center justify-between text-xs font-semibold text-[#4b5668]">
                            <span>{{ $group['devices_count'] }} model</span>
                            <span class="font-extrabold text-[#101a2c]">
                                {{ $group['guides_count'] > 0 ? $group['guides_count'] . ' panduan' : ($group['year_range'] ?? 'Lihat seri') }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @elseif($devices->isNotEmpty())
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($devices as $device)
                @php
                    $score = $device->overallRepairabilityScore();
                    $imgUrl = \App\Support\MediaStorage::url($device->image);
                @endphp
                <a href="{{ route('guides.model', [$category->slug, $brand->slug, $device->slug]) }}" class="group fixlo-card-interactive overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="p-2.5 pb-0">
                            <div class="fixlo-card-media h-[186px] sm:h-[208px] bg-white border border-[#e8ecf2] flex items-center justify-center">
                                @if($imgUrl)
                                    <img src="{{ $imgUrl }}" alt="{{ $device->name }}" width="360" height="270" loading="lazy" class="w-full h-full object-contain p-1.5 bg-white">
                                @else
                                    <x-device-svg-illustration :category="$category->slug" :brand="$brand->slug" />
                                @endif
                            </div>
                        </div>
                        <div class="p-4">
                            <h2 class="text-base sm:text-[17px] font-extrabold text-[#101a2c] group-hover:text-[#245cd7]">
                                {{ $device->name }}
                            </h2>
                            <p class="mt-1 text-xs text-[#4b5668] font-medium">
                                {{ $device->model_number ? 'Model ' . $device->model_number : $category->name }}{{ $device->release_year ? ' · Rilis ' . $device->release_year : '' }}
                            </p>
                        </div>
                    </div>
                    <div class="px-4 py-3 border-t border-[#e8ecf2] flex items-center justify-between text-xs font-semibold text-[#4b5668]">
                        <span>{{ $device->repair_guides_count }} panduan</span>
                        @if($score !== null)
                            <span class="font-extrabold text-[#101a2c]">Skor {{ number_format($score, 1) }}/10</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </section>

        @if($devices->hasPages())
            <div class="mt-8">{{ $devices->links() }}</div>
        @endif
    @else
        <div class="border border-[#dfe4ec] rounded-none p-10 text-center space-y-2">
            <p class="text-sm font-bold text-[#101a2c]">Belum ada model {{ $brand->name }} pada kategori {{ $category->name }}.</p>
            <a href="{{ route('guides.category', $category->slug) }}" class="inline-block text-xs font-extrabold text-[#245cd7] hover:underline">Pilih merek lain</a>
        </div>
    @endif

</div>
@endsection
