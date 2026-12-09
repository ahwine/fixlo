@extends('layouts.public')

@section('title', 'Service Center - Fixlo')

@push('head')
    @vite(['resources/css/service-center-map.css', 'resources/js/service-center-map.js'])
@endpush

@section('content')

<!-- Pita Header & Filter Full-Width (0px Sharp) -->
<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 py-8 sm:py-9">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-3 flex flex-wrap items-center gap-1.5 font-semibold">
                    <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <span>Service Center</span>
                </nav>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight leading-tight">
                    Temukan service center resmi
                </h1>
                <p class="mt-1.5 text-sm sm:text-[15px] text-[#4b5668]">
                    Direktori pusat servis resmi dan authorized berdasarkan kota, merek, dan jarak terdekat.
                </p>
            </div>

            <button
                type="button"
                id="btn-use-location"
                class="px-4 py-2.5 min-h-[44px] inline-flex items-center gap-2 rounded-[3px] bg-[#101a2c] hover:bg-slate-800 text-white text-xs sm:text-[13px] font-extrabold transition-colors self-start"
            >
                <svg class="w-4 h-4 text-[#ffad20]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>{{ $hasUserCoords ? 'Perbarui lokasi saya' : 'Urutkan dari lokasi saya' }}</span>
            </button>
        </div>

        <form id="sc-filter-form" action="{{ route('service-centers.index') }}" method="GET" class="mt-5 flex flex-wrap gap-2.5">
            <input type="hidden" name="lat" id="input-lat" value="{{ request('lat') }}">
            <input type="hidden" name="lng" id="input-lng" value="{{ request('lng') }}">

            <div class="flex-1 min-w-[220px]">
                <label for="sc-q" class="sr-only">Kota atau nama pusat servis</label>
                <input
                    id="sc-q"
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Kota atau nama pusat servis"
                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-[3px] bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                >
            </div>

            <div>
                <label for="sc-brand" class="sr-only">Pilih merek</label>
                <select id="sc-brand" name="brand" class="pl-3.5 pr-10 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-[3px] bg-white text-sm text-[#101a2c]">
                    <option value="">Semua merek</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ (string) request('brand') === (string) $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="sc-type" class="sr-only">Pilih jenis layanan</label>
                <select id="sc-type" name="type" class="pl-3.5 pr-10 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-[3px] bg-white text-sm text-[#101a2c]">
                    <option value="">Semua jenis</option>
                    <option value="official" {{ request('type') === 'official' ? 'selected' : '' }}>Resmi (Official)</option>
                    <option value="authorized" {{ request('type') === 'authorized' ? 'selected' : '' }}>Authorized</option>
                </select>
            </div>

            <button type="submit" class="px-6 py-2.5 min-h-[44px] rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
                Cari
            </button>
        </form>
    </div>
</div>

<!-- Workspace Lebar 1440px: Daftar Kiri Interaktif + Peta Vektor mapcn Light Mode Kanan -->
<div class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 py-8">

    <div id="geo-status" class="hidden mb-4 rounded-[3px] p-3.5 text-sm font-semibold"></div>

    <div class="grid grid-cols-1 lg:grid-cols-[420px_1fr] gap-5 items-start">

        <!-- Kolom Kiri: Daftar Service Center (Klik Kartu untuk Pindah Lokasi Peta) -->
        <div class="border border-[#dfe4ec] rounded-[3px] overflow-y-auto max-h-[420px] lg:h-[580px] lg:max-h-none bg-white divide-y divide-[#dfe4ec]" id="sc-results-list">
            @forelse($centers as $index => $center)
                @php
                    $distance = $center->getAttribute('distance_km');
                    $hoursText = $serviceCenterService->formatOpeningHours($center->opening_hours);
                    $hasCoords = $center->latitude !== null && $center->longitude !== null;
                    $directions = $serviceCenterService->directionsUrl(
                        $hasCoords ? (float) $center->latitude : null,
                        $hasCoords ? (float) $center->longitude : null,
                        $center->name . ' ' . $center->address . ' ' . $center->city
                    );
                @endphp
                <article
                    data-center-id="{{ $center->id }}"
                    data-center-label="{{ $center->name }} · {{ $center->city }}"
                    data-has-coords="{{ $hasCoords ? '1' : '0' }}"
                    data-lat="{{ $center->latitude }}"
                    data-lng="{{ $center->longitude }}"
                    class="js-result-row p-5 border-l-[3px] transition-colors {{ $hasCoords ? 'cursor-pointer' : '' }} {{ $index === 0 ? 'bg-[#fff8eb] border-l-[#ffad20]' : 'border-l-transparent hover:bg-[#f8fafc]' }}"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <div class="flex flex-wrap items-center gap-1.5">
                            @if($center->type === 'official')
                                <span class="inline-block bg-[#fff3db] border border-[#f2d291] text-[#7c4a00] text-[11px] font-extrabold px-2 py-0.5 rounded-[2px]">Resmi</span>
                            @else
                                <span class="inline-block bg-[#f1f4f8] border border-[#dfe4ec] text-[#3e4a5c] text-[11px] font-extrabold px-2 py-0.5 rounded-[2px]">Authorized</span>
                            @endif
                            @if($center->brand)
                                <span class="inline-block bg-[#f1f4f8] border border-[#dfe4ec] text-[#3e4a5c] text-[11px] font-extrabold px-2 py-0.5 rounded-[2px]">{{ $center->brand->name }}</span>
                            @endif
                        </div>

                        @if($distance !== null)
                            <span class="text-xs font-extrabold text-emerald-900 bg-emerald-50 px-2 py-0.5 rounded-[2px] border border-emerald-300">
                                {{ number_format((float) $distance, 1) }} km
                            </span>
                        @endif
                    </div>

                    <h2 class="text-base font-extrabold text-[#101a2c] leading-snug">
                        {{ $center->name }}
                    </h2>

                    <p class="mt-1 text-xs sm:text-[13px] text-[#4b5668] leading-relaxed">
                        {{ $center->address }}, {{ $center->city }}{{ $center->province ? ', ' . $center->province : '' }}
                    </p>

                    <p class="mt-1 text-xs text-[#4b5668]">{{ $hoursText }}</p>

                    <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-[13px] font-extrabold">
                        @if($hasCoords)
                            <button
                                type="button"
                                class="js-focus-marker text-[#245cd7] hover:underline py-1.5"
                                data-lat="{{ $center->latitude }}"
                                data-lng="{{ $center->longitude }}"
                                data-id="{{ $center->id }}"
                                data-label="{{ $center->name }} · {{ $center->city }}"
                                aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                            >
                                Fokus pada peta
                            </button>
                        @endif
                        <a href="{{ $directions }}" target="_blank" rel="noopener noreferrer" class="text-[#245cd7] hover:underline py-1.5">
                            Petunjuk arah
                        </a>
                        @if($center->phone)
                            <a href="tel:{{ $center->phone }}" class="text-[#101a2c] hover:underline py-1.5">
                                {{ $center->phone }}
                            </a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="p-8 text-center space-y-2">
                    <h2 class="text-sm font-extrabold text-[#101a2c]">Tidak ada lokasi yang cocok</h2>
                    <p class="text-xs text-[#4b5668]">Ubah kata kunci kota atau reset filter merek.</p>
                    <a href="{{ route('service-centers.index') }}" class="inline-block text-xs font-extrabold text-[#245cd7] hover:underline py-1">Reset filter</a>
                </div>
            @endforelse
        </div>

        <!-- Kolom Kanan: Peta Vektor mapcn (Light Mode + Fixlo Custom Controls) -->
        <div
            id="service-center-map-shell"
            class="relative rounded-[3px] overflow-hidden border border-[#dfe4ec] bg-[#f8fafc] h-[380px] lg:h-[580px]"
        >
            <div
                id="service-center-map"
                data-worker-url="{{ asset('vendor/maplibre/maplibre-gl-worker.js') }}"
                class="fixlo-mapcn-canvas w-full h-full"
                role="region"
                aria-label="Peta interaktif lokasi service center"
            ></div>

            <!-- Indikator Muat Peta (R-27 Loading State) -->
            <div
                id="mapcn-loading-overlay"
                class="absolute inset-0 z-10 bg-[#f8fafc] flex items-center justify-center text-sm font-semibold text-[#4b5668] transition-opacity duration-150"
            >
                Memuat peta lokasi service center...
            </div>

            <!-- Kontrol Peta Kustom mapcn (Light Mode, 44x44px Tap Targets) -->
            <div class="absolute top-3.5 right-3.5 z-20 flex flex-col gap-2">
                <div class="bg-white/95 border border-[#cfd6e0] rounded-[3px] shadow-sm overflow-hidden flex flex-col divide-y divide-[#e2e7ef]">
                    <button
                        type="button"
                        id="mapcn-zoom-in"
                        aria-label="Perbesar peta"
                        title="Perbesar peta"
                        class="w-11 h-11 inline-flex items-center justify-center text-[#101a2c] hover:bg-[#f4f6f9] active:bg-[#e8ecf2] transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2.2" d="M12 5v14M5 12h14" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        id="mapcn-zoom-out"
                        aria-label="Perkecil peta"
                        title="Perkecil peta"
                        class="w-11 h-11 inline-flex items-center justify-center text-[#101a2c] hover:bg-[#f4f6f9] active:bg-[#e8ecf2] transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2.2" d="M5 12h14" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        id="mapcn-reset-bounds"
                        aria-label="Tampilkan semua lokasi"
                        title="Tampilkan semua lokasi"
                        class="w-11 h-11 inline-flex items-center justify-center text-[#101a2c] hover:bg-[#f4f6f9] active:bg-[#e8ecf2] transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" />
                        </svg>
                    </button>
                </div>

                <div class="bg-white/95 border border-[#cfd6e0] rounded-[3px] shadow-sm overflow-hidden flex flex-col divide-y divide-[#e2e7ef]">
                    <button
                        type="button"
                        id="mapcn-locate-me"
                        aria-label="Gunakan lokasi saya"
                        title="Gunakan lokasi saya"
                        class="w-11 h-11 inline-flex items-center justify-center text-[#101a2c] hover:bg-[#f4f6f9] active:bg-[#e8ecf2] transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <circle cx="12" cy="12" r="3" stroke-width="2" />
                            <circle cx="12" cy="12" r="7" stroke-width="1.9" />
                            <path stroke-linecap="square" stroke-width="2" d="M12 2v3M12 19v3M2 12h3M19 12h3" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        id="mapcn-fullscreen"
                        aria-label="Layar penuh peta"
                        title="Layar penuh peta"
                        class="w-11 h-11 inline-flex items-center justify-center text-[#101a2c] hover:bg-[#f4f6f9] active:bg-[#e8ecf2] transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" />
                        </svg>
                    </button>
                </div>
            </div>

            @if($centers->isNotEmpty())
                <div class="pointer-events-none absolute bottom-3.5 left-3.5 right-16 z-20 flex">
                    <div class="inline-flex items-center gap-2 bg-white/95 border border-[#cfd6e0] px-3.5 py-2 rounded-[3px] text-xs font-extrabold text-[#101a2c] shadow-sm max-w-full">
                        <span class="w-2 h-2 bg-[#ffad20] border border-[#101a2c] flex-shrink-0" aria-hidden="true"></span>
                        <span id="map-active-note" class="truncate">{{ $centers->first()->name }} · {{ $centers->first()->city }}</span>
                    </div>
                </div>
            @endif
        </div>

    </div>

    @if($centers->hasPages())
        <div class="mt-6">
            {{ $centers->links() }}
        </div>
    @endif

</div>

<script id="sc-map-markers-data" type="application/json">@json($mapMarkers)</script>
@endsection
