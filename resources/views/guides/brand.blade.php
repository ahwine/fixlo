@extends('layouts.public')

@section('title', $brand->name . ' (' . $category->name . ') - Pilih Model di Fixlo')

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-6">

    <div class="pt-10 sm:pt-12 pb-7 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="text-[13px] text-[#556070] mb-5 flex flex-wrap items-center gap-1.5">
                <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.index') }}" class="font-bold text-[#245cd7] hover:underline">Panduan</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.category', $category->slug) }}" class="font-bold text-[#245cd7] hover:underline">{{ $category->name }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ $brand->name }}</span>
            </nav>
            <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
                {{ $brand->name }}
            </h1>
            <p class="mt-2 text-sm sm:text-[15px] text-[#556070]">
                Pilih model yang sesuai dengan perangkatmu.
            </p>
        </div>

        <a href="{{ route('service-centers.index', ['brand' => $brand->id]) }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-lg border border-[#cdd5df] bg-white hover:bg-[#f5f7fa] text-[#101a2c] text-xs sm:text-sm font-bold transition-colors self-start">
            Service center resmi {{ $brand->name }}
        </a>
    </div>

    @if($devices->isNotEmpty())
        <section class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
            @foreach($devices as $device)
                @php
                    $score = $device->overallRepairabilityScore();
                    $imgUrl = \App\Support\MediaStorage::url($device->image);
                @endphp
                <a href="{{ route('guides.model', [$category->slug, $brand->slug, $device->slug]) }}" class="group block min-w-0 transition-transform hover:-translate-y-0.5">
                    <div class="h-[120px] sm:h-[145px] bg-[#f5f7fa] rounded-xl flex items-center justify-center overflow-hidden">
                        @if($imgUrl)
                            <img src="{{ $imgUrl }}" alt="{{ $device->name }}" width="320" height="160" loading="lazy" class="w-full h-full object-cover">
                        @else
                            <x-device-art :slug="$category->slug" :variant="$loop->index" />
                        @endif
                    </div>
                    <h2 class="mt-3 text-base sm:text-[17px] font-bold text-[#101a2c] group-hover:text-[#245cd7]">
                        {{ $device->name }}
                    </h2>
                    <p class="mt-0.5 text-[13px] text-[#556070]">
                        {{ $device->model_number ? 'Model ' . $device->model_number . ' · ' : '' }}{{ $device->repair_guides_count }} panduan{{ $score !== null ? ' · Skor ' . number_format($score, 1) . '/10' : '' }}
                    </p>
                </a>
            @endforeach
        </section>

        @if($devices->hasPages())
            <div class="mt-8">{{ $devices->links() }}</div>
        @endif
    @else
        <div class="border border-[#e4e8ee] rounded-xl p-10 text-center space-y-2">
            <p class="text-sm font-bold text-[#101a2c]">Belum ada model {{ $brand->name }} pada kategori {{ $category->name }}.</p>
            <a href="{{ route('guides.category', $category->slug) }}" class="inline-block text-xs font-bold text-[#245cd7] hover:underline">Pilih merek lain</a>
        </div>
    @endif

</div>
@endsection
