@extends('layouts.public')

@section('title', 'Cari Service Center Resmi - Fixlo')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Cari Service Center Resmi
            </h1>
            <p class="mt-2 text-slate-700 text-sm sm:text-base">
                Temukan pusat servis resmi dan authorized berdasarkan merek, kota, atau jarak terdekat dari lokasimu.
            </p>
        </div>

        <button
            type="button"
            id="btn-use-location"
            class="inline-flex items-center gap-2 px-4 py-2.5 min-h-[44px] rounded-lg bg-[#0c1527] hover:bg-slate-800 text-white text-xs sm:text-sm font-bold transition-colors self-start"
        >
            <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>{{ $hasUserCoords ? 'Perbarui Lokasi Saya' : 'Urutkan dari Lokasi Saya' }}</span>
        </button>
    </div>

    <div id="geo-status" class="hidden rounded-xl p-3.5 text-sm font-medium"></div>

    <!-- Filter Bar -->
    <form id="sc-filter-form" action="{{ route('service-centers.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 bg-white p-4 rounded-2xl border border-slate-200 items-center">
        <input type="hidden" name="lat" id="input-lat" value="{{ request('lat') }}">
        <input type="hidden" name="lng" id="input-lng" value="{{ request('lng') }}">

        <div class="sm:col-span-4">
            <label for="sc-q" class="sr-only">Kota atau alamat</label>
            <input
                id="sc-q"
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Kota, provinsi, atau nama tempat"
                class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 placeholder-slate-500 bg-white"
            >
        </div>

        <div class="sm:col-span-3">
            <label for="sc-brand" class="sr-only">Pilih merek</label>
            <select id="sc-brand" name="brand" class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 text-slate-800 bg-white">
                <option value="">Semua merek</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ (string) request('brand') === (string) $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-3">
            <label for="sc-type" class="sr-only">Pilih jenis layanan</label>
            <select id="sc-type" name="type" class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 text-slate-800 bg-white">
                <option value="">Semua jenis</option>
                <option value="official" {{ request('type') === 'official' ? 'selected' : '' }}>Resmi (Official)</option>
                <option value="authorized" {{ request('type') === 'authorized' ? 'selected' : '' }}>Authorized</option>
            </select>
        </div>

        <div class="sm:col-span-2">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 min-h-[44px] px-6 rounded-lg text-sm transition-colors">
                Cari
            </button>
        </div>
    </form>

    <!-- Konten 2 Kolom: Peta Kiri/Atas (Mobile-first) & Daftar Kanan/Bawah -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Peta Lokasi Interaktif (tampil dahulu di mobile sesuai DESIGN-SYSTEM.md) -->
        <div class="lg:col-span-7 lg:order-2 lg:sticky lg:top-24">
            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
                <div id="service-center-map" class="w-full h-[360px] sm:h-[480px] lg:h-[560px] bg-slate-100 flex items-center justify-center text-sm text-slate-600">
                    Memuat peta lokasi service center...
                </div>
            </div>
        </div>

        <!-- Daftar Kartu Service Center -->
        <div class="lg:col-span-5 lg:order-1 space-y-4">
            @forelse($centers as $center)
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
                    class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 space-y-2.5 hover:border-blue-400 transition-colors"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            @if($center->type === 'official')
                                <span class="bg-blue-100 text-blue-900 text-xs font-bold px-2.5 py-0.5 rounded">Resmi</span>
                            @else
                                <span class="bg-slate-100 text-slate-800 text-xs font-bold px-2.5 py-0.5 rounded">Authorized</span>
                            @endif
                            <span class="text-xs font-bold text-slate-700">{{ $center->brand?->name }}</span>
                        </div>
                        @if($distance !== null)
                            <span class="text-xs font-bold text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded border border-emerald-200">
                                {{ number_format((float) $distance, 1) }} km
                            </span>
                        @endif
                    </div>

                    <h2 class="text-base font-bold text-slate-900">{{ $center->name }}</h2>

                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                        {{ $center->address }}, {{ $center->city }}{{ $center->province ? ', ' . $center->province : '' }}
                    </p>

                    @if($center->supported_services)
                        <p class="text-xs font-medium text-slate-700 bg-slate-50 border border-slate-200/80 rounded-lg px-2.5 py-1.5">
                            Layanan: {{ $center->supported_services }}
                        </p>
                    @endif

                    <p class="text-xs text-slate-600">{{ $hoursText }}</p>

                    @if($center->verification_source)
                        <p class="text-[11px] text-slate-600">
                            Sumber verifikasi: {{ $center->verification_source }}
                            @if($center->verified_at)
                                ({{ $center->verified_at->translatedFormat('d M Y') }})
                            @endif
                        </p>
                    @endif

                    <div class="flex flex-wrap items-center gap-4 pt-2 text-xs font-bold text-blue-700">
                        @if($center->phone)
                            <a href="tel:{{ $center->phone }}" class="hover:underline py-1">Telepon: {{ $center->phone }}</a>
                        @endif
                        <a href="{{ $directions }}" target="_blank" rel="noopener noreferrer" class="hover:underline py-1">Petunjuk arah</a>
                        @if($center->latitude && $center->longitude)
                            <button type="button" class="js-focus-marker hover:underline text-slate-800 py-1" data-lat="{{ $center->latitude }}" data-lng="{{ $center->longitude }}" data-id="{{ $center->id }}">
                                Fokus di peta
                            </button>
                        @endif
                    </div>
                </article>
            @empty
                <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center space-y-2">
                    <h2 class="text-base font-bold text-slate-900">Service center tidak ditemukan</h2>
                    <p class="text-sm text-slate-600">Belum ada lokasi service center yang cocok dengan pencarianmu.</p>
                    <a href="{{ route('service-centers.index') }}" class="inline-block text-xs font-bold text-blue-700 hover:underline">Reset filter</a>
                </div>
            @endforelse

            @if($centers->hasPages())
                <div class="pt-4">
                    {{ $centers->links() }}
                </div>
            @endif
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const markersData = @json($mapMarkers);
    const mapEl = document.getElementById('service-center-map');
    const geoBtn = document.getElementById('btn-use-location');
    const geoStatus = document.getElementById('geo-status');
    const filterForm = document.getElementById('sc-filter-form');
    const inputLat = document.getElementById('input-lat');
    const inputLng = document.getElementById('input-lng');

    function showGeoStatus(message, isError) {
        if (!geoStatus) return;
        geoStatus.textContent = message;
        geoStatus.className = isError
            ? 'rounded-xl p-3.5 text-sm font-medium bg-amber-50 border border-amber-200 text-amber-900'
            : 'rounded-xl p-3.5 text-sm font-medium bg-blue-50 border border-blue-200 text-blue-900';
    }

    if (geoBtn) {
        geoBtn.addEventListener('click', function () {
            if (!navigator.geolocation) {
                showGeoStatus('Browser ini tidak mendukung akses lokasi otomatis. Gunakan pencarian nama kota di bawah.', true);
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
                    showGeoStatus('Akses lokasi ditolak atau tidak tersedia. Silakan ketik nama kota atau alamat secara manual.', true);
                },
                { timeout: 8000 }
            );
        });
    }

    if (typeof L === 'undefined' || !mapEl) {
        if (mapEl) {
            mapEl.innerHTML = '<div class="p-6 text-center text-sm text-slate-600">Peta interaktif tidak dapat dimuat (periksa koneksi internet). Gunakan daftar alamat dan tombol Petunjuk arah di samping.</div>';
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
                <div style="font-weight:700;color:#1d4ed8;">${item.brand_name} - ${item.type_label}</div>
                <div style="font-weight:700;font-size:13px;margin-top:2px;color:#0f172a;">${item.name}</div>
                <div style="color:#475569;margin-top:4px;">${item.address}, ${item.city}</div>
                ${distanceHtml}
                <div style="margin-top:6px;">
                    <a href="${item.directions_url}" target="_blank" rel="noopener noreferrer" style="color:#2563eb;font-weight:700;">Petunjuk arah &rarr;</a>
                </div>
            </div>
        `;

        const marker = L.marker([item.latitude, item.longitude]).addTo(map).bindPopup(popupHtml);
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
