<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fixlo')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=4">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=4">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=4">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=4">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
@php
    $activeNav = match (true) {
        request()->is('guides*') || request()->is('devices*') || request()->is('repair-guides*') || request()->is('brands*') => 'panduan',
        request()->is('troubleshoot*') => 'troubleshoot',
        request()->is('essentials*') => 'essentials',
        request()->is('community') => 'community',
        request()->is('service-centers*') => 'service',
        default => '',
    };

    $oldAuthMode = old('auth_mode');
    $flashAuthMode = session('auth_drawer');
    $queryAuthMode = request()->query('auth');
    $hasUnscopedAuthError = ! Auth::check()
        && $errors->hasAny(['email', 'password', 'name'])
        && ! in_array($oldAuthMode, ['login', 'register'], true)
        && ! request()->routeIs('password.*');

    $resolvedAuthMode = match (true) {
        in_array($oldAuthMode, ['login', 'register'], true) => $oldAuthMode,
        in_array($flashAuthMode, ['login', 'register'], true) => $flashAuthMode,
        in_array($queryAuthMode, ['login', 'register'], true) => $queryAuthMode,
        default => 'login',
    };

    $initialAuthDrawerOpen = ! Auth::check() && (
        in_array($oldAuthMode, ['login', 'register'], true)
        || in_array($flashAuthMode, ['login', 'register'], true)
        || in_array($queryAuthMode, ['login', 'register'], true)
        || $hasUnscopedAuthError
    );
@endphp
<body
    class="bg-white text-[#101a2c] antialiased font-sans flex flex-col min-h-screen"
    x-data="{
        activeNav: '{{ $activeNav }}',
        hoveredNav: null,
        navOpen: false,
        megaOpen: false,
        accountMenuOpen: false,
        notifUnread: {{ (int) ($authUnreadNotificationsCount ?? 0) }},
        authDrawerOpen: {{ $initialAuthDrawerOpen ? 'true' : 'false' }},
        authMode: '{{ $resolvedAuthMode }}',
        lastAuthTrigger: null,
        authFocusTimer: null,
        authUnlockTimer: null,
        init() {
            if (this.authDrawerOpen) {
                this.lockBodyScroll();
                this.authFocusTimer = setTimeout(() => {
                    if (this.authDrawerOpen) {
                        this.focusAuthDrawerInput();
                    }
                }, 210);
            }
        },
        lockBodyScroll() {
            clearTimeout(this.authUnlockTimer);
            if (document.body.style.overflow === 'hidden') {
                return;
            }
            const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
            if (scrollbarWidth > 0) {
                document.body.style.paddingRight = `${scrollbarWidth}px`;
            }
            document.body.style.overflow = 'hidden';
        },
        unlockBodyScroll() {
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        },
        selectedNav() {
            if (this.hoveredNav !== null) {
                return this.hoveredNav;
            }
            if (this.megaOpen) {
                return 'panduan';
            }
            return this.activeNav;
        },
        enterPanduan() {
            this.accountMenuOpen = false;
            this.hoveredNav = 'panduan';
            this.megaOpen = true;
        },
        leavePanduan(event) {
            const next = event ? event.relatedTarget : null;
            if (next && this.$refs.megaPanel && this.$refs.megaPanel.contains(next)) {
                this.hoveredNav = null;
                this.megaOpen = true;
                return;
            }
            this.hoveredNav = null;
            this.megaOpen = false;
        },
        enterMegaPanel() {
            this.hoveredNav = null;
            this.megaOpen = true;
        },
        leaveMegaPanel(event) {
            const next = event ? event.relatedTarget : null;
            if (next && this.$refs.panduanTrigger && this.$refs.panduanTrigger.contains(next)) {
                this.hoveredNav = 'panduan';
                this.megaOpen = true;
                return;
            }
            this.megaOpen = false;
        },
        enterSiblingNav(key) {
            this.accountMenuOpen = false;
            this.hoveredNav = key;
            this.megaOpen = false;
        },
        leaveSiblingNav(key) {
            if (this.hoveredNav === key) {
                this.hoveredNav = null;
            }
        },
        closeMegaAll() {
            this.hoveredNav = null;
            this.megaOpen = false;
        },
        openAuthDrawer(mode = 'login', triggerEl = null) {
            this.closeMegaAll();
            this.navOpen = false;
            this.lastAuthTrigger = triggerEl || document.activeElement;
            this.authMode = mode === 'register' ? 'register' : 'login';
            this.lockBodyScroll();
            this.authDrawerOpen = true;
            clearTimeout(this.authFocusTimer);
            this.authFocusTimer = setTimeout(() => {
                if (this.authDrawerOpen) {
                    this.focusAuthDrawerInput();
                }
            }, 210);
        },
        switchAuthMode(mode) {
            this.authMode = mode === 'register' ? 'register' : 'login';
            this.$nextTick(() => this.focusAuthDrawerInput());
        },
        closeAuthDrawer() {
            if (!this.authDrawerOpen) {
                return;
            }
            clearTimeout(this.authFocusTimer);
            this.authDrawerOpen = false;
            clearTimeout(this.authUnlockTimer);
            this.authUnlockTimer = setTimeout(() => {
                if (!this.authDrawerOpen) {
                    this.unlockBodyScroll();
                }
            }, 160);
            if (this.lastAuthTrigger && typeof this.lastAuthTrigger.focus === 'function') {
                const trigger = this.lastAuthTrigger;
                this.$nextTick(() => trigger.focus({ preventScroll: true }));
            }
        },
        focusAuthDrawerInput() {
            const target = this.authMode === 'register' ? this.$refs.registerNameInput : this.$refs.loginEmailInput;
            if (target && typeof target.focus === 'function') {
                target.focus({ preventScroll: true });
            }
        },
        trapAuthFocus(event) {
            const panel = this.$refs.authDrawerPanel;
            if (!panel) {
                return;
            }
            const focusables = Array.from(
                panel.querySelectorAll('a[href], button:not([disabled]), input:not([type=hidden]):not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex=\'-1\'])')
            ).filter((el) => el.offsetParent !== null);
            if (focusables.length === 0) {
                return;
            }
            const first = focusables[0];
            const last = focusables[focusables.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    }"
    @open-auth-drawer.window="openAuthDrawer($event.detail?.mode || 'login')"
    @fixlo-notif-count.window="notifUnread = Number($event.detail?.unread ?? 0)"
    @keydown.escape.window="if (authDrawerOpen) { closeAuthDrawer(); } else { accountMenuOpen = false; closeMegaAll(); navOpen = false; }"
    @pageshow.window="accountMenuOpen = false; closeMegaAll(); if ($event.persisted && !authDrawerOpen) { unlockBodyScroll(); }"
>

    <!-- Header Gelap Matte (#11161d) dengan Seleksi Blok Hover Penuh -->
    <header
        class="sticky top-0 z-40 w-full bg-[#11161d] text-white"
        @mouseleave="closeMegaAll()"
        @click.outside="closeMegaAll()"
    >
        <div class="relative z-20 bg-[#11161d] border-b border-[#232d3b]">
            <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-7 xl:px-12">
                <div class="flex items-center justify-between gap-4 lg:gap-5 h-16">

                <!-- Kiri: Logo Hexagon Amber Isometrik + Navigasi Seleksi Tunggal Instan 0ms -->
                <div class="flex items-stretch gap-3 xl:gap-5 h-full flex-shrink-0">
                    <a
                        href="{{ route('home') }}"
                        @mouseenter="closeMegaAll()"
                        class="flex items-center pr-2 hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#ffad20]"
                    >
                        <x-fixlo-logo variant="white" class="h-[26px] sm:h-7 w-auto" />
                    </a>

                    <nav
                        aria-label="Navigasi utama"
                        @mouseleave="hoveredNav = null"
                        class="hidden lg:flex items-stretch h-full text-xs font-extrabold uppercase tracking-[0.8px]"
                    >
                        <div
                            x-ref="panduanTrigger"
                            class="relative flex items-stretch h-full"
                            @mouseenter="enterPanduan()"
                            @mousemove="if (!megaOpen || hoveredNav !== 'panduan') enterPanduan()"
                            @mouseleave="leavePanduan($event)"
                        >
                            <a
                                href="{{ route('guides.index') }}"
                                @click="closeMegaAll()"
                                @focus="hoveredNav = 'panduan'"
                                @blur="if (hoveredNav === 'panduan') hoveredNav = null"
                                class="h-full px-4 xl:px-[18px] inline-flex items-center justify-center whitespace-nowrap rounded-none text-white active:bg-[#2c3849] transition-none focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#ffad20]"
                                :class="selectedNav() === 'panduan' ? 'bg-[#232d3b]' : 'bg-transparent'"
                            >
                                Panduan
                            </a>
                            <span
                                x-show="megaOpen"
                                style="display: none;"
                                aria-hidden="true"
                                class="absolute left-0 right-0 top-full h-[2px] z-50"
                            ></span>
                        </div>

                        <a
                            href="{{ route('troubleshoot.index') }}"
                            @mouseenter="enterSiblingNav('troubleshoot')"
                            @mousemove="if (hoveredNav !== 'troubleshoot') enterSiblingNav('troubleshoot')"
                            @mouseleave="leaveSiblingNav('troubleshoot')"
                            @focus="enterSiblingNav('troubleshoot')"
                            @blur="leaveSiblingNav('troubleshoot')"
                            class="h-full px-4 xl:px-[18px] inline-flex items-center justify-center whitespace-nowrap rounded-none active:bg-[#2c3849] transition-none focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#ffad20]"
                            :class="selectedNav() === 'troubleshoot' ? 'bg-[#232d3b] text-white' : (megaOpen ? 'bg-transparent text-white/65' : 'bg-transparent text-white')"
                        >
                            Cek Gejala
                        </a>
                        <a
                            href="{{ route('essentials.index') }}"
                            @mouseenter="enterSiblingNav('essentials')"
                            @mousemove="if (hoveredNav !== 'essentials') enterSiblingNav('essentials')"
                            @mouseleave="leaveSiblingNav('essentials')"
                            @focus="enterSiblingNav('essentials')"
                            @blur="leaveSiblingNav('essentials')"
                            class="h-full px-4 xl:px-[18px] inline-flex items-center justify-center whitespace-nowrap rounded-none active:bg-[#2c3849] transition-none focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#ffad20]"
                            :class="selectedNav() === 'essentials' ? 'bg-[#232d3b] text-white' : (megaOpen ? 'bg-transparent text-white/65' : 'bg-transparent text-white')"
                        >
                            Peralatan
                        </a>
                        <a
                            href="{{ route('community.index') }}"
                            @mouseenter="enterSiblingNav('community')"
                            @mousemove="if (hoveredNav !== 'community') enterSiblingNav('community')"
                            @mouseleave="leaveSiblingNav('community')"
                            @focus="enterSiblingNav('community')"
                            @blur="leaveSiblingNav('community')"
                            class="h-full px-4 xl:px-[18px] inline-flex items-center justify-center whitespace-nowrap rounded-none active:bg-[#2c3849] transition-none focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#ffad20]"
                            :class="selectedNav() === 'community' ? 'bg-[#232d3b] text-white' : (megaOpen ? 'bg-transparent text-white/65' : 'bg-transparent text-white')"
                        >
                            Komunitas
                        </a>
                        <a
                            href="{{ route('service-centers.index') }}"
                            @mouseenter="enterSiblingNav('service')"
                            @mousemove="if (hoveredNav !== 'service') enterSiblingNav('service')"
                            @mouseleave="leaveSiblingNav('service')"
                            @focus="enterSiblingNav('service')"
                            @blur="leaveSiblingNav('service')"
                            class="h-full px-4 xl:px-[18px] inline-flex items-center justify-center whitespace-nowrap rounded-none active:bg-[#2c3849] transition-none focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#ffad20]"
                            :class="selectedNav() === 'service' ? 'bg-[#232d3b] text-white' : (megaOpen ? 'bg-transparent text-white/65' : 'bg-transparent text-white')"
                        >
                            Service Center
                        </a>
                    </nav>
                </div>

                <!-- Tengah: Search Bar Siku Tajam (0px) Diperpanjang Mengisi Ruang Header -->
                <div class="hidden md:block flex-1 lg:ml-3 max-w-[680px] xl:max-w-[760px] 2xl:max-w-[820px]" @mouseenter="closeMegaAll()">
                    <form action="{{ route('search') }}" method="GET" role="search" class="relative flex items-center h-[42px] bg-[#f4f6f9] focus-within:bg-white rounded-none border border-[#2d3d5b] focus-within:border-[#ffad20]">
                        <label for="header-search-input" class="sr-only">Cari perangkat, model, gejala, atau panduan</label>
                        <svg class="w-[17px] h-[17px] text-[#4b5668] ml-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input
                            id="header-search-input"
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari perangkat, nomor model, atau panduan..."
                            class="w-full h-full bg-transparent text-[#101a2c] placeholder-[#4b5668] text-[13.5px] px-2.5 py-0 border-0 focus:ring-0"
                        >
                        <kbd
                            title="Tekan / untuk fokus mencari"
                            aria-hidden="true"
                            class="mr-2.5 px-1.5 py-0.5 text-[11px] font-mono font-bold text-[#4b5668] bg-white border border-[#cbd5e1] rounded-none flex-shrink-0"
                        >/</kbd>
                    </form>
                </div>

                <!-- Kanan: Satu Ikon Akun SVG Rapi & Konsisten (Guest -> Auth Drawer | Login -> Dropdown Menu Akun) -->
                <div class="hidden lg:flex items-center flex-shrink-0" @mouseenter="closeMegaAll()">
                    @auth
                        @php
                            $navUser = Auth::user();
                            $navIsAdmin = $navUser && $navUser->role === 'admin';
                        @endphp
                        <div class="relative" @click.outside="accountMenuOpen = false">
                            <button
                                type="button"
                                x-ref="accountMenuBtn"
                                @click="closeMegaAll(); accountMenuOpen = !accountMenuOpen"
                                aria-label="Menu akun {{ $navUser->name }}"
                                title="Menu akun"
                                aria-haspopup="menu"
                                :aria-expanded="accountMenuOpen.toString()"
                                aria-controls="desktop-account-menu"
                                class="w-11 h-11 inline-flex items-center justify-center rounded-none text-white hover:bg-[#232d3b] active:bg-[#2c3849] transition-none focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#ffad20]"
                                :class="accountMenuOpen ? 'bg-[#232d3b] text-[#ffad20]' : ''"
                            >
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <circle cx="12" cy="7.75" r="4.05" stroke-width="1.9" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3.8 20.25L7.1 14.8h9.8l3.3 5.45" />
                                </svg>
                            </button>

                            <!-- Dropdown Menu Akun Siku 0px Fixlo -->
                            <div
                                id="desktop-account-menu"
                                x-show="accountMenuOpen"
                                x-transition:enter="transition ease-out duration-140"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-1"
                                style="display: none;"
                                role="menu"
                                aria-label="Menu akun pengguna"
                                class="absolute right-0 top-full mt-2 w-64 bg-white text-[#101a2c] border border-[#11161d] shadow-2xl rounded-none z-50 overflow-hidden"
                            >
                                <!-- Identitas Akun Aktif -->
                                <div class="px-4 py-3.5 bg-[#11161d] text-white border-b border-[#232d3b] flex items-center gap-3">
                                    <div class="w-9 h-9 bg-[#232d3b] text-[#ffad20] border-l-2 border-[#ffad20] font-extrabold text-sm grid place-items-center uppercase flex-shrink-0 rounded-none" aria-hidden="true">
                                        {{ substr($navUser->name, 0, 1) }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-extrabold text-white truncate">{{ $navUser->name }}</p>
                                        <p class="text-[11px] font-mono text-[#bac7da] truncate">{{ $navUser->email }}</p>
                                    </div>
                                </div>

                                <!-- Daftar Menu Akun -->
                                <div class="divide-y divide-[#eef1f6] text-xs font-extrabold uppercase tracking-[0.7px]">
                                    <a
                                        href="{{ route('dashboard') }}"
                                        role="menuitem"
                                        @click="accountMenuOpen = false"
                                        class="px-4 py-3 flex items-center gap-3 border-l-[3px] transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#f2f4f8] text-[#101a2c] border-l-[#ffad20]' : 'bg-white text-[#101a2c] border-l-transparent hover:bg-[#f2f4f8] hover:border-l-[#11161d]' }}"
                                    >
                                        <svg class="w-4 h-4 text-[#526075] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <circle cx="12" cy="8" r="3.5" stroke-width="1.9" />
                                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M5 19.5L7.6 15h8.8l2.6 4.5" />
                                        </svg>
                                        <span>Akun Saya</span>
                                    </a>

                                    <a
                                        href="{{ route('community.guides.create') }}"
                                        role="menuitem"
                                        @click="accountMenuOpen = false"
                                        class="px-4 py-3 flex items-center gap-3 border-l-[3px] transition-colors {{ request()->routeIs('community.guides.*') ? 'bg-[#f2f4f8] text-[#101a2c] border-l-[#ffad20]' : 'bg-white text-[#101a2c] border-l-transparent hover:bg-[#f2f4f8] hover:border-l-[#11161d]' }}"
                                    >
                                        <svg class="w-4 h-4 text-[#526075] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M5 4h14v16H5V4zm4 4h6m-6 4h6m-6 4h4" />
                                        </svg>
                                        <span>Tulis Panduan</span>
                                    </a>

                                    <button
                                        type="button"
                                        role="menuitem"
                                        aria-label="Buka pusat notifikasi"
                                        @click="accountMenuOpen = false; $dispatch('open-fixlo-notifications', { trigger: $refs.accountMenuBtn })"
                                        class="w-full px-4 py-3 flex items-center justify-between gap-2 text-left text-xs font-extrabold uppercase tracking-[0.7px] bg-white text-[#101a2c] border-l-[3px] border-l-transparent hover:bg-[#f2f4f8] hover:border-l-[#11161d] transition-colors"
                                    >
                                        <span class="flex items-center gap-3">
                                            <svg class="w-4 h-4 text-[#526075] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M12 3.5a5.5 5.5 0 0 0-5.5 5.5v4.2L4.5 16v1.5h15V16l-2-2.8V9A5.5 5.5 0 0 0 12 3.5zm-2.2 14a2.2 2.2 0 0 0 4.4 0" />
                                            </svg>
                                            <span>Pusat Notifikasi</span>
                                        </span>
                                        <span
                                            x-show="notifUnread > 0"
                                            x-text="notifUnread > 99 ? '99+' : notifUnread"
                                            style="{{ (int) ($authUnreadNotificationsCount ?? 0) > 0 ? '' : 'display: none;' }}"
                                            class="px-1.5 py-0.5 text-[10.5px] font-mono font-extrabold leading-none bg-[#ffad20] text-[#11161d] rounded-none"
                                        >{{ (int) ($authUnreadNotificationsCount ?? 0) }}</span>
                                    </button>

                                    <a
                                        href="{{ route('profile.edit') }}"
                                        role="menuitem"
                                        @click="accountMenuOpen = false"
                                        class="px-4 py-3 flex items-center gap-3 border-l-[3px] transition-colors {{ request()->routeIs('profile.*') ? 'bg-[#f2f4f8] text-[#101a2c] border-l-[#ffad20]' : 'bg-white text-[#101a2c] border-l-transparent hover:bg-[#f2f4f8] hover:border-l-[#11161d]' }}"
                                    >
                                        <svg class="w-4 h-4 text-[#526075] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm8-3-2.1-.7a6.3 6.3 0 0 0-.6-1.5l1-2-2.1-2.1-2 1a6.3 6.3 0 0 0-1.5-.6L12 4h-0l-.7 2.1a6.3 6.3 0 0 0-1.5.6l-2-1-2.1 2.1 1 2a6.3 6.3 0 0 0-.6 1.5L4 12l2.1.7c.1.5.3 1 .6 1.5l-1 2 2.1 2.1 2-1c.5.3 1 .5 1.5.6L12 20l.7-2.1c.5-.1 1-.3 1.5-.6l2 1 2.1-2.1-1-2c.3-.5.5-1 .6-1.5L20 12z" />
                                        </svg>
                                        <span>Pengaturan Profil</span>
                                    </a>

                                    @if($navIsAdmin)
                                        <a
                                            href="{{ route('admin.dashboard') }}"
                                            role="menuitem"
                                            @click="accountMenuOpen = false"
                                            class="px-4 py-3 flex items-center gap-3 bg-[#fff8eb] hover:bg-[#ffefc9] text-[#11161d] border-l-[3px] border-l-[#ffad20] transition-colors"
                                        >
                                            <svg class="w-4 h-4 text-[#11161d] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M4 4h7v7H4V4zm9 0h7v4h-7V4zm0 6h7v10h-7V10zM4 13h7v7H4v-7z" />
                                            </svg>
                                            <span>Panel Admin</span>
                                        </a>
                                    @endif
                                </div>

                                <!-- Keluar -->
                                <div class="border-t border-[#d8dee8] bg-[#f8fafc]">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            role="menuitem"
                                            class="w-full px-4 py-3 flex items-center gap-3 text-left text-xs font-extrabold uppercase tracking-[0.8px] text-rose-700 hover:bg-rose-50 transition-colors"
                                        >
                                            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.9" d="M10 4H5v16h5m4-4 4-4-4-4m4 4H9" />
                                            </svg>
                                            <span>Keluar</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <button
                            type="button"
                            @click="openAuthDrawer('login', $el)"
                            aria-label="Masuk atau daftar akun"
                            title="Masuk atau daftar akun"
                            :aria-expanded="authDrawerOpen.toString()"
                            aria-controls="auth-drawer"
                            class="w-11 h-11 inline-flex items-center justify-center rounded-none text-white hover:bg-[#232d3b] active:bg-[#2c3849] transition-none focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#ffad20]"
                            :class="authDrawerOpen ? 'bg-[#232d3b]' : ''"
                        >
                            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <circle cx="12" cy="7.75" r="4.05" stroke-width="1.9" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3.8 20.25L7.1 14.8h9.8l3.3 5.45" />
                            </svg>
                        </button>
                    @endauth
                </div>

                <!-- Tombol Mobile (0px Sharp) -->
                <div class="flex items-center gap-2 lg:hidden">
                    <a
                        href="{{ route('search') }}"
                        aria-label="Cari di Fixlo"
                        class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-none border border-[#2d3e5e] text-slate-100 hover:bg-[#17233a]"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </a>
                    @auth
                        <button
                            type="button"
                            @click="navOpen = !navOpen"
                            aria-label="Menu akun {{ Auth::user()->name }}"
                            :aria-expanded="navOpen.toString()"
                            aria-controls="mobile-nav-drawer"
                            class="inline-flex items-center justify-center w-11 h-11 rounded-none border border-[#2d3e5e] text-slate-100 hover:bg-[#17233a]"
                        >
                            <svg class="w-[22px] h-[22px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <circle cx="12" cy="7.75" r="4.05" stroke-width="1.9" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3.8 20.25L7.1 14.8h9.8l3.3 5.45" />
                            </svg>
                        </button>
                    @else
                        <button
                            type="button"
                            @click="openAuthDrawer('login', $el)"
                            aria-label="Masuk atau daftar akun"
                            :aria-expanded="authDrawerOpen.toString()"
                            aria-controls="auth-drawer"
                            class="inline-flex items-center justify-center w-11 h-11 rounded-none border border-[#2d3e5e] text-slate-100 hover:bg-[#17233a]"
                        >
                            <svg class="w-[22px] h-[22px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <circle cx="12" cy="7.75" r="4.05" stroke-width="1.9" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3.8 20.25L7.1 14.8h9.8l3.3 5.45" />
                            </svg>
                        </button>
                    @endauth
                    <button
                        type="button"
                        @click="navOpen = !navOpen"
                        :aria-expanded="navOpen.toString()"
                        aria-controls="mobile-nav-drawer"
                        class="inline-flex items-center gap-2 px-3.5 h-11 rounded-none border border-[#2d3e5e] text-slate-100 hover:bg-[#17233a] text-xs font-extrabold uppercase tracking-wider"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span>Menu</span>
                    </button>
                </div>

                </div>
            </div>
        </div>

        <!-- Mega-Menu Panduan 6 Kolom Editorial dengan Animasi Slide Ke Bawah Halus -->
        @if(isset($navCategories) && $navCategories->isNotEmpty())
            <div
                x-ref="megaPanel"
                x-show="megaOpen"
                x-transition:enter="transition-none duration-[460ms]"
                x-transition:leave="transition-none duration-[320ms]"
                @mouseenter="if (megaOpen) enterMegaPanel()"
                @mouseleave="leaveMegaPanel($event)"
                @click="if ($event.target.closest('a')) closeMegaAll()"
                style="display: none;"
                class="hidden lg:block absolute top-full left-0 right-0 z-10 overflow-hidden"
                :class="megaOpen ? 'pointer-events-auto' : 'pointer-events-none'"
            >
                <div
                    id="desktop-guide-mega"
                    x-show="megaOpen"
                    x-transition:enter="transform transition-[transform,opacity] duration-[460ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
                    x-transition:enter-start="-translate-y-full opacity-95"
                    x-transition:enter-end="translate-y-0 opacity-100"
                    x-transition:leave="transform transition-[transform,opacity] duration-[320ms] ease-[cubic-bezier(0.4,0,0.2,1)]"
                    x-transition:leave-start="translate-y-0 opacity-100"
                    x-transition:leave-end="-translate-y-full opacity-95"
                    class="bg-white text-[#101a2c] border-b border-[#cfd6e0] shadow-xl will-change-transform"
                >
                    <div class="w-full max-w-[1400px] mx-auto px-8 pt-6 pb-7">
                        <div class="grid grid-cols-6 gap-6">
                            @foreach($navCategories as $navCat)
                                <div class="flex flex-col">
                                    <a
                                        href="{{ route('guides.category', $navCat->slug) }}"
                                        class="block text-[11.5px] font-extrabold uppercase tracking-[1.4px] text-[#0b111e] hover:text-[#245cd7] mb-2.5"
                                    >
                                        {{ $navCat->name }}
                                    </a>

                                    <a
                                        href="{{ route('guides.category', $navCat->slug) }}"
                                        class="block w-full mb-2.5 p-1 bg-transparent hover:bg-[#101a2c]/[0.045] transition-colors"
                                    >
                                        <div class="fixlo-card-media">
                                            <x-mega-category-banner :slug="$navCat->slug" />
                                        </div>
                                    </a>

                                    <ul class="space-y-0 text-[13px] leading-[1.35]">
                                        @foreach($navCat->navBrands as $navBrand)
                                            <li>
                                                <a
                                                    href="{{ route('guides.brand', [$navCat->slug, $navBrand->slug]) }}"
                                                    class="block py-[3px] font-medium text-[#3e4a5c] hover:text-[#0b111e] hover:underline"
                                                >
                                                    {{ $navBrand->name }}
                                                </a>
                                            </li>
                                        @endforeach
                                        <li class="pt-1.5">
                                            <a
                                                href="{{ route('guides.category', $navCat->slug) }}"
                                                class="inline-block text-xs font-extrabold text-[#0b111e] hover:text-[#245cd7] hover:underline"
                                            >
                                                Semua {{ $navCat->name }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Drawer Navigasi Mobile -->
        <div
            id="mobile-nav-drawer"
            x-show="navOpen"
            style="display: none;"
            class="lg:hidden bg-[#121c30] border-t border-[#243654] px-4 py-4 space-y-2 text-sm font-bold"
        >
            <form action="{{ route('search') }}" method="GET" role="search" class="md:hidden pb-2">
                <label for="mobile-search-input" class="sr-only">Cari perangkat atau panduan</label>
                <div class="flex">
                    <input
                        id="mobile-search-input"
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari perangkat, model, atau gejala..."
                        class="flex-1 bg-white text-[#101a2c] placeholder-[#4b5668] text-sm px-3 py-2.5 rounded-none border-0"
                    >
                    <button type="submit" class="px-4 py-2.5 min-h-[44px] rounded-none bg-[#ffad20] text-[#0b111e] font-extrabold text-xs uppercase tracking-wider">
                        Cari
                    </button>
                </div>
            </form>

            <a href="{{ route('guides.index') }}" class="flex items-center px-3 py-2.5 min-h-[44px] rounded-none text-xs font-extrabold uppercase tracking-[0.8px] hover:bg-[#1a2945] {{ request()->is('guides*') ? 'text-[#ffad20] bg-[#1a2945]' : 'text-slate-100' }}">Panduan</a>
            <a href="{{ route('troubleshoot.index') }}" class="flex items-center px-3 py-2.5 min-h-[44px] rounded-none text-xs font-extrabold uppercase tracking-[0.8px] hover:bg-[#1a2945] {{ request()->is('troubleshoot*') ? 'text-[#ffad20] bg-[#1a2945]' : 'text-slate-100' }}">Cek Gejala</a>
            <a href="{{ route('essentials.index') }}" class="flex items-center px-3 py-2.5 min-h-[44px] rounded-none text-xs font-extrabold uppercase tracking-[0.8px] hover:bg-[#1a2945] {{ request()->is('essentials*') ? 'text-[#ffad20] bg-[#1a2945]' : 'text-slate-100' }}">Peralatan</a>
            <a href="{{ route('community.index') }}" class="flex items-center px-3 py-2.5 min-h-[44px] rounded-none text-xs font-extrabold uppercase tracking-[0.8px] hover:bg-[#1a2945] {{ request()->is('community*') && !request()->is('community/guides*') ? 'text-[#ffad20] bg-[#1a2945]' : 'text-slate-100' }}">Komunitas</a>
            <a href="{{ route('service-centers.index') }}" class="flex items-center px-3 py-2.5 min-h-[44px] rounded-none text-xs font-extrabold uppercase tracking-[0.8px] hover:bg-[#1a2945] {{ request()->is('service-centers*') ? 'text-[#ffad20] bg-[#1a2945]' : 'text-slate-100' }}">Service Center</a>

            <div class="pt-3 mt-2 border-t border-[#243654] flex flex-wrap gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-none bg-white text-[#0b111e] text-xs uppercase tracking-wider font-extrabold">Akun Saya</a>
                    <a href="{{ route('community.guides.create') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-none border border-[#3d5073] text-white text-xs uppercase tracking-wider font-extrabold">Tulis Panduan</a>
                    <button
                        type="button"
                        @click="navOpen = false; $dispatch('open-fixlo-notifications', { trigger: $el })"
                        class="px-4 py-2.5 min-h-[44px] inline-flex items-center gap-2 rounded-none border border-[#3d5073] text-white text-xs uppercase tracking-wider font-extrabold"
                    >
                        <span>Notifikasi</span>
                        <span
                            x-show="notifUnread > 0"
                            x-text="notifUnread"
                            style="{{ (int) ($authUnreadNotificationsCount ?? 0) > 0 ? '' : 'display: none;' }}"
                            class="px-1.5 py-0.5 text-[10px] font-mono bg-[#ffad20] text-[#11161d] rounded-none"
                        >{{ (int) ($authUnreadNotificationsCount ?? 0) }}</span>
                    </button>
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-none bg-[#ffad20] text-[#11161d] text-xs uppercase tracking-wider font-extrabold">Panel Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 min-h-[44px] rounded-none border border-[#3d5073] text-[#c3cfdf] text-xs uppercase tracking-wider">Keluar</button>
                    </form>
                @else
                    <button type="button" @click="openAuthDrawer('login', $el)" class="px-5 py-2.5 min-h-[44px] inline-flex items-center rounded-none border border-[#3d5073] text-white text-xs uppercase tracking-wider font-extrabold">Masuk</button>
                    <button type="button" @click="openAuthDrawer('register', $el)" class="px-5 py-2.5 min-h-[44px] inline-flex items-center rounded-none bg-[#ffad20] text-[#0b111e] text-xs uppercase tracking-wider font-extrabold">Daftar</button>
                @endauth
            </div>
        </div>
    </header>

    <!-- Lapisan Gelap + Blur pada Konten Halaman saat Mega-Menu Panduan Aktif -->
    @if(isset($navCategories) && $navCategories->isNotEmpty())
        <div
            id="desktop-mega-backdrop"
            x-show="megaOpen"
            x-transition:enter="transition-opacity duration-[460ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-[320ms] ease-[cubic-bezier(0.4,0,0.2,1)]"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="closeMegaAll()"
            style="display: none;"
            aria-hidden="true"
            class="hidden lg:block fixed inset-x-0 top-16 bottom-0 z-30 bg-[#0b111e]/45 backdrop-blur-[5px]"
            :class="megaOpen ? 'pointer-events-auto' : 'pointer-events-none'"
        ></div>
    @endif

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-[#11161d] text-white border-t border-[#232d3b] py-11 mt-16">
        <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-7">
            <div class="space-y-2.5">
                <a href="{{ route('home') }}" class="inline-flex items-center hover:opacity-90 transition-opacity">
                    <x-fixlo-logo variant="white" class="h-7 w-auto" />
                </a>
                <p class="text-[13px] text-[#bac7da]">
                    Dokumentasi servis perangkat, cek gejala kerusakan, dan direktori pusat servis resmi.
                </p>
            </div>
            <div class="flex flex-wrap gap-x-6 gap-y-2 text-[13px] text-slate-200 font-semibold items-center">
                <a href="{{ route('guides.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Panduan</a>
                <a href="{{ route('troubleshoot.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Cek Gejala</a>
                <a href="{{ route('essentials.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Peralatan</a>
                <a href="{{ route('community.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Komunitas</a>
                <a href="{{ route('service-centers.index') }}" class="py-1 hover:text-[#ffad20] transition-colors">Service Center</a>
            </div>
        </div>
    </footer>

    @include('partials.auth-drawer')
    @include('partials.notification-manager')
    @include('partials.toast-alerts')

    <script>
        document.addEventListener('keydown', function (e) {
            if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;
            const tag = (document.activeElement && document.activeElement.tagName || '').toLowerCase();
            if (tag === 'input' || tag === 'textarea' || tag === 'select' || (document.activeElement && document.activeElement.isContentEditable)) return;
            const searchInput = document.getElementById('header-search-input');
            if (searchInput && searchInput.offsetParent !== null) {
                e.preventDefault();
                searchInput.focus();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
