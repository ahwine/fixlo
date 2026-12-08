@extends('layouts.public')

@section('title', 'Fixlo - Dokumentasi Servis & Cek Gejala Perangkat')

@section('content')

<!-- Strip Sub-Bar Penuh (Lebar Mengikuti Header Fluid) -->
<div class="w-full bg-[#18263e] border-b border-[#263857] text-[#d5dfed] text-xs">
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-7 xl:px-12 py-2 flex flex-wrap items-center justify-between gap-2">
        <span class="font-semibold">Pusat dokumentasi perbaikan mandiri untuk Handphone, Tablet, Laptop, PC, Mac, dan Console.</span>
        <div class="flex items-center gap-4 font-bold">
            <a href="{{ route('community.guides.create') }}" class="text-[#ffad20] hover:underline">Tulis Panduan Baru</a>
            <span aria-hidden="true" class="text-[#566987]">|</span>
            <a href="{{ route('service-centers.index') }}" class="hover:text-white">Direktori Service Center</a>
        </div>
    </div>
</div>

<!-- Hero Banner Full-Bleed (0px Sharp, Mentok Kiri-Kanan, Tata Letak Asimetris) -->
<section class="w-full rounded-none bg-[#101a2c] text-white border-b border-[#1e2d47]">
    <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-12 py-11 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

        <div class="lg:col-span-7 space-y-5">
            <p class="uppercase font-extrabold tracking-[1.6px] text-[11px] text-[#ffbf50]">
                Panduan perbaikan teknis terbuka
            </p>
            <h1 class="text-3xl sm:text-5xl lg:text-[52px] font-extrabold text-white tracking-[-0.03em] leading-[1.08] max-w-[660px]">
                Perbaiki perangkatmu dengan instruksi yang terukur.
            </h1>
            <p class="text-sm sm:text-base text-[#c3cfdf] leading-relaxed max-w-2xl">
                Telusuri prosedur pembongkaran berdasarkan model perangkat, periksa gejala awal sebelum membongkar, atau temukan pusat servis resmi terdekat.
            </p>

            <form action="{{ route('search') }}" method="GET" role="search" class="pt-1 flex items-stretch bg-white rounded-[3px] p-1 gap-1 max-w-[560px]">
                <label for="hero-search-input" class="sr-only">Cari model perangkat, gejala, atau panduan</label>
                <input
                    id="hero-search-input"
                    type="search"
                    name="q"
                    placeholder="Masukkan model (misal iPhone 13, PS5), gejala, atau alat..."
                    class="min-w-0 flex-1 border-0 px-3 py-2.5 text-sm sm:text-[15px] text-[#101a2c] placeholder-[#4b5668] bg-white focus:ring-0"
                >
                <button type="submit" class="px-6 py-2.5 min-h-[44px] rounded-[2px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
                    Cari
                </button>
            </form>

            <div class="text-[13px] text-[#bac7da] flex flex-wrap items-center gap-x-2.5 gap-y-1">
                <span class="font-semibold text-slate-300">Akses cepat model:</span>
                @foreach($popularDevices as $popDevice)
                    <a href="{{ route('guides.model', [$popDevice->category->slug, $popDevice->brand->slug, $popDevice->slug]) }}" class="font-bold text-[#ffbf50] hover:underline py-0.5">
                        {{ $popDevice->name }}
                    </a>
                    <span aria-hidden="true" class="text-[#5a6d8a]">/</span>
                @endforeach
                <a href="{{ route('troubleshoot.index') }}" class="font-bold text-[#ffbf50] hover:underline py-0.5">
                    Diagnosa baterai boros
                </a>
            </div>
        </div>

        <!-- Panel Navigasi Teknis Kanan -->
        <div class="lg:col-span-5 bg-[#16243c] border border-[#2a3d5e] rounded-[3px] p-5 sm:p-6 space-y-3">
            <div class="pb-2 border-b border-[#253754] flex items-center justify-between">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[#ffbf50]">Jalur Kerja Fixlo</span>
                <span class="text-[11px] font-mono text-[#bac7da]">3 MODUL AKTIF</span>
            </div>

            <a href="{{ route('guides.index') }}" class="block p-3.5 rounded-[3px] bg-[#101a2c] hover:bg-[#1b2b47] border border-[#283a59] transition-colors">
                <span class="block text-sm font-extrabold text-white">01. Direktori Panduan per Model</span>
                <span class="block text-xs text-[#bac7da] mt-0.5">Urutan terstruktur: Kategori, Merek, Nomor Model, hingga Prosedur.</span>
            </a>

            <a href="{{ route('troubleshoot.index') }}" class="block p-3.5 rounded-[3px] bg-[#101a2c] hover:bg-[#1b2b47] border border-[#283a59] transition-colors">
                <span class="block text-sm font-extrabold text-white">02. Pemeriksaan Gejala Awal</span>
                <span class="block text-xs text-[#bac7da] mt-0.5">Kuesioner singkat untuk memetakan risiko sebelum membuka komponen.</span>
            </a>

            <a href="{{ route('service-centers.index') }}" class="block p-3.5 rounded-[3px] bg-[#101a2c] hover:bg-[#1b2b47] border border-[#283a59] transition-colors">
                <span class="block text-sm font-extrabold text-white">03. Peta Service Center Resmi</span>
                <span class="block text-xs text-[#bac7da] mt-0.5">
                    {{ $serviceCenterCount > 0 ? $serviceCenterCount . ' titik lokasi resmi & authorized terverifikasi.' : 'Direktori lokasi teknisi resmi berdasarkan kota dan merek.' }}
                </span>
            </a>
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
            <a href="{{ route('troubleshoot.index') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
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
                    Cek peta lokasi pusat servis resmi dan authorized berdasarkan merek serta kota terdekatmu.
                </p>
            </div>
            <a href="{{ route('service-centers.index') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-[#101a2c] hover:bg-slate-800 text-white font-extrabold text-sm transition-colors">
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
            <a href="{{ route('community.guides.create') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
                Tulis panduan
            </a>
            <a href="{{ route('community.index') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-white hover:bg-[#e9edf3] border border-[#cfd6e0] text-[#101a2c] font-extrabold text-sm transition-colors">
                Halaman komunitas
            </a>
        </div>
    </div>
</section>

@endsection
