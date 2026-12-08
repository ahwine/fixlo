@extends('layouts.public')

@section('title', 'Pilih Perangkatmu - Panduan Fixlo')

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-6">

    <div class="pt-10 sm:pt-12 pb-7 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="text-[13px] text-[#556070] mb-5 flex flex-wrap items-center gap-1.5">
                <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
                <span aria-hidden="true">/</span>
                <span>Panduan</span>
            </nav>
            <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
                Pilih perangkatmu
            </h1>
            <p class="mt-2 text-sm sm:text-[15px] text-[#556070]">
                Temukan panduan perbaikan berdasarkan jenis, merek, dan model perangkat.
            </p>
        </div>

        <a href="{{ route('community.guides.create') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-[#ffad20] hover:bg-[#f3a112] text-[#142033] font-bold text-xs sm:text-sm transition-colors self-start">
            + Tulis panduan baru
        </a>
    </div>

    <section class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
        @forelse($categories as $category)
            @php $guideTotal = (int) ($publishedGuideCounts[$category->id] ?? 0); @endphp
            <a href="{{ route('guides.category', $category->slug) }}" class="group block min-w-0 transition-transform hover:-translate-y-0.5">
                <div class="h-[120px] sm:h-[145px] bg-[#f5f7fa] rounded-xl flex items-center justify-center overflow-hidden">
                    <x-device-art :slug="$category->slug" />
                </div>
                <h2 class="mt-3 text-base sm:text-[17px] font-bold text-[#101a2c] group-hover:text-[#245cd7]">
                    {{ $category->name }}
                </h2>
                <p class="mt-0.5 text-[13px] text-[#556070]">
                    Telusuri merek dan model ({{ $category->devices_count }} model · {{ $guideTotal }} panduan)
                </p>
            </a>
        @empty
            <div class="col-span-full border border-[#e4e8ee] rounded-xl p-10 text-center text-sm text-[#556070]">
                Belum ada kategori perangkat tersedia.
            </div>
        @endforelse
    </section>

    @if($recentGuides->isNotEmpty())
        <section class="pt-12 sm:pt-[52px]">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] tracking-tight">
                        Panduan terbaru
                    </h2>
                </div>
                <a href="{{ route('repair-guides.index') }}" class="text-sm font-bold text-[#245cd7] hover:underline py-1">
                    Semua panduan
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($recentGuides as $guide)
                    @include('partials.guide-card', ['guide' => $guide, 'variant' => $loop->index + 1])
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
