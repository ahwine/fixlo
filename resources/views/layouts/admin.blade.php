<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Admin - Fixlo')</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=4">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=4">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=4">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=4">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    @php
        $adminPendingCount = \App\Models\RepairGuide::where('status', 'pending')->count();

        $inferredBreadcrumb = match (true) {
            request()->routeIs('admin.dashboard') => 'Ringkasan',
            request()->routeIs('admin.categories.*') => 'Kategori Perangkat',
            request()->routeIs('admin.brands.*') => 'Merek Perangkat',
            request()->routeIs('admin.devices.*') => 'Perangkat',
            request()->routeIs('admin.problems.*') => 'Masalah Umum',
            request()->routeIs('admin.guides.*') => 'Panduan Servis',
            request()->routeIs('admin.troubleshoot.*') => 'Alur Diagnosa',
            request()->routeIs('admin.tools.*') => 'Perkakas',
            request()->routeIs('admin.parts.*') => 'Suku Cadang',
            request()->routeIs('admin.service-centers.*') => 'Service Center',
            request()->routeIs('admin.users.*') => 'Pengguna',
            default => 'Panel Admin',
        };

        $navLinkClass = fn (bool $active): string => $active
            ? 'flex items-center justify-between gap-2.5 px-3.5 py-2.5 min-h-[42px] rounded-none bg-[#11161d] text-white font-bold border-l-[3px] border-[#ffad20]'
            : 'flex items-center justify-between gap-2.5 px-3.5 py-2.5 min-h-[42px] rounded-none text-[#3e4a5c] hover:bg-[#f2f4f8] hover:text-[#101a2c] font-semibold border-l-[3px] border-transparent transition-colors';
    @endphp
    <body
        class="bg-[#f2f4f8] text-[#101a2c] antialiased font-sans min-h-screen flex"
        x-data="{
            mobileMenuOpen: false,
            tipEl: null,
            tip: {
                open: false,
                title: '',
                swatch: '#ffad20',
                text: '',
                sub: '',
                side: 'top',
                x: 0,
                y: 0,
                caretX: 24,
            },
            handleTipOver(event) {
                const raw = event.target;
                const el = raw && typeof raw.closest === 'function' ? raw.closest('[data-tip-title]') : null;
                if (!el) {
                    if (this.tip.open) {
                        this.hideTip();
                    }
                    return;
                }
                if (this.tipEl === el && this.tip.open) {
                    return;
                }
                this.showTip(el);
            },
            handleTipOut(event) {
                if (!this.tipEl) {
                    return;
                }
                const next = event.relatedTarget;
                if (next && typeof this.tipEl.contains === 'function' && this.tipEl.contains(next)) {
                    return;
                }
                this.hideTip();
            },
            showTip(el) {
                this.tipEl = el;
                this.tip.title = el.getAttribute('data-tip-title') || '';
                this.tip.swatch = el.getAttribute('data-tip-swatch') || '#ffad20';
                this.tip.text = el.getAttribute('data-tip-text') || '';
                this.tip.sub = el.getAttribute('data-tip-sub') || '';
                this.tip.open = true;
                this.$nextTick(() => this.positionTip(el));
            },
            positionTip(el) {
                const box = this.$refs.adminFloatingTip;
                if (!box || !el || !this.tip.open) {
                    return;
                }
                const rect = el.getBoundingClientRect();
                const tw = box.offsetWidth || 160;
                const th = box.offsetHeight || 56;
                const pref = el.getAttribute('data-tip-pos') || 'top';
                const pad = 10;

                if (pref === 'right') {
                    let side = 'right';
                    let x = rect.right + pad;
                    if (x + tw > window.innerWidth - 10) {
                        x = rect.left - tw - pad;
                        side = 'left';
                    }
                    let y = rect.top + (rect.height / 2) - (th / 2);
                    y = Math.max(8, Math.min(window.innerHeight - th - 8, y));
                    this.tip.side = side;
                    this.tip.x = Math.round(x);
                    this.tip.y = Math.round(y);
                    return;
                }

                let side = pref === 'bottom' ? 'bottom' : 'top';
                let y = side === 'top' ? rect.top - th - pad : rect.bottom + pad;
                if (side === 'top' && y < 8) {
                    y = rect.bottom + pad;
                    side = 'bottom';
                } else if (side === 'bottom' && y + th > window.innerHeight - 8) {
                    y = rect.top - th - pad;
                    side = 'top';
                }
                const centerX = rect.left + (rect.width / 2);
                let x = centerX - (tw / 2);
                x = Math.max(8, Math.min(window.innerWidth - tw - 8, x));
                const caretX = Math.max(14, Math.min(tw - 14, centerX - x));

                this.tip.side = side;
                this.tip.x = Math.round(x);
                this.tip.y = Math.round(y);
                this.tip.caretX = Math.round(caretX);
            },
            hideTip() {
                this.tip.open = false;
                this.tipEl = null;
            }
        }"
        @mouseover="handleTipOver($event)"
        @mouseout="handleTipOut($event)"
        @focusin="handleTipOver($event)"
        @focusout="handleTipOut($event)"
        @scroll.window.passive="if (tip.open) hideTip()"
        @keydown.escape.window="mobileMenuOpen = false; hideTip()"
    >

        <!-- Sidebar Putih Terpisah Bergaya Referensi dengan Sudut Tegas 0px Fixlo -->
        <aside class="hidden md:flex md:flex-col w-[256px] flex-shrink-0 bg-white border border-[#d8dee8] rounded-none my-3.5 ml-3.5 shadow-sm">
            <div class="h-16 px-5 border-b border-[#e5e9f0] flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <x-fixlo-logo variant="dark" class="h-6 w-auto" />
                </a>
                <span class="px-2 py-0.5 bg-[#11161d] text-[#ffad20] text-[10px] font-extrabold uppercase tracking-[1.3px] rounded-none">
                    Admin
                </span>
            </div>

            <nav aria-label="Navigasi Admin" class="flex-1 px-3 py-4 space-y-1 overflow-y-auto text-[13.5px]">
                <a href="{{ route('admin.dashboard') }}" class="{{ $navLinkClass(request()->routeIs('admin.dashboard')) }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M4 4h7v7H4V4zm9 0h7v4h-7V4zm0 6h7v10h-7V10zM4 13h7v7H4v-7z" />
                        </svg>
                        <span>Ringkasan</span>
                    </span>
                </a>

                <p class="px-3.5 pt-4 pb-1.5 text-[10.5px] font-extrabold text-[#526075] uppercase tracking-[1.3px]">
                    Katalog Perangkat
                </p>
                <a href="{{ route('admin.categories.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.categories.*')) }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M3 7l9-4 9 4-9 4-9-4zm0 5l9 4 9-4m-18 5l9 4 9-4" />
                        </svg>
                        <span>Kategori</span>
                    </span>
                </a>
                <a href="{{ route('admin.brands.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.brands.*')) }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M4 5h8l8 8-8 8-8-8V5zm4.5 4.5h.01" />
                        </svg>
                        <span>Merek</span>
                    </span>
                </a>
                <a href="{{ route('admin.devices.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.devices.*')) }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <rect x="6" y="3" width="12" height="18" stroke-width="1.9" />
                            <path stroke-linecap="square" stroke-width="1.9" d="M10 17.5h4" />
                        </svg>
                        <span>Perangkat</span>
                    </span>
                </a>
                <a href="{{ route('admin.problems.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.problems.*')) }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M12 3L2 20h20L12 3zm0 6v5m0 3h.01" />
                        </svg>
                        <span>Masalah Umum</span>
                    </span>
                </a>

                <p class="px-3.5 pt-4 pb-1.5 text-[10.5px] font-extrabold text-[#526075] uppercase tracking-[1.3px]">
                    Konten Servis
                </p>
                <a href="{{ route('admin.guides.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.guides.*')) }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M5 4h14v16H5V4zm4 4h6m-6 4h6m-6 4h4" />
                        </svg>
                        <span>Panduan Servis</span>
                    </span>
                    @if($adminPendingCount > 0)
                        <span
                            data-tip-title="Moderasi Panduan"
                            data-tip-swatch="#ffad20"
                            data-tip-text="Menunggu tinjauan: {{ $adminPendingCount }}"
                            data-tip-pos="right"
                            class="px-1.5 py-0.5 text-[11px] font-extrabold bg-[#ffad20] text-[#11161d] rounded-none leading-none"
                        >
                            {{ $adminPendingCount }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.troubleshoot.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.troubleshoot.*')) }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M6 5h4v4H6V5zm8 5h4v4h-4v-4zm-8 5h4v4H6v-4zm4-8h4v5m-4 5h4v-5" />
                        </svg>
                        <span>Alur Diagnosa</span>
                    </span>
                </a>
                <a href="{{ route('admin.tools.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.tools.*')) }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M14.7 6.3a4 4 0 0 0-5.4 5.4L4 17l3 3 5.3-5.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-2-2 2.5-2.5z" />
                        </svg>
                        <span>Perkakas</span>
                    </span>
                </a>
                <a href="{{ route('admin.parts.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.parts.*')) }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <rect x="7" y="7" width="10" height="10" stroke-width="1.9" />
                            <path stroke-linecap="square" stroke-width="1.9" d="M9 3v4m6-4v4M9 17v4m6-4v4M3 9h4m-4 6h4m10-6h4m-4 6h4" />
                        </svg>
                        <span>Suku Cadang</span>
                    </span>
                </a>

                <p class="px-3.5 pt-4 pb-1.5 text-[10.5px] font-extrabold text-[#526075] uppercase tracking-[1.3px]">
                    Direktori & Akun
                </p>
                <a href="{{ route('admin.service-centers.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.service-centers.*')) }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M12 21s-6-5.4-6-10a6 6 0 1 1 12 0c0 4.6-6 10-6 10z" />
                            <circle cx="12" cy="11" r="2" stroke-width="1.9" />
                        </svg>
                        <span>Service Center</span>
                    </span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.users.*')) }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <circle cx="12" cy="8" r="3.5" stroke-width="1.9" />
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M5 19.5L7.6 15h8.8l2.6 4.5" />
                        </svg>
                        <span>Pengguna</span>
                    </span>
                </a>
            </nav>

            <!-- Dua Tombol Aksi Bawah Sidebar (Adaptasi Fungsional Referensi ke Konteks Fixlo) -->
            <div class="p-3.5 border-t border-[#e5e9f0] space-y-2">
                <a
                    href="{{ url('/') }}"
                    class="w-full min-h-[40px] px-3.5 py-2 inline-flex items-center justify-center border border-[#11161d] bg-white hover:bg-[#f2f4f8] text-[#11161d] text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors"
                >
                    Lihat Situs Publik
                </a>
                <a
                    href="{{ route('admin.guides.create') }}"
                    class="w-full min-h-[40px] px-3.5 py-2 inline-flex items-center justify-center bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.8px] rounded-none transition-colors"
                >
                    Tulis Panduan Resmi
                </a>
            </div>
        </aside>

        <!-- Drawer Navigasi Mobile -->
        <div
            id="admin-mobile-drawer"
            x-show="mobileMenuOpen"
            style="display: none;"
            class="fixed inset-0 z-50 md:hidden flex"
            role="dialog"
            aria-modal="true"
            aria-label="Menu navigasi admin"
        >
            <div @click="mobileMenuOpen = false" class="fixed inset-0 bg-[#0b111e]/60" aria-hidden="true"></div>
            <div class="relative w-72 max-w-full bg-white text-[#101a2c] border-r border-[#d8dee8] flex flex-col h-full overflow-y-auto">
                <div class="h-16 px-4 flex items-center justify-between border-b border-[#e5e9f0]">
                    <div class="flex items-center gap-2">
                        <x-fixlo-logo variant="dark" class="h-6 w-auto" />
                        <span class="px-2 py-0.5 bg-[#11161d] text-[#ffad20] text-[10px] font-extrabold uppercase tracking-wider rounded-none">Admin</span>
                    </div>
                    <button
                        type="button"
                        @click="mobileMenuOpen = false"
                        aria-label="Tutup menu admin"
                        class="w-11 h-11 inline-flex items-center justify-center rounded-none text-[#3e4a5c] hover:bg-[#f2f4f8] hover:text-[#101a2c]"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>

                <nav aria-label="Navigasi Admin Mobile" class="flex-1 p-3 space-y-1 text-sm">
                    <a href="{{ route('admin.dashboard') }}" class="{{ $navLinkClass(request()->routeIs('admin.dashboard')) }}">Ringkasan</a>
                    <p class="px-3.5 pt-3 pb-1 text-[10.5px] font-extrabold text-[#526075] uppercase tracking-wider">Katalog Perangkat</p>
                    <a href="{{ route('admin.categories.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.categories.*')) }}">Kategori</a>
                    <a href="{{ route('admin.brands.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.brands.*')) }}">Merek</a>
                    <a href="{{ route('admin.devices.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.devices.*')) }}">Perangkat</a>
                    <a href="{{ route('admin.problems.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.problems.*')) }}">Masalah Umum</a>

                    <p class="px-3.5 pt-3 pb-1 text-[10.5px] font-extrabold text-[#526075] uppercase tracking-wider">Konten Servis</p>
                    <a href="{{ route('admin.guides.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.guides.*')) }}">
                        <span>Panduan Servis</span>
                        @if($adminPendingCount > 0)
                            <span class="px-1.5 py-0.5 text-[11px] font-extrabold bg-[#ffad20] text-[#11161d] rounded-none">{{ $adminPendingCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.troubleshoot.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.troubleshoot.*')) }}">Alur Diagnosa</a>
                    <a href="{{ route('admin.tools.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.tools.*')) }}">Perkakas</a>
                    <a href="{{ route('admin.parts.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.parts.*')) }}">Suku Cadang</a>

                    <p class="px-3.5 pt-3 pb-1 text-[10.5px] font-extrabold text-[#526075] uppercase tracking-wider">Direktori & Akun</p>
                    <a href="{{ route('admin.service-centers.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.service-centers.*')) }}">Service Center</a>
                    <a href="{{ route('admin.users.index') }}" class="{{ $navLinkClass(request()->routeIs('admin.users.*')) }}">Pengguna</a>
                </nav>

                <div class="p-3.5 border-t border-[#e5e9f0] space-y-2">
                    <a href="{{ url('/') }}" class="w-full min-h-[44px] px-3.5 inline-flex items-center justify-center border border-[#11161d] bg-white text-[#11161d] text-xs font-extrabold uppercase tracking-wider rounded-none">
                        Lihat Situs Publik
                    </a>
                    <a href="{{ route('admin.guides.create') }}" class="w-full min-h-[44px] px-3.5 inline-flex items-center justify-center bg-[#11161d] text-white text-xs font-extrabold uppercase tracking-wider rounded-none">
                        Tulis Panduan Resmi
                    </a>
                </div>
            </div>
        </div>

        <!-- Area Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar Breadcrumb & Kontrol Cepat -->
            <header class="px-4 sm:px-7 pt-3.5 pb-2">
                <div class="flex flex-wrap items-center justify-between gap-3 py-2">
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            @click="mobileMenuOpen = true"
                            :aria-expanded="mobileMenuOpen.toString()"
                            aria-controls="admin-mobile-drawer"
                            aria-label="Buka menu admin"
                            class="md:hidden w-11 h-11 inline-flex items-center justify-center bg-white border border-[#cfd6e0] text-[#101a2c] hover:bg-[#f8fafc] rounded-none"
                        >
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div>
                            <nav aria-label="Breadcrumb Admin" class="flex items-center gap-1.5 text-xs font-semibold text-[#526075]">
                                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#101a2c] hover:underline">Admin</a>
                                <span aria-hidden="true">/</span>
                                <span class="text-[#101a2c] font-bold">@yield('breadcrumb', $inferredBreadcrumb)</span>
                            </nav>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Pencarian Cepat Katalog Fixlo -->
                        <form action="{{ route('search') }}" method="GET" role="search" class="hidden sm:flex items-center h-10 bg-white border border-[#cfd6e0] focus-within:border-[#11161d] rounded-none">
                            <label for="admin-quick-search" class="sr-only">Cari perangkat atau panduan di situs publik</label>
                            <svg class="w-4 h-4 text-[#526075] ml-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input
                                id="admin-quick-search"
                                type="search"
                                name="q"
                                placeholder="Cari model atau panduan..."
                                class="w-44 lg:w-56 h-full bg-transparent text-xs text-[#101a2c] placeholder-[#526075] px-2.5 py-0 border-0 focus:ring-0"
                            >
                        </form>

                        <!-- Pintasan Moderasi Pending -->
                        <a
                            href="{{ route('admin.guides.index', ['status' => 'pending']) }}"
                            data-tip-title="Antrean Moderasi Komunitas"
                            data-tip-swatch="{{ $adminPendingCount > 0 ? '#ffad20' : '#047857' }}"
                            data-tip-text="{{ $adminPendingCount > 0 ? 'Pending: '.$adminPendingCount.' panduan' : 'Antrean bersih: 0 pending' }}"
                            data-tip-pos="bottom"
                            class="h-10 px-3 inline-flex items-center gap-2 border rounded-none text-xs font-extrabold transition-colors {{ $adminPendingCount > 0 ? 'bg-[#ffad20] border-[#e0930c] text-[#11161d] hover:bg-[#f5a110]' : 'bg-white border-[#cfd6e0] text-[#3e4a5c] hover:border-[#11161d] hover:text-[#11161d]' }}"
                        >
                            <span>Moderasi</span>
                            <span class="px-1.5 py-0.5 text-[11px] font-mono leading-none {{ $adminPendingCount > 0 ? 'bg-[#11161d] text-white' : 'bg-[#f2f4f8] text-[#101a2c]' }}">
                                {{ $adminPendingCount }}
                            </span>
                        </a>

                        <!-- Profil Admin -->
                        <a
                            href="{{ route('profile.edit') }}"
                            class="h-10 px-3 inline-flex items-center gap-2 bg-white border border-[#cfd6e0] hover:border-[#11161d] text-xs font-bold text-[#101a2c] rounded-none transition-colors"
                        >
                            <svg class="w-4 h-4 text-[#3e4a5c]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <circle cx="12" cy="8" r="3.5" stroke-width="1.9" />
                                <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M5 19.5L7.6 15h8.8l2.6 4.5" />
                            </svg>
                            <span class="hidden sm:inline">{{ Auth::user()->name ?? 'Admin' }}</span>
                        </a>

                        <!-- Keluar -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="h-10 px-3.5 inline-flex items-center justify-center bg-[#11161d] hover:bg-[#1f2937] text-white text-xs font-extrabold uppercase tracking-[0.7px] rounded-none transition-colors"
                            >
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Konten Halaman Admin -->
            <main class="flex-1 px-4 sm:px-7 py-3">
                @if(session('success'))
                    <div class="mb-6 px-4 py-3 bg-emerald-50 border-l-4 border-emerald-700 border-y border-r border-emerald-300 text-emerald-950 rounded-none text-sm font-semibold">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 px-4 py-3 bg-rose-50 border-l-4 border-rose-700 border-y border-r border-rose-300 text-rose-950 rounded-none text-sm font-semibold">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-6 px-4 py-3.5 bg-rose-50 border-l-4 border-rose-700 border-y border-r border-rose-300 text-rose-950 rounded-none text-sm">
                        <p class="font-extrabold mb-1">Periksa kembali isian formulir:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs sm:text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer Admin Bersih -->
            <footer class="px-4 sm:px-7 py-5 mt-6 border-t border-[#dfe4ec] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-[#526075]">
                <p class="font-semibold">
                    <strong class="text-[#101a2c]">Fixlo Admin</strong> · Pusat pengelolaan katalog perangkat, prosedur servis, dan diagnosa gejala.
                </p>
                <div class="flex flex-wrap items-center gap-4 font-bold">
                    <a href="{{ url('/') }}" class="hover:text-[#101a2c] hover:underline">Beranda Publik</a>
                    <a href="{{ route('guides.index') }}" class="hover:text-[#101a2c] hover:underline">Katalog Panduan</a>
                    <a href="{{ route('troubleshoot.index') }}" class="hover:text-[#101a2c] hover:underline">Cek Gejala</a>
                    <a href="{{ route('service-centers.index') }}" class="hover:text-[#101a2c] hover:underline">Service Center</a>
                </div>
            </footer>
        </div>

        <!-- Floating Data Popover Gelap (Gaya Referensi Chart Tooltip + Swatch Kotak Berbingkai Putih) -->
        <div
            x-ref="adminFloatingTip"
            x-show="tip.open"
            x-transition:enter="transition-opacity duration-100 ease-out"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-75 ease-in"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            style="display: none;"
            :style="`left: ${tip.x}px; top: ${tip.y}px;`"
            role="tooltip"
            class="fixed z-[70] pointer-events-none bg-[#22262e]/95 text-white px-3 py-2 shadow-xl border border-[#343d4b] rounded-none min-w-[136px] max-w-[260px]"
        >
            <span
                x-show="tip.side === 'right'"
                aria-hidden="true"
                class="absolute -left-[5px] top-1/2 -translate-y-1/2 w-2.5 h-2.5 bg-[#22262e] border-l border-b border-[#343d4b] rotate-45"
            ></span>
            <span
                x-show="tip.side === 'left'"
                aria-hidden="true"
                class="absolute -right-[5px] top-1/2 -translate-y-1/2 w-2.5 h-2.5 bg-[#22262e] border-r border-t border-[#343d4b] rotate-45"
            ></span>
            <span
                x-show="tip.side === 'top'"
                aria-hidden="true"
                :style="`left: ${tip.caretX}px;`"
                class="absolute -bottom-[5px] -translate-x-1/2 w-2.5 h-2.5 bg-[#22262e] border-r border-b border-[#343d4b] rotate-45"
            ></span>
            <span
                x-show="tip.side === 'bottom'"
                aria-hidden="true"
                :style="`left: ${tip.caretX}px;`"
                class="absolute -top-[5px] -translate-x-1/2 w-2.5 h-2.5 bg-[#22262e] border-l border-t border-[#343d4b] rotate-45"
            ></span>

            <p class="text-xs font-extrabold text-white leading-tight" x-text="tip.title"></p>
            <div class="mt-1.5 flex items-center gap-1.5 text-[11.5px] font-medium text-[#f1f5f9] leading-snug">
                <span
                    class="w-3 h-3 border border-white flex-shrink-0 rounded-none"
                    :style="`background-color: ${tip.swatch};`"
                    aria-hidden="true"
                ></span>
                <span x-text="tip.text"></span>
            </div>
            <p
                x-show="tip.sub"
                x-text="tip.sub"
                class="mt-1 text-[10.5px] font-medium text-[#bac7da] leading-tight"
            ></p>
        </div>
    </body>
</html>
