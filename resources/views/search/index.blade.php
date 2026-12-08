@extends('layouts.public')

@section('title', 'Cari di Fixlo' . ($query ? ': ' . $query : ''))

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-8">

    <div class="pt-10 sm:pt-12 pb-7">
        <nav aria-label="Breadcrumb" class="text-[13px] text-[#556070] mb-5 flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <span>Pencarian</span>
        </nav>
        <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
            Cari di Fixlo
        </h1>
        <p class="mt-2 text-sm sm:text-[15px] text-[#556070]">
            {{ $query !== '' ? 'Hasil pencarian untuk "' . $query . '"' : 'Cari perangkat, panduan perbaikan, peralatan, atau pusat servis.' }}
        </p>

        <form action="{{ route('search') }}" method="GET" role="search" class="mt-6 flex items-center p-1.5 bg-white border border-[#dce2e9] rounded-[10px] gap-1.5 max-w-[540px]">
            <label for="search-page-input" class="sr-only">Kata kunci pencarian</label>
            <input
                id="search-page-input"
                type="search"
                name="q"
                value="{{ $query }}"
                placeholder="Cari model, gejala, atau panduan..."
                class="min-w-0 flex-1 border-0 px-3 py-2.5 text-sm sm:text-[15px] text-[#101a2c] placeholder-[#556070] bg-white focus:ring-0"
            >
            <button type="submit" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-[#ffad20] hover:bg-[#f3a112] text-[#142033] font-bold text-sm transition-colors">
                Cari
            </button>
        </form>
    </div>

    @if($query !== '')
        <div class="space-y-10 pt-2">

            <!-- Perangkat -->
            <section class="space-y-4">
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight">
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
                            <a href="{{ $deviceUrl }}" class="border border-[#e4e8ee] hover:border-[#cdd5df] rounded-xl p-4 bg-white block group transition-colors">
                                <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2 py-0.5 rounded-[5px]">
                                    {{ $device->brand?->name ?? 'Perangkat' }}
                                </span>
                                <h3 class="mt-2 font-bold text-[#101a2c] group-hover:text-[#245cd7]">{{ $device->name }}</h3>
                                <p class="text-xs text-[#556070] mt-1">Model {{ $device->model_number ?? '-' }}</p>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-[#556070]">Tidak ada perangkat yang cocok.</p>
                @endif
            </section>

            <!-- Panduan -->
            <section class="space-y-4">
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight">
                    Panduan ({{ $guides->count() }})
                </h2>
                @if($guides->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($guides as $guide)
                            @include('partials.guide-card', ['guide' => $guide, 'variant' => $loop->index, 'showSummary' => true])
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-[#556070]">Tidak ada panduan perbaikan yang cocok.</p>
                @endif
            </section>

            <!-- Cek Gejala -->
            @if($flows->isNotEmpty())
                <section class="space-y-3">
                    <h2 class="text-xl font-extrabold text-[#101a2c] tracking-tight">
                        Pemeriksaan gejala ({{ $flows->count() }})
                    </h2>
                    <div class="border-t border-[#e4e8ee]">
                        @foreach($flows as $flow)
                            <div class="py-4 border-b border-[#e4e8ee] flex items-center justify-between gap-4">
                                <div>
                                    <h3 class="font-bold text-[#101a2c] text-sm sm:text-base">{{ $flow->name }}</h3>
                                    @if($flow->description)
                                        <p class="text-xs sm:text-sm text-[#556070] mt-0.5">{{ $flow->description }}</p>
                                    @endif
                                </div>
                                <a href="{{ route('troubleshoot.flow', ['flow_slug' => $flow->slug, 'restart' => 1]) }}" class="px-3.5 py-2 min-h-[44px] inline-flex items-center rounded-lg border border-[#cdd5df] text-xs font-bold text-[#101a2c] hover:bg-[#f5f7fa] flex-shrink-0">
                                    Mulai
                                </a>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Peralatan & Service Center -->
            @if($tools->isNotEmpty() || $parts->isNotEmpty() || $centers->isNotEmpty())
                <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @if($tools->isNotEmpty())
                        <div class="bg-[#f5f7fa] rounded-xl p-5 space-y-2">
                            <h2 class="text-sm font-bold text-[#101a2c]">Peralatan terkait</h2>
                            <ul class="space-y-1.5 text-[13px]">
                                @foreach($tools as $tool)
                                    <li>
                                        <a href="{{ route('essentials.show', $tool->slug) }}" class="font-semibold text-[#245cd7] hover:underline">{{ $tool->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if($parts->isNotEmpty())
                        <div class="bg-[#f5f7fa] rounded-xl p-5 space-y-2">
                            <h2 class="text-sm font-bold text-[#101a2c]">Suku cadang terkait</h2>
                            <ul class="space-y-1.5 text-[13px] text-[#101a2c]">
                                @foreach($parts as $part)
                                    <li class="font-medium">{{ $part->name }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if($centers->isNotEmpty())
                        <div class="bg-[#f5f7fa] rounded-xl p-5 space-y-2">
                            <h2 class="text-sm font-bold text-[#101a2c]">Service center</h2>
                            <ul class="space-y-2 text-xs">
                                @foreach($centers as $center)
                                    <li>
                                        <a href="{{ route('service-centers.index', ['q' => $center->city]) }}" class="font-bold text-[#245cd7] hover:underline">{{ $center->name }}</a>
                                        <span class="block text-[#556070]">{{ $center->city }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </section>
            @endif

            <div class="pt-2 text-sm flex flex-wrap items-center gap-3">
                <a href="{{ route('troubleshoot.index') }}" class="font-bold text-[#245cd7] hover:underline">Coba cek gejala</a>
                <span aria-hidden="true" class="text-[#556070]">·</span>
                <a href="{{ route('guides.index') }}" class="font-bold text-[#245cd7] hover:underline">Telusuri perangkat</a>
            </div>

        </div>
    @endif

</div>
@endsection
