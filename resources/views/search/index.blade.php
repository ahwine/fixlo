@extends('layouts.public')

@section('title', 'Cari di Fixlo' . ($query ? ': ' . $query : ''))

@section('content')

<!-- Pita Pencarian Rata Kiri (Tidak Centered) -->
<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-8 sm:py-10">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-3 flex flex-wrap items-center gap-1.5 font-semibold">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <span>Pencarian</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight leading-tight">
            Cari di Fixlo
        </h1>
        <p class="mt-1.5 text-sm sm:text-[15px] text-[#4b5668]">
            {{ $query !== '' ? 'Hasil pencarian untuk "' . $query . '"' : 'Ketik nama model perangkat, nomor model, gejala, atau peralatan servis.' }}
        </p>

        <form action="{{ route('search') }}" method="GET" role="search" class="mt-5 flex items-stretch bg-white border border-[#cfd6e0] rounded-[3px] p-1 gap-1 max-w-[580px]">
            <label for="search-page-input" class="sr-only">Kata kunci pencarian</label>
            <input
                id="search-page-input"
                type="search"
                name="q"
                value="{{ $query }}"
                placeholder="Cari model, gejala, atau panduan..."
                class="min-w-0 flex-1 border-0 px-3 py-2 text-sm sm:text-[15px] text-[#101a2c] placeholder-[#4b5668] bg-white focus:ring-0"
            >
            <button type="submit" class="px-6 py-2 min-h-[42px] rounded-[2px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
                Cari
            </button>
        </form>
    </div>
</div>

<div class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-10">

    @if($query !== '')
        <div class="space-y-10">

            <section class="space-y-4">
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight pb-2 border-b border-[#dfe4ec]">
                    Perangkat ({{ $devices->count() }})
                </h2>
                @if($devices->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($devices as $device)
                            @php
                                $deviceUrl = ($device->category && $device->brand)
                                    ? route('guides.model', [$device->category->slug, $device->brand->slug, $device->slug])
                                    : route('devices.show', $device->slug);
                            @endphp
                            <a href="{{ $deviceUrl }}" class="border border-[#dfe4ec] hover:border-[#101a2c] rounded-[3px] p-4 bg-white block group transition-colors">
                                <span class="inline-block bg-[#f1f4f8] border border-[#dfe4ec] text-[#3e4a5c] text-[11px] font-extrabold px-2 py-0.5 rounded-[2px]">
                                    {{ $device->brand?->name ?? 'Perangkat' }}
                                </span>
                                <h3 class="mt-2 font-extrabold text-[#101a2c] group-hover:text-[#245cd7]">{{ $device->name }}</h3>
                                <p class="text-xs text-[#4b5668] mt-1">Model {{ $device->model_number ?? '-' }}</p>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-[#4b5668]">Tidak ada perangkat yang cocok.</p>
                @endif
            </section>

            <section class="space-y-4">
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight pb-2 border-b border-[#dfe4ec]">
                    Panduan ({{ $guides->count() }})
                </h2>
                @if($guides->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($guides as $guide)
                            @include('partials.guide-card', ['guide' => $guide, 'variant' => $loop->index, 'showSummary' => true])
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-[#4b5668]">Tidak ada panduan perbaikan yang cocok.</p>
                @endif
            </section>

            @if($flows->isNotEmpty())
                <section class="space-y-3">
                    <h2 class="text-xl font-extrabold text-[#101a2c] tracking-tight pb-2 border-b border-[#dfe4ec]">
                        Pemeriksaan gejala ({{ $flows->count() }})
                    </h2>
                    <div class="border border-[#dfe4ec] rounded-[3px] divide-y divide-[#dfe4ec] bg-white">
                        @foreach($flows as $flow)
                            <div class="p-4 flex items-center justify-between gap-4">
                                <div>
                                    <h3 class="font-extrabold text-[#101a2c] text-sm sm:text-base">{{ $flow->name }}</h3>
                                    @if($flow->description)
                                        <p class="text-xs sm:text-sm text-[#4b5668] mt-0.5">{{ $flow->description }}</p>
                                    @endif
                                </div>
                                <a href="{{ route('troubleshoot.flow', ['flow_slug' => $flow->slug, 'restart' => 1]) }}" class="px-4 py-2 min-h-[44px] inline-flex items-center rounded-[3px] bg-[#101a2c] text-xs font-extrabold text-white hover:bg-slate-800 flex-shrink-0">
                                    Mulai
                                </a>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @if($tools->isNotEmpty() || $parts->isNotEmpty() || $centers->isNotEmpty())
                <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @if($tools->isNotEmpty())
                        <div class="bg-[#f4f6f9] border border-[#dfe4ec] rounded-[3px] p-5 space-y-2">
                            <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#4b5668]">Peralatan terkait</h2>
                            <ul class="space-y-1.5 text-[13px]">
                                @foreach($tools as $tool)
                                    <li>
                                        <a href="{{ route('essentials.show', $tool->slug) }}" class="font-bold text-[#245cd7] hover:underline">{{ $tool->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if($parts->isNotEmpty())
                        <div class="bg-[#f4f6f9] border border-[#dfe4ec] rounded-[3px] p-5 space-y-2">
                            <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#4b5668]">Suku cadang terkait</h2>
                            <ul class="space-y-1.5 text-[13px] text-[#101a2c]">
                                @foreach($parts as $part)
                                    <li class="font-bold">{{ $part->name }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if($centers->isNotEmpty())
                        <div class="bg-[#f4f6f9] border border-[#dfe4ec] rounded-[3px] p-5 space-y-2">
                            <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#4b5668]">Service center</h2>
                            <ul class="space-y-2 text-xs">
                                @foreach($centers as $center)
                                    <li>
                                        <a href="{{ route('service-centers.index', ['q' => $center->city]) }}" class="font-extrabold text-[#245cd7] hover:underline">{{ $center->name }}</a>
                                        <span class="block text-[#4b5668]">{{ $center->city }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </section>
            @endif

            <div class="pt-2 text-sm flex flex-wrap items-center gap-3">
                <a href="{{ route('troubleshoot.index') }}" class="font-extrabold text-[#245cd7] hover:underline">Coba cek gejala</a>
                <span aria-hidden="true" class="text-[#4b5668]">/</span>
                <a href="{{ route('guides.index') }}" class="font-extrabold text-[#245cd7] hover:underline">Telusuri perangkat</a>
            </div>

        </div>
    @else
        <div class="border border-[#dfe4ec] rounded-[3px] p-8 bg-[#fafbfc] text-sm text-[#4b5668]">
            Gunakan kolom pencarian di atas atau pintasan keyboard <kbd class="px-1.5 py-0.5 bg-white border border-[#cfd6e0] rounded-[2px] font-mono text-xs font-bold text-[#101a2c]">/</kbd> di header untuk langsung mencari perangkat.
        </div>
    @endif

</div>
@endsection
