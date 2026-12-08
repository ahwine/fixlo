@extends('layouts.public')

@section('title', 'Temukan Service Center Resmi - Fixlo')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
@endpush

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-8">

    <div class="pt-10 sm:pt-12 pb-7 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="text-[13px] text-[#556070] mb-5 flex flex-wrap items-center gap-1.5">
                <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
                <span aria-hidden="true">/</span>
                <span>Service Center</span>
            </nav>
            <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
                Temukan service center resmi
            </h1>
            <p class="mt-2 text-sm sm:text-[15px] text-[#556070]">
                Cari berdasarkan merek dan lokasi pusat servis resmi atau authorized.
            </p>
        </div>

        <button
            type="button"
            id="btn-use-location"
            class="px-4 py-2.5 min-h-[44px] inline-flex items-center gap-2 rounded-lg bg-[#101a2c] hover:bg-slate-800 text-white text-xs sm:text-[13px] font-bold transition-colors self-start"
        >
            <svg class="w-4 h-4 text-[#ffad20]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>{{ $hasUserCoords ? 'Perbarui lokasi saya' : 'Urutkan dari lokasi saya' }}</span>
        </button>
    </div>

    <div id="geo-status" class="hidden mb-4 rounded-xl p-3.5 text-sm font-medium"></div>

    <!-- Toolbar Filter -->
    <form id="sc-filter-form" action="{{ route('service-centers.index') }}" method="GET" class="flex flex-wrap gap-3 mb-6">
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
                class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#d8dee7] rounded-lg bg-white text-sm text-[#101a2c] placeholder-[#556070]"
            >
        </div>

        <div>
            <label for="sc-brand" class="sr-only">Pilih merek</label>
            <select id="sc-brand" name="brand" class="px-3.5 py-2.5 min-h-[44px] border border-[#d8dee7] rounded-lg bg-white text-sm text-[#101a2c]">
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
            <select id="sc-type" name="type" class="px-3.5 py-2.5 min-h-[44px] border border-[#d8dee7] rounded-lg bg-white text-sm text-[#101a2c]">
                <option value="">Semua jenis</option>
                <option value="official" {{ request('type') === 'official' ? 'selected' : '' }}>Resmi (Official)</option>
                <option value="authorized" {{ request('type') === 'authorized' ? 'selected' : '' }}>Authorized</option>
            </select>
        </div>

        <button type="submit" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-[#ffad20] hover:bg-[#f3a112] text-[#142033] font-bold text-sm transition-colors">
            Cari
        </button>
    </form>

    <!-- Split List + Peta -->
    <div class="grid grid-cols-1 lg:grid-cols-[390px_1fr] gap-5 items-start">

        <div class="border border-[#e4e8ee] rounded-xl overflow-y-auto max-h-[400px] lg:h-[550px] lg:max-h-none bg-white divide-y divide-[#e4e8ee]" id="sc-results-list">
            @forelse($centers as $index => $center)
                @php
                    $distance = $center->getAttribute('distance_km');
                    $hoursText = $serviceCenterService->formatOpeningHours($center->opening_hours);
                    $directions = $serviceCenterService->directionsUrl(
                        $center->latitude !== null ? (float) $center->latitude : null,
                        $center->longitude !== null ? (float) $center->longitude : null,
                        $center->name . ' ' . $center->address . ' ' . $center->city
                    );
                @endphp
                <article
                    data-center-id="{{ $center->id }}"
                    data-center-label="{{ $center->name }} · {{ $center->city }}"
                    class="js-result-row p-5 transition-colors {{ $index === 0 ? 'bg-[#fff6e6]' : 'hover:bg-[#f7f8fa]' }}"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <div class="flex flex-wrap items-center gap-1.5">
                            @if($center->type === 'official')
                                <span class="inline-block bg-[#fff0d4] text-[#885300] text-[11px] font-bold px-2 py-0.5 rounded-[5px]">Resmi</span>
                            @else
                                <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2 py-0.5 rounded-[5px]">Authorized</span>
                            @endif
                            @if($center->brand)
                                <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2 py-0.5 rounded-[5px]">{{ $center->brand->name }}</span>
                            @endif
                        </div>

                        @if($distance !== null)
                            <span class="text-xs font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                {{ number_format((float) $distance, 1) }} km
                            </span>
                        @endif
                    </div>

                    <h2 class="text-base font-bold text-[#101a2c]">
                        {{ $center->name }}
                    </h2>

                    <p class="mt-1 text-xs sm:text-[13px] text-[#556070] leading-relaxed">
                        {{ $center->address }}, {{ $center->city }}{{ $center->province ? ', ' . $center->province : '' }}
                    </p>

                    <p class="mt-1 text-xs text-[#556070]">{{ $hoursText }}</p>

                    <div class="mt-3 flex flex-wrap items-center gap-4 text-[13px] font-bold">
                        @if($center->latitude && $center->longitude)
                            <button
                                type="button"
                                class="js-focus-marker text-[#245cd7] hover:underline py-1"
                                data-lat="{{ $center->latitude }}"
                                data-lng="{{ $center->longitude }}"
                                data-id="{{ $center->id }}"
                                data-label="{{ $center->name }} · {{ $center->city }}"
                            >
                                Fokus pada peta
                            </button>
                        @endif
                        <a href="{{ $directions }}" target="_blank" rel="noopener noreferrer" class="text-[#245cd7] hover:underline py-1">
                            Petunjuk arah
                        </a>
                        @if($center->phone)
                            <a href="tel:{{ $center->phone }}" class="text-[#101a2c] hover:underline py-1">
                                {{ $center->phone }}
                            </a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="p-8 text-center space-y-2">
                    <h2 class="text-sm font-bold text-[#101a2c]">Tidak ada lokasi yang cocok</h2>
                    <p class="text-xs text-[#556070]">Ubah kata kunci kota atau reset filter merek.</p>
                    <a href="{{ route('service-centers.index') }}" class="inline-block text-xs font-bold text-[#245cd7] hover:underline">Reset filter</a>
                </div>
            @endforelse
        </div>

        <div class="relative rounded-xl overflow-hidden border border-[#e4e8ee] bg-[#e8efed] h-[360px] lg:h-[550px]">
            <div id="service-center-map" class="w-full h-full flex items-center justify-center text-sm text-[#556070]">
                Memuat peta lokasi service center...
            </div>
            @if($centers->isNotEmpty())
                <div id="map-active-note" class="pointer-events-none absolute bottom-3.5 left-3.5 z-[500] bg-white/95 border border-[#e4e8ee] px-3.5 py-2 rounded-lg text-xs font-bold text-[#101a2c] shadow-sm">
                    {{ $centers->first()->name }} · {{ $centers->first()->city }}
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
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const markersData = @json($mapMarkers);
    const mapEl = document.getElementById('service-center-map');
    const mapNote = document.getElementById('map-active-note');
    const geoBtn = document.getElementById('btn-use-location');
    const geoStatus = document.getElementById('geo-status');
    const filterForm = document.getElementById('sc-filter-form');
    const inputLat = document.getElementById('input-lat');
    const inputLng = document.getElementById('input-lng');

    function showGeoStatus(message, isError) {
        if (!geoStatus) return;
        geoStatus.textContent = message;
        geoStatus.className = isError
            ? 'mb-4 rounded-xl p-3.5 text-sm font-medium bg-[#fff8eb] border border-[#f5d491] text-[#6e4200]'
            : 'mb-4 rounded-xl p-3.5 text-sm font-medium bg-[#f2f5f8] border border-[#dce2e9] text-[#101a2c]';
    }

    function highlightRow(id, label) {
        document.querySelectorAll('.js-result-row').forEach(function (row) {
            const active = Number(row.getAttribute('data-center-id')) === Number(id);
            row.classList.toggle('bg-[#fff6e6]', active);
            row.classList.toggle('hover:bg-[#f7f8fa]', !active);
        });
        if (mapNote && label) {
            mapNote.textContent = label;
        }
    }

    if (geoBtn) {
        geoBtn.addEventListener('click', function () {
            if (!navigator.geolocation) {
                showGeoStatus('Browser ini tidak mendukung akses lokasi otomatis. Ketik nama kota secara manual.', true);
                return;
            }
            showGeoStatus('Meminta izin lokasi dari browser...', false);
            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    inputLat.value = pos.coords.latitude.toFixed(7);
                    inputLng.value = pos.coords.longitude.toFixed(7);
                    filterForm.submit();
                },
                function () {
                    showGeoStatus('Akses lokasi ditolak atau tidak tersedia. Ketik nama kota secara manual.', true);
                },
                { timeout: 8000 }
            );
        });
    }

    if (typeof L === 'undefined' || !mapEl) {
        if (mapEl) {
            mapEl.innerHTML = '<div class="p-6 text-center text-sm text-[#556070]">Peta interaktif tidak dapat dimuat. Gunakan daftar alamat dan tautan Petunjuk arah di sebelah kiri.</div>';
        }
        return;
    }

    const validMarkers = markersData.filter(m => m.latitude !== null && m.longitude !== null);
    const defaultLat = validMarkers.length > 0 ? validMarkers[0].latitude : -6.2087634;
    const defaultLng = validMarkers.length > 0 ? validMarkers[0].longitude : 106.8455990;

    mapEl.textContent = '';
    const map = L.map('service-center-map').setView([defaultLat, defaultLng], validMarkers.length > 0 ? 11 : 5);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const leafletMarkers = {};
    const bounds = [];

    validMarkers.forEach(function (item) {
        const distanceHtml = item.distance_km !== null
            ? `<div style="margin-top:4px;font-weight:700;color:#047857;">Jarak: ${item.distance_km} km</div>`
            : '';

        const popupHtml = `
            <div style="min-width:200px;font-family:sans-serif;font-size:12px;line-height:1.45;">
                <div style="font-weight:700;color:#245cd7;">${item.brand_name} · ${item.type_label}</div>
                <div style="font-weight:700;font-size:13px;margin-top:2px;color:#101a2c;">${item.name}</div>
                <div style="color:#556070;margin-top:4px;">${item.address}, ${item.city}</div>
                ${distanceHtml}
                <div style="margin-top:6px;">
                    <a href="${item.directions_url}" target="_blank" rel="noopener noreferrer" style="color:#245cd7;font-weight:700;">Petunjuk arah</a>
                </div>
            </div>
        `;

        const marker = L.marker([item.latitude, item.longitude]).addTo(map).bindPopup(popupHtml);
        marker.on('click', function () {
            highlightRow(item.id, item.name + ' · ' + item.city);
        });
        leafletMarkers[item.id] = marker;
        bounds.push([item.latitude, item.longitude]);
    });

    if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [30, 30] });
    }

    document.querySelectorAll('.js-focus-marker').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = Number(btn.getAttribute('data-id'));
            const lat = Number(btn.getAttribute('data-lat'));
            const lng = Number(btn.getAttribute('data-lng'));
            const label = btn.getAttribute('data-label');
            highlightRow(id, label);
            map.setView([lat, lng], 15);
            if (leafletMarkers[id]) {
                leafletMarkers[id].openPopup();
            }
            mapEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });
});
</script>
@endpush
