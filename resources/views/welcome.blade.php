@extends('layouts.public')

@section('title', 'Fixlo - Dokumentasi Servis & Cek Gejala Perangkat')

@section('content')

<!-- Hero Banner Foto HD Berganti-ganti dengan Overlay Gelap (Kontras Terpisah dari Navbar #0b111e) -->
<section
    aria-label="Sorotan utama Fixlo"
    class="relative w-full rounded-none bg-[#1c2430] text-white overflow-hidden border-b border-[#dfe4ec]"
    x-data="{
        activeSlide: 0,
        paused: false,
        timer: null,
        slides: [
            { label: '01 Teknisi Servis' },
            { label: '02 Modul & Perkakas' },
            { label: '03 Perbaikan Mandiri' }
        ],
        init() {
            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                this.paused = true;
                return;
            }
            this.startLoop();
        },
        startLoop() {
            clearInterval(this.timer);
            this.timer = setInterval(() => {
                if (!this.paused) {
                    this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                }
            }, 5500);
        },
        goTo(index) {
            this.activeSlide = index;
            if (!this.paused) {
                this.startLoop();
            }
        },
        togglePause() {
            this.paused = !this.paused;
        }
    }"
>
    <!-- Lapisan Foto Latar HD (16:9) -->
    <div class="absolute inset-0">
        <img
            src="{{ asset('images/hero/hero-technician.jpg') }}"
            alt="Teknisi memperbaiki papan sirkuit handphone menggunakan obeng presisi dan pinset ESD"
            width="1376"
            height="768"
            fetchpriority="high"
            class="absolute inset-0 w-full h-full object-cover object-center transition-opacity duration-700"
            :class="activeSlide === 0 ? 'opacity-100' : 'opacity-0'"
        >
        <img
            src="{{ asset('images/hero/hero-high-angle.jpg') }}"
            alt="Tampilan atas perangkat laptop dan handphone terbuka di atas alas kerja beserta perkakas servis"
            width="1376"
            height="768"
            class="absolute inset-0 w-full h-full object-cover object-center transition-opacity duration-700"
            :class="activeSlide === 1 ? 'opacity-100' : 'opacity-0'"
        >
        <img
            src="{{ asset('images/hero/hero-over-shoulder.jpg') }}"
            alt="Sudut pandang perbaikan mandiri konsol menggunakan obeng presisi dan panduan skematik"
            width="1376"
            height="768"
            class="absolute inset-0 w-full h-full object-cover object-center transition-opacity duration-700"
            :class="activeSlide === 2 ? 'opacity-100' : 'opacity-0'"
        >

        <!-- Scrim Gelap Terukur (Menjamin Kontras Teks Putih >= 11:1 sekaligus Foto Tetap Terlihat Jelas) -->
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/30"></div>
    </div>

    <!-- Konten Utama Hero (Tanpa Kotak Jalur Kerja, Tanpa Search Bar Duplikat, Tanpa Akses Cepat) -->
    <div class="relative z-10 w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-12 pt-16 sm:pt-20 lg:pt-24 pb-10 sm:pb-12">
        <div class="max-w-[680px] space-y-5">
            <p class="uppercase font-extrabold tracking-[1.6px] text-[11px] text-[#ffbf50]">
                Panduan perbaikan teknis terbuka
            </p>
            <h1 class="text-3xl sm:text-5xl lg:text-[54px] font-extrabold text-white tracking-[-0.03em] leading-[1.08]">
                Perbaiki perangkatmu dengan instruksi yang terukur.
            </h1>
            <p class="text-sm sm:text-base text-slate-100 leading-relaxed max-w-xl">
                Telusuri prosedur pembongkaran berdasarkan model perangkat, kenali gejala kerusakan sebelum membongkar, atau temukan pusat servis resmi terdekat.
            </p>

            <!-- Pengganti Search Bar di Hero: Tombol Aksi Utama Siku Tegas (0px) -->
            <div class="pt-3 flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('guides.index') }}"
                    class="px-6 py-3.5 min-h-[46px] inline-flex items-center justify-center rounded-none bg-[#ffad20] hover:bg-[#ffc04d] text-[#0b111e] font-extrabold text-xs sm:text-[13px] uppercase tracking-[0.9px] transition-colors"
                >
                    Telusuri Panduan Perangkat
                </a>
                <a
                    href="{{ route('troubleshoot.index') }}"
                    class="px-6 py-3.5 min-h-[46px] inline-flex items-center justify-center rounded-none bg-black/50 hover:bg-black/75 border border-white/80 text-white font-extrabold text-xs sm:text-[13px] uppercase tracking-[0.9px] transition-colors"
                >
                    Mulai Cek Gejala
                </a>
            </div>
        </div>

        <!-- Kontrol Slide Foto + Tombol Jeda (Aksesibilitas R-39) -->
        <div class="mt-12 sm:mt-16 pt-4 border-t border-white/20 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Pilih foto sorotan">
                <template x-for="(slide, idx) in slides" :key="idx">
                    <button
                        type="button"
                        @click="goTo(idx)"
                        :aria-current="activeSlide === idx ? 'true' : 'false'"
                        class="px-3.5 py-2 min-h-[44px] rounded-none text-xs font-extrabold uppercase tracking-wider border transition-colors"
                        :class="activeSlide === idx
                            ? 'bg-[#ffad20] border-[#ffad20] text-[#0b111e]'
                            : 'bg-black/45 hover:bg-black/70 border-white/35 text-white'"
                        x-text="slide.label"
                    ></button>
                </template>
            </div>

            <button
                type="button"
                @click="togglePause()"
                :aria-pressed="paused.toString()"
                class="px-3.5 py-2 min-h-[44px] inline-flex items-center gap-2 rounded-none bg-black/45 hover:bg-black/70 border border-white/35 text-xs font-bold text-white uppercase tracking-wider transition-colors"
            >
                <span x-text="paused ? 'Putar Slide' : 'Jeda Slide'">Jeda Slide</span>
            </button>
        </div>
    </div>
</section>

<!-- Seksi 1: Katalog Kategori Melebar (1360px, Rata Kiri Tegas) -->
<section class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-12 sm:py-14">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 pb-3 border-b border-[#dfe4ec]">
        <div>
            <p class="uppercase font-extrabold tracking-[1.5px] text-[11px] text-[#7c4a00] mb-1">Katalog Perangkat</p>
            <h2 class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] tracking-tight">
                Pilih jenis perangkat yang ingin diperbaiki
            </h2>
        </div>
        <a href="{{ route('guides.index') }}" class="text-sm font-extrabold text-[#245cd7] hover:underline whitespace-nowrap py-1">
            Buka seluruh direktori perangkat
        </a>
    </div>

    @if($categories->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($categories as $category)
                @php $guideCount = (int) ($publishedGuideCounts[$category->id] ?? 0); @endphp
                <a href="{{ route('guides.category', $category->slug) }}" class="group border border-[#dfe4ec] hover:border-[#101a2c] rounded-[3px] bg-white overflow-hidden flex flex-col justify-between transition-colors">
                    <div class="h-[125px] sm:h-[135px] border-b border-[#e8ecf2]">
                        <x-schematic-placeholder :slug="$category->slug" label="SKEMATIK" />
                    </div>
                    <div class="p-3.5">
                        <h3 class="text-[15px] font-extrabold text-[#101a2c] group-hover:text-[#245cd7]">
                            {{ $category->name }}
                        </h3>
                        <p class="mt-0.5 text-xs text-[#4b5668] font-medium">
                            {{ $category->devices_count }} model · {{ $guideCount }} panduan
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="border border-[#dfe4ec] rounded-[3px] p-8 text-center text-sm text-[#4b5668]">
            Belum ada kategori perangkat terdaftar.
        </div>
    @endif
</section>

<!-- Seksi 2: Pita Full-Bleed Abu Teknis dengan Proporsi Asimetris 7:5 (1220px) -->
<section class="w-full bg-[#f4f6f9] border-y border-[#dfe4ec] py-12">
    <div class="w-full max-w-[1220px] mx-auto px-4 sm:px-8 grid grid-cols-1 lg:grid-cols-12 gap-6">

        <article class="lg:col-span-7 p-7 sm:p-8 bg-[#101a2c] text-white rounded-[3px] flex flex-col items-start justify-between">
            <div>
                <span class="uppercase font-extrabold tracking-[1.5px] text-[11px] text-[#ffbf50]">
                    Pemeriksaan Gejala Awal
                </span>
                <h2 class="mt-2.5 text-xl sm:text-2xl font-extrabold tracking-tight">
                    Belum yakin komponen mana yang bermasalah?
                </h2>
                <p class="mt-2 mb-6 text-sm sm:text-[15px] text-[#c3cfdf] leading-relaxed max-w-xl">
                    Jawab 2 sampai 3 pertanyaan terstruktur untuk mengetahui apakah kerusakan aman ditangani mandiri atau berisiko tinggi dan sebaiknya dibawa ke teknisi.
                </p>
            </div>
            <a href="{{ route('troubleshoot.index') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-none bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-xs sm:text-sm uppercase tracking-wider transition-colors">
                Mulai cek gejala
            </a>
        </article>

        <article class="lg:col-span-5 p-7 sm:p-8 bg-white border border-[#cfd6e0] rounded-[3px] flex flex-col items-start justify-between">
            <div>
                <span class="uppercase font-extrabold tracking-[1.5px] text-[11px] text-[#7c4a00]">
                    Jaringan Teknisi Resmi
                </span>
                <h2 class="mt-2.5 text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight">
                    Perangkat masih garansi atau risiko tinggi?
                </h2>
                <p class="mt-2 mb-6 text-sm sm:text-[15px] text-[#4b5668] leading-relaxed">
                    Cek peta lokasi pusat servis resmi dan authorized berdasarkan merek serta kota terdekatmu{{ $serviceCenterCount > 0 ? ' (' . $serviceCenterCount . ' lokasi terverifikasi)' : '' }}.
                </p>
            </div>
            <a href="{{ route('service-centers.index') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-none bg-[#101a2c] hover:bg-slate-800 text-white font-extrabold text-xs sm:text-sm uppercase tracking-wider transition-colors">
                Cari service center
            </a>
        </article>

    </div>
</section>

<!-- Seksi 3: Panduan Perbaikan Pilihan (1360px) -->
@if($recentGuides->isNotEmpty())
    <section class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-12 sm:py-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 pb-3 border-b border-[#dfe4ec]">
            <div>
                <p class="uppercase font-extrabold tracking-[1.5px] text-[11px] text-[#7c4a00] mb-1">Prosedur Terverifikasi</p>
                <h2 class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] tracking-tight">
                    Panduan perbaikan terbaru
                </h2>
            </div>
            <a href="{{ route('repair-guides.index') }}" class="text-sm font-extrabold text-[#245cd7] hover:underline whitespace-nowrap py-1">
                Lihat semua panduan
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($recentGuides as $guide)
                @include('partials.guide-card', ['guide' => $guide, 'variant' => $loop->index + 1, 'showSummary' => true])
            @endforeach
        </div>
    </section>
@endif

<!-- Seksi 4: Self-Service Essentials (Lebar Proporsional 1280px) -->
<section class="w-full border-t border-[#dfe4ec] bg-white py-12 sm:py-14">
    <div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6 pb-3 border-b border-[#dfe4ec]">
            <div>
                <p class="uppercase font-extrabold tracking-[1.5px] text-[11px] text-[#7c4a00] mb-1">
                    Self-Service Essentials
                </p>
                <h2 class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] tracking-tight">
                    Siapkan peralatan kerja yang tepat
                </h2>
                <p class="mt-1 text-sm text-[#4b5668]">
                    Kenali fungsi setiap perkakas presisi sebelum mulai membuka baut atau klip perangkat.
                </p>
            </div>
            <a href="{{ route('essentials.index') }}" class="text-sm font-extrabold text-[#245cd7] hover:underline whitespace-nowrap py-1">
                Semua peralatan servis
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($essentials as $tool)
                @php $toolImg = \App\Support\MediaStorage::url($tool->image); @endphp
                <article class="border border-[#dfe4ec] hover:border-[#101a2c] rounded-[3px] bg-white flex flex-col justify-between transition-colors">
                    <div>
                        <div class="h-[130px] bg-[#f1f4f8] border-b border-[#e8ecf2] flex items-center justify-center overflow-hidden p-3">
                            @if($toolImg)
                                <img src="{{ $toolImg }}" alt="{{ $tool->name }}" width="220" height="120" loading="lazy" class="w-full h-full object-contain">
                            @else
                                <x-tool-illustration :slug="$tool->slug" class="w-full h-28" />
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-[15px] font-extrabold text-[#101a2c]">
                                {{ $tool->name }}
                            </h3>
                            <p class="mt-1.5 text-[13px] text-[#4b5668] line-clamp-2 leading-relaxed">
                                {{ $tool->description ?? 'Perkakas kerja dasar untuk membantu pembongkaran perangkat secara aman.' }}
                            </p>
                        </div>
                    </div>
                    <div class="px-4 pb-3.5 pt-2.5 border-t border-[#e8ecf2]">
                        <a href="{{ route('essentials.show', $tool->slug) }}" class="text-xs font-extrabold text-[#245cd7] hover:underline">
                            Lihat panduan terkait ({{ $tool->guides_count }})
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- Seksi 5: Pita Kontribusi Komunitas (Full-Bleed Band) -->
<section class="w-full bg-[#f4f6f9] border-t border-[#dfe4ec] py-10">
    <div class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="max-w-2xl">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight">
                Bagikan pengalaman perbaikanmu bersama komunitas Fixlo
            </h2>
            <p class="mt-1.5 text-sm text-[#4b5668] leading-relaxed">
                Tulis panduan langkah demi langkah untuk model perangkat yang sudah terdaftar. Setiap kiriman kontributor akan melalui peninjauan Admin sebelum terbit ke publik.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3 flex-shrink-0">
            <a href="{{ route('community.guides.create') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-none bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-xs sm:text-sm uppercase tracking-wider transition-colors">
                Tulis panduan
            </a>
            <a href="{{ route('community.index') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-none bg-white hover:bg-[#e9edf3] border border-[#cfd6e0] text-[#101a2c] font-extrabold text-xs sm:text-sm uppercase tracking-wider transition-colors">
                Halaman komunitas
            </a>
        </div>
    </div>
</section>

@endsection
