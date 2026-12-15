@extends('layouts.public')

@section('title', 'Panduan - Fixlo')

@section('content')

<!-- Pita Intro Full-Width (0px Sharp) -->
<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-8 sm:py-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-3 flex flex-wrap items-center gap-1.5 font-semibold">
                <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
                <span aria-hidden="true">/</span>
                <span>Panduan</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight leading-tight">
                Pilih perangkatmu
            </h1>
            <p class="mt-1.5 text-sm sm:text-[15px] text-[#4b5668]">
                Temukan panduan perbaikan berdasarkan jenis, merek, dan model perangkat.
            </p>
        </div>

        <a href="{{ route('community.guides.create') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-none bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-xs sm:text-sm transition-colors self-start">
            Tulis panduan baru
        </a>
    </div>
</div>

<div class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-10 space-y-12">

    <section class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-5">
        @forelse($categories as $category)
            @php $guideTotal = (int) ($publishedGuideCounts[$category->id] ?? 0); @endphp
            <a href="{{ route('guides.category', $category->slug) }}" class="group fixlo-card-interactive overflow-hidden flex flex-col justify-between">
                <div class="p-2.5 pb-0">
                    <div class="fixlo-card-media h-[135px] sm:h-[155px] bg-white border border-[#e8ecf2] p-2">
                        <x-device-svg-illustration :category="$category->slug" />
                    </div>
                </div>
                <div class="p-4">
                    <h2 class="text-base sm:text-[17px] font-extrabold text-[#101a2c] group-hover:text-[#245cd7]">
                        {{ $category->name }}
                    </h2>
                    <p class="mt-0.5 text-xs sm:text-[13px] text-[#4b5668] font-medium">
                        {{ $category->devices_count }} model · {{ $guideTotal }} panduan
                    </p>
                </div>
            </a>
        @empty
            <div class="col-span-full border border-[#dfe4ec] rounded-[3px] p-10 text-center text-sm text-[#4b5668]">
                Belum ada kategori perangkat tersedia.
            </div>
        @endforelse
    </section>

    @if($recentGuides->isNotEmpty())
        <section>
            <div class="flex flex-wrap items-end justify-between gap-4 mb-5 pb-3 border-b border-[#dfe4ec]">
                <h2 class="text-2xl sm:text-[26px] font-extrabold text-[#101a2c] tracking-tight">
                    Panduan terbaru
                </h2>
                <a href="{{ route('repair-guides.index') }}" class="text-sm font-extrabold text-[#245cd7] hover:underline py-1">
                    Semua panduan
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($recentGuides as $guide)
                    @include('partials.guide-card', ['guide' => $guide, 'variant' => $loop->index + 1, 'showSummary' => true])
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
