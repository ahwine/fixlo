import {
    AttributionControl,
    LngLatBounds,
    MapLibreMap,
    Marker,
    Popup,
    setWorkerUrl,
} from 'maplibre-gl';

/**
 * Fixlo x mapcn (Light Mode) Configuration & Ricing Preset
 * Built on MapLibre GL + CARTO Positron Light GL Vector Basemap (mapcn architecture)
 */
const MAPCN_FIXLO_LIGHT_CONFIG = {
    styleUrl: 'https://basemaps.cartocdn.com/gl/positron-gl-style/style.json',
    fallbackRasterStyle: {
        version: 8,
        sources: {
            'carto-light': {
                type: 'raster',
                tiles: [
                    'https://a.basemaps.cartocdn.com/light_all/{z}/{x}/{y}@2x.png',
                    'https://b.basemaps.cartocdn.com/light_all/{z}/{x}/{y}@2x.png',
                    'https://c.basemaps.cartocdn.com/light_all/{z}/{x}/{y}@2x.png',
                ],
                tileSize: 256,
                attribution: '&copy; <a href="https://carto.com/attributions" target="_blank" rel="noopener noreferrer">CARTO</a> &copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>',
            },
        },
        layers: [
            {
                id: 'carto-light-tiles',
                type: 'raster',
                source: 'carto-light',
                minzoom: 0,
                maxzoom: 20,
            },
        ],
    },
    defaultCenter: [106.845599, -6.2087634], // [lng, lat] Jakarta fallback
    defaultZoom: 15,
    emptyZoom: 5,
    focusZoom: 15.5,
    focusPadding: { top: 64, bottom: 16, left: 0, right: 0 },
    flySpeed: 1.45,
    flyCurve: 1.25,
    boundsPadding: { top: 64, bottom: 64, left: 64, right: 64 },
    ricingPalette: {
        background: '#f8fafc',
        water: '#dbe8f6',
        waterway: '#c7dbf2',
        park: '#e7f1eb',
        buildingFill: '#edf1f7',
        buildingOutline: '#dde4ee',
    },
};

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function sanitizeTel(phone) {
    return String(phone ?? '').replace(/[^0-9+()-]/g, '');
}

function isWebGLSupported() {
    try {
        const canvas = document.createElement('canvas');
        return Boolean(
            window.WebGLRenderingContext
            && (canvas.getContext('webgl2') || canvas.getContext('webgl') || canvas.getContext('experimental-webgl'))
        );
    } catch {
        return false;
    }
}

function prefersReducedMotion() {
    return typeof window !== 'undefined'
        && window.matchMedia
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

/**
 * Rices CARTO Positron Light vector layers to harmonize with Fixlo's light industrial palette.
 */
function applyMapcnLightRicing(map) {
    const style = map.getStyle();
    if (!style || !Array.isArray(style.layers)) {
        return;
    }

    const palette = MAPCN_FIXLO_LIGHT_CONFIG.ricingPalette;

    style.layers.forEach((layer) => {
        const id = layer.id.toLowerCase();
        try {
            if (layer.type === 'background') {
                map.setPaintProperty(layer.id, 'background-color', palette.background);
            } else if (layer.type === 'fill' && id === 'water') {
                map.setPaintProperty(layer.id, 'fill-color', palette.water);
            } else if (layer.type === 'line' && id.includes('waterway')) {
                map.setPaintProperty(layer.id, 'line-color', palette.waterway);
            } else if (layer.type === 'fill' && (id.includes('park') || id.includes('green') || id.includes('wood'))) {
                map.setPaintProperty(layer.id, 'fill-color', palette.park);
            } else if (layer.type === 'fill' && id.includes('building')) {
                map.setPaintProperty(layer.id, 'fill-color', palette.buildingFill);
                if (map.getPaintProperty(layer.id, 'fill-outline-color') !== undefined) {
                    map.setPaintProperty(layer.id, 'fill-outline-color', palette.buildingOutline);
                }
            }
        } catch {
            // Skip layers whose paint properties use incompatible expressions
        }
    });
}

function buildPopupHtml(item) {
    const isOfficial = item.type === 'official';
    const typeBadgeClass = isOfficial
        ? 'background:#fff3db;border:1px solid #f2d291;color:#7c4a00;'
        : 'background:#f1f4f8;border:1px solid #dfe4ec;color:#3e4a5c;';
    const typeShort = isOfficial ? 'Resmi' : 'Authorized';

    const distanceBadge = item.distance_km !== null && item.distance_km !== undefined
        ? `<span style="display:inline-block;background:#ecfdf5;border:1px solid #6ee7b7;color:#064e3b;font-size:10.5px;font-weight:800;padding:1px 6px;border-radius:2px;">${escapeHtml(item.distance_km)} km</span>`
        : '';

    const phoneHtml = item.phone
        ? `<a href="tel:${escapeHtml(sanitizeTel(item.phone))}" style="color:#101a2c;font-size:12px;font-weight:800;text-decoration:none;">${escapeHtml(item.phone)}</a>`
        : '';

    const safeDirections = typeof item.directions_url === 'string' && item.directions_url.startsWith('https://')
        ? escapeHtml(item.directions_url)
        : '#';

    return `
        <div style="min-width:235px;max-width:285px;padding:14px 15px;">
            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:5px;padding-right:22px;margin-bottom:7px;">
                <span style="display:inline-block;${typeBadgeClass}font-size:10.5px;font-weight:800;padding:1px 6px;border-radius:2px;">${escapeHtml(typeShort)}</span>
                <span style="display:inline-block;background:#f1f4f8;border:1px solid #dfe4ec;color:#3e4a5c;font-size:10.5px;font-weight:800;padding:1px 6px;border-radius:2px;">${escapeHtml(item.brand_name)}</span>
                ${distanceBadge}
            </div>
            <div style="font-weight:800;font-size:13.5px;line-height:1.35;color:#101a2c;">
                ${escapeHtml(item.name)}
            </div>
            <div style="color:#4b5668;font-size:12px;line-height:1.45;margin-top:4px;">
                ${escapeHtml(item.address)}, ${escapeHtml(item.city)}
            </div>
            <div style="color:#4b5668;font-size:11.5px;margin-top:4px;">
                ${escapeHtml(item.opening_hours)}
            </div>
            <div style="margin-top:10px;padding-top:9px;border-top:1px solid #e8ecf2;display:flex;align-items:center;justify-content:space-between;gap:10px;">
                <a href="${safeDirections}" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;justify-content:center;padding:5px 10px;background:#101a2c;color:#ffffff;font-size:11.5px;font-weight:800;border-radius:2px;text-decoration:none;">
                    Petunjuk arah
                </a>
                ${phoneHtml}
            </div>
        </div>
    `;
}

function createMarkerElement(item) {
    const host = document.createElement('div');
    host.className = 'mapcn-marker-host';
    host.dataset.markerId = String(item.id);

    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'mapcn-marker-wrap';
    btn.setAttribute('aria-label', `Fokus lokasi ${item.name} (${item.city})`);

    const label = document.createElement('span');
    label.className = 'mapcn-marker-label';
    label.textContent = item.brand_name || item.city;

    const pin = document.createElement('span');
    pin.className = 'mapcn-marker-pin';
    pin.setAttribute('aria-hidden', 'true');
    pin.innerHTML = `
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square" stroke-linejoin="miter">
            <path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L4 17l3 3 5.3-5.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2-2 2.6-2.6Z"/>
        </svg>
    `;

    btn.appendChild(label);
    btn.appendChild(pin);
    host.appendChild(btn);
    return { host, btn };
}

document.addEventListener('DOMContentLoaded', () => {
    const mapShell = document.getElementById('service-center-map-shell');
    const mapEl = document.getElementById('service-center-map');
    const loadingEl = document.getElementById('mapcn-loading-overlay');
    const mapNote = document.getElementById('map-active-note');
    const dataScript = document.getElementById('sc-map-markers-data');

    const geoBtn = document.getElementById('btn-use-location');
    const geoStatus = document.getElementById('geo-status');
    const filterForm = document.getElementById('sc-filter-form');
    const inputLat = document.getElementById('input-lat');
    const inputLng = document.getElementById('input-lng');

    function showGeoStatus(message, isError) {
        if (typeof window.fixloToast === 'function') {
            window.fixloToast({
                type: isError ? 'warning' : 'info',
                title: isError ? 'Lokasi Tidak Tersedia' : 'Mencari Lokasi',
                message,
            });
        }
        if (!geoStatus) return;
        geoStatus.textContent = message;
        geoStatus.className = isError
            ? 'mb-4 rounded-none p-3.5 text-sm font-semibold bg-[#fff8eb] border-l-4 border-[#ffad20] border-y border-r border-[#e5c174] text-[#6e4200]'
            : 'mb-4 rounded-none p-3.5 text-sm font-semibold bg-[#f4f6f9] border-l-4 border-[#11161d] border-y border-r border-[#cfd6e0] text-[#101a2c]';
    }

    function requestUserGeolocation() {
        if (!navigator.geolocation) {
            showGeoStatus('Browser ini tidak mendukung akses lokasi otomatis. Ketik nama kota secara manual.', true);
            return;
        }
        showGeoStatus('Meminta izin lokasi dari browser...', false);
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                if (inputLat && inputLng && filterForm) {
                    inputLat.value = pos.coords.latitude.toFixed(7);
                    inputLng.value = pos.coords.longitude.toFixed(7);
                    filterForm.submit();
                }
            },
            () => {
                showGeoStatus('Akses lokasi ditolak atau tidak tersedia. Ketik nama kota secara manual.', true);
            },
            { timeout: 8000 }
        );
    }

    if (geoBtn) {
        geoBtn.addEventListener('click', requestUserGeolocation);
    }

    if (!mapEl) {
        return;
    }

    let markersData = [];
    if (dataScript && dataScript.textContent) {
        try {
            markersData = JSON.parse(dataScript.textContent);
        } catch {
            markersData = [];
        }
    }

    if (!isWebGLSupported()) {
        if (loadingEl) loadingEl.remove();
        mapEl.innerHTML = '<div class="p-6 text-center text-sm text-[#4b5668]">Browser atau perangkat ini belum mengaktifkan WebGL untuk peta vektor interaktif. Gunakan daftar alamat dan tautan Petunjuk arah di sebelah kiri.</div>';
        return;
    }

    const validMarkers = markersData.filter(
        (m) => m.latitude !== null && m.longitude !== null && !Number.isNaN(Number(m.latitude)) && !Number.isNaN(Number(m.longitude))
    );

    const firstRowEl = document.querySelector('.js-result-row[data-center-id]');
    const initialActiveId = firstRowEl
        ? Number(firstRowEl.getAttribute('data-center-id'))
        : (validMarkers[0]?.id ?? null);

    const initialTarget = validMarkers.find((m) => Number(m.id) === Number(initialActiveId)) || validMarkers[0];
    const startCenter = initialTarget
        ? [Number(initialTarget.longitude), Number(initialTarget.latitude)]
        : MAPCN_FIXLO_LIGHT_CONFIG.defaultCenter;

    mapEl.textContent = '';

    const workerAttr = mapEl.getAttribute('data-worker-url') || '/vendor/maplibre/maplibre-gl-worker.js';
    setWorkerUrl(new URL(workerAttr, window.location.href).href);

    let loadingDismissed = false;
    function dismissLoadingOverlay() {
        if (loadingDismissed || !loadingEl) {
            return;
        }
        loadingDismissed = true;
        loadingEl.classList.add('opacity-0', 'pointer-events-none');
        setTimeout(() => {
            if (loadingEl && loadingEl.parentNode) {
                loadingEl.remove();
            }
        }, 180);
    }

    let map;
    try {
        map = new MapLibreMap({
            container: mapEl,
            style: MAPCN_FIXLO_LIGHT_CONFIG.styleUrl,
            center: startCenter,
            zoom: validMarkers.length > 0 ? MAPCN_FIXLO_LIGHT_CONFIG.defaultZoom : MAPCN_FIXLO_LIGHT_CONFIG.emptyZoom,
            attributionControl: false,
            cooperativeGestures: false,
        });
    } catch {
        if (loadingEl) loadingEl.remove();
        mapEl.innerHTML = '<div class="p-6 text-center text-sm text-[#4b5668]">Peta interaktif tidak dapat diinisialisasi pada perangkat ini. Gunakan daftar alamat dan tautan Petunjuk arah di sebelah kiri.</div>';
        return;
    }

    map.addControl(new AttributionControl({ compact: true }), 'bottom-right');

    let mapReady = false;
    let usedFallbackStyle = false;

    map.on('error', (err) => {
        const msg = String(err?.error?.message || '').toLowerCase();
        if (!mapReady && !usedFallbackStyle && (msg.includes('style') || msg.includes('worker') || msg.includes('tile') || msg.includes('fetch'))) {
            usedFallbackStyle = true;
            map.setStyle(MAPCN_FIXLO_LIGHT_CONFIG.fallbackRasterStyle);
        }
    });

    map.on('style.load', () => {
        applyMapcnLightRicing(map);
        setTimeout(dismissLoadingOverlay, 1200);
    });

    map.on('load', () => {
        mapReady = true;
        dismissLoadingOverlay();
    });

    map.once('idle', () => {
        mapReady = true;
        dismissLoadingOverlay();
    });

    // Optional User Location Dot when ?lat=&lng= is active
    const userLatVal = inputLat && inputLat.value !== '' ? Number(inputLat.value) : NaN;
    const userLngVal = inputLng && inputLng.value !== '' ? Number(inputLng.value) : NaN;
    if (!Number.isNaN(userLatVal) && !Number.isNaN(userLngVal)) {
        const userDot = document.createElement('div');
        userDot.className = 'mapcn-user-dot';
        userDot.title = 'Lokasi Anda saat ini';
        new Marker({ element: userDot, anchor: 'center' })
            .setLngLat([userLngVal, userLatVal])
            .addTo(map);
    }

    const markerRegistry = new Map();
    let activePopup = null;

    function fitAllMarkers() {
        if (validMarkers.length === 0) {
            return;
        }
        if (validMarkers.length === 1) {
            const only = validMarkers[0];
            map.jumpTo({
                center: [Number(only.longitude), Number(only.latitude)],
                zoom: 14.5,
            });
            return;
        }
        const bounds = new LngLatBounds();
        validMarkers.forEach((m) => {
            bounds.extend([Number(m.longitude), Number(m.latitude)]);
        });
        if (!Number.isNaN(userLatVal) && !Number.isNaN(userLngVal)) {
            bounds.extend([userLngVal, userLatVal]);
        }
        map.fitBounds(bounds, {
            padding: MAPCN_FIXLO_LIGHT_CONFIG.boundsPadding,
            maxZoom: 14.5,
            duration: prefersReducedMotion() ? 0 : 550,
        });
    }

    function setActiveState(id, labelText) {
        document.querySelectorAll('.js-result-row').forEach((row) => {
            const isSelected = Number(row.getAttribute('data-center-id')) === Number(id);
            row.classList.toggle('bg-[#101a2c]/[0.06]', isSelected);
            row.classList.toggle('border-l-[#ffad20]', isSelected);
            row.classList.toggle('border-l-transparent', !isSelected);
            row.classList.toggle('hover:bg-[#101a2c]/[0.04]', !isSelected);

            const focusBtn = row.querySelector('.js-focus-marker');
            if (focusBtn) {
                focusBtn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            }
        });

        markerRegistry.forEach((entry, markerId) => {
            entry.el.classList.toggle('is-active', Number(markerId) === Number(id));
        });

        if (mapNote && labelText) {
            mapNote.textContent = labelText;
        }
    }

    function openPopupForEntry(entry) {
        if (activePopup) {
            activePopup.remove();
            activePopup = null;
        }
        markerRegistry.forEach((itemEntry) => itemEntry.el.classList.remove('has-popup'));
        entry.el.classList.add('has-popup');

        const popup = new Popup({
            offset: [0, -42],
            closeButton: true,
            closeOnClick: false,
            maxWidth: '300px',
            className: 'fixlo-mapcn-popup',
        })
            .setLngLat([Number(entry.item.longitude), Number(entry.item.latitude)])
            .setHTML(buildPopupHtml(entry.item))
            .addTo(map);

        popup.on('close', () => {
            entry.el.classList.remove('has-popup');
        });

        activePopup = popup;
    }

    function selectServiceCenter(id, options = {}) {
        const numericId = Number(id);
        const entry = markerRegistry.get(numericId);
        const rowEl = document.querySelector(`.js-result-row[data-center-id="${numericId}"]`);
        const fallbackLat = rowEl ? Number(rowEl.getAttribute('data-lat')) : NaN;
        const fallbackLng = rowEl ? Number(rowEl.getAttribute('data-lng')) : NaN;
        const label = (entry ? `${entry.item.name} · ${entry.item.city}` : null)
            || (rowEl ? rowEl.getAttribute('data-center-label') : '');

        setActiveState(numericId, label);

        const targetLng = entry ? Number(entry.item.longitude) : fallbackLng;
        const targetLat = entry ? Number(entry.item.latitude) : fallbackLat;

        if (!Number.isNaN(targetLng) && !Number.isNaN(targetLat)) {
            const cameraTarget = {
                center: [targetLng, targetLat],
                zoom: MAPCN_FIXLO_LIGHT_CONFIG.focusZoom,
                padding: MAPCN_FIXLO_LIGHT_CONFIG.focusPadding,
            };

            if (prefersReducedMotion()) {
                map.jumpTo(cameraTarget);
            } else {
                map.flyTo({
                    ...cameraTarget,
                    speed: MAPCN_FIXLO_LIGHT_CONFIG.flySpeed,
                    curve: MAPCN_FIXLO_LIGHT_CONFIG.flyCurve,
                    essential: true,
                });
            }
        }

        if (entry) {
            openPopupForEntry(entry);
        }

        if (options.scrollRowIntoView && rowEl) {
            rowEl.scrollIntoView({
                behavior: prefersReducedMotion() ? 'auto' : 'smooth',
                block: 'nearest',
            });
        }

        if (options.scrollMapOnMobile && window.innerWidth < 1024 && mapShell) {
            mapShell.scrollIntoView({
                behavior: prefersReducedMotion() ? 'auto' : 'smooth',
                block: 'nearest',
            });
        }
    }

    validMarkers.forEach((item) => {
        const { host, btn } = createMarkerElement(item);
        const marker = new Marker({
            element: host,
            anchor: 'bottom',
        })
            .setLngLat([Number(item.longitude), Number(item.latitude)])
            .addTo(map);

        btn.addEventListener('click', (event) => {
            event.stopPropagation();
            selectServiceCenter(item.id, { scrollRowIntoView: true });
        });

        markerRegistry.set(Number(item.id), { marker, el: host, btn, item });
    });

    // Initial view: center directly on the first listed service center so viewpoint starts centered
    if (initialTarget) {
        const initialEntry = markerRegistry.get(Number(initialTarget.id));
        setActiveState(
            initialTarget.id,
            `${initialTarget.name} · ${initialTarget.city}`
        );
        map.jumpTo({
            center: [Number(initialTarget.longitude), Number(initialTarget.latitude)],
            zoom: MAPCN_FIXLO_LIGHT_CONFIG.defaultZoom,
            padding: MAPCN_FIXLO_LIGHT_CONFIG.focusPadding,
        });
        if (initialEntry) {
            openPopupForEntry(initialEntry);
        }
    }

    // Bind ENTIRE service center list cards + focus buttons so clicking any row flies the map there
    document.querySelectorAll('.js-result-row[data-center-id]').forEach((row) => {
        row.addEventListener('click', (event) => {
            // Let external links (Petunjuk arah / tel:) perform their native navigation while still highlighting the row
            const clickedAnchor = event.target.closest('a[href]');
            const id = Number(row.getAttribute('data-center-id'));
            if (clickedAnchor) {
                setActiveState(id, row.getAttribute('data-center-label') || '');
                return;
            }
            if (row.getAttribute('data-has-coords') !== '1') {
                setActiveState(id, row.getAttribute('data-center-label') || '');
                return;
            }
            selectServiceCenter(id, { scrollMapOnMobile: true });
        });
    });

    document.querySelectorAll('.js-focus-marker').forEach((btn) => {
        btn.addEventListener('click', (event) => {
            event.stopPropagation();
            const id = Number(btn.getAttribute('data-id'));
            selectServiceCenter(id, { scrollMapOnMobile: true });
        });
    });

    // Bind custom mapcn floating controls
    const btnZoomIn = document.getElementById('mapcn-zoom-in');
    const btnZoomOut = document.getElementById('mapcn-zoom-out');
    const btnResetBounds = document.getElementById('mapcn-reset-bounds');
    const btnLocate = document.getElementById('mapcn-locate-me');
    const btnFullscreen = document.getElementById('mapcn-fullscreen');

    if (btnZoomIn) {
        btnZoomIn.addEventListener('click', () => {
            map.zoomIn({ duration: prefersReducedMotion() ? 0 : 220 });
        });
    }
    if (btnZoomOut) {
        btnZoomOut.addEventListener('click', () => {
            map.zoomOut({ duration: prefersReducedMotion() ? 0 : 220 });
        });
    }
    if (btnResetBounds) {
        btnResetBounds.addEventListener('click', () => {
            if (activePopup) {
                activePopup.remove();
                activePopup = null;
            }
            fitAllMarkers();
        });
    }
    if (btnLocate) {
        btnLocate.addEventListener('click', requestUserGeolocation);
    }
    if (btnFullscreen && mapShell) {
        btnFullscreen.addEventListener('click', () => {
            if (!document.fullscreenElement) {
                if (mapShell.requestFullscreen) {
                    mapShell.requestFullscreen().catch(() => {});
                }
            } else if (document.exitFullscreen) {
                document.exitFullscreen().catch(() => {});
            }
        });
        document.addEventListener('fullscreenchange', () => {
            setTimeout(() => map.resize(), 60);
        });
    }
});
