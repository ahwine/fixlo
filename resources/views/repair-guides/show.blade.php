@extends('layouts.public')

@section('title', $guide->title . ' - Fixlo')

@section('content')
@php
    $diffLabel = match ($guide->difficulty) {
        'easy' => 'Mudah',
        'moderate' => 'Sedang',
        default => 'Sulit',
    };
    $riskLabel = match ($guide->risk_level) {
        'high' => 'Tinggi',
        'medium' => 'Sedang',
        default => 'Rendah',
    };
    $catSlug = $guide->device?->category?->slug ?? 'handphone';
    $firstStepImage = $guide->steps->first()?->resolvedImages()[0] ?? null;
    $coverImg = \App\Support\MediaStorage::url($guide->device?->image) ?? $firstStepImage;
    $totalSteps = $guide->steps->count();
@endphp

<div
    x-data="{
        completedSteps: [],
        lightboxSrc: null,
        lightboxCaption: '',
        openLightbox(src, caption) {
            this.lightboxSrc = src;
            this.lightboxCaption = caption || '';
        },
        closeLightbox() {
            this.lightboxSrc = null;
            this.lightboxCaption = '';
        }
    }"
    @keydown.escape.window="if (lightboxSrc) closeLightbox()"
>
    <!-- Pita Header Panduan Kompak Bergaya Referensi 2-Kolom (0px Sharp) -->
    <div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
        <div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-7 sm:py-9">
            <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-4 flex flex-wrap items-center gap-1.5 font-semibold">
                <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.index') }}" class="font-bold text-[#245cd7] hover:underline">Panduan</a>
                @if($guide->device && $guide->device->category && $guide->device->brand)
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('guides.category', $guide->device->category->slug) }}" class="font-bold text-[#245cd7] hover:underline">{{ $guide->device->category->name }}</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('guides.brand', [$guide->device->category->slug, $guide->device->brand->slug]) }}" class="font-bold text-[#245cd7] hover:underline">{{ $guide->device->brand->name }}</a>
                    @if($guide->device->series && $guide->device->series_slug)
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('guides.series', [$guide->device->category->slug, $guide->device->brand->slug, $guide->device->series_slug]) }}" class="font-bold text-[#245cd7] hover:underline">{{ $guide->device->series }}</a>
                    @endif
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('guides.model', [$guide->device->category->slug, $guide->device->brand->slug, $guide->device->slug]) }}" class="font-bold text-[#245cd7] hover:underline">{{ $guide->device->name }}</a>
                @endif
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex items-start gap-4 sm:gap-5 min-w-0">
                    <div class="hidden sm:flex w-[112px] h-[84px] flex-shrink-0 border border-[#cfd6e0] bg-white overflow-hidden items-center justify-center">
                        @if($coverImg)
                            <img src="{{ $coverImg }}" alt="{{ $guide->title }}" width="112" height="84" fetchpriority="high" class="w-full h-full object-cover">
                        @else
                            <x-schematic-placeholder :slug="$catSlug" label="" />
                        @endif
                    </div>

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            @if($guide->is_community)
                                <span class="inline-block bg-[#fff3db] border border-[#f2d291] text-[#7c4a00] text-[11px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-none">
                                    Kontribusi Komunitas
                                </span>
                            @else
                                <span class="inline-block bg-[#11161d] text-white text-[11px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-none">
                                    Panduan Resmi Fixlo
                                </span>
                            @endif
                            @if($guide->device)
                                <span class="inline-block bg-white border border-[#cfd6e0] text-[#3e4a5c] text-[11px] font-bold px-2.5 py-0.5 rounded-none">
                                    {{ $guide->device->name }}{{ $guide->device->model_number ? ' (' . $guide->device->model_number . ')' : '' }}
                                </span>
                            @endif
                        </div>

                        <h1 class="text-2xl sm:text-[32px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
                            {{ $guide->title }}
                        </h1>

                        <div class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs sm:text-[13px] text-[#4b5668] font-semibold">
                            <span>Kesulitan: <strong class="text-[#101a2c]">{{ $diffLabel }}</strong></span>
                            <span>Durasi: <strong class="text-[#101a2c]">{{ $guide->estimated_minutes ?? 30 }} menit</strong></span>
                            <span>Risiko: <strong class="text-[#101a2c]">{{ $riskLabel }}</strong></span>
                            <span><strong class="text-[#101a2c]">{{ $totalSteps }}</strong> langkah</span>
                            @if($guide->author)
                                <span>Penulis: <strong class="text-[#101a2c]">{{ $guide->author->name }}</strong></span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Utama Header -->
                <div class="flex flex-wrap items-center gap-2.5 flex-shrink-0">
                    @if($canEdit)
                        <a href="{{ route('community.guides.edit', $guide->id) }}" class="px-4 py-2.5 min-h-[42px] inline-flex items-center justify-center rounded-none bg-white hover:bg-[#e9edf3] border border-[#cfd6e0] text-[#101a2c] font-extrabold text-xs uppercase tracking-[0.7px] transition-colors">
                            Edit Panduan
                        </a>
                    @endif
                    @auth
                        <form action="{{ route('repair-guides.save', $guide->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2.5 min-h-[42px] rounded-none border font-extrabold text-xs uppercase tracking-[0.7px] transition-colors {{ $isSaved ? 'bg-[#fff3db] border-[#e5c174] text-[#7c4a00]' : 'bg-white hover:bg-[#e9edf3] border-[#cfd6e0] text-[#101a2c]' }}">
                                {{ $isSaved ? 'Tersimpan' : 'Simpan Panduan' }}
                            </button>
                        </form>
                        <form action="{{ route('repair-guides.history', $guide->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="px-4 py-2.5 min-h-[42px] rounded-none bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-xs uppercase tracking-[0.7px] transition-colors">
                                Tandai Selesai
                            </button>
                        </form>
                    @else
                        <button
                            type="button"
                            @click="$dispatch('open-auth-drawer', { mode: 'login' })"
                            class="px-4 py-2.5 min-h-[42px] inline-flex items-center justify-center rounded-none bg-white hover:bg-[#e9edf3] border border-[#cfd6e0] text-[#101a2c] font-extrabold text-xs uppercase tracking-[0.7px] transition-colors"
                        >
                            Simpan Panduan
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-8 sm:py-10 space-y-10">

        @if($guide->status !== 'published')
            <div class="p-4 rounded-none bg-[#fff8eb] border-l-4 border-[#d97706] border-y border-r border-[#e5c174] text-[#6e4200] text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <p class="font-extrabold">Pratinjau Panduan (Status: {{ $guide->status === 'pending' ? 'Menunggu Persetujuan Admin' : ucfirst($guide->status) }})</p>
                    <p class="text-xs mt-0.5">Panduan ini belum tampil ke publik sampai disetujui oleh Admin.</p>
                </div>
                @if($canEdit)
                    <a href="{{ route('community.guides.edit', $guide->id) }}" class="px-4 py-2 min-h-[42px] inline-flex items-center rounded-none bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-xs uppercase tracking-[0.7px] self-start transition-colors">
                        Lanjut Edit
                    </a>
                @endif
            </div>
        @endif

        <!-- Baris 1: Pendahuluan & Daftar Kebutuhan (2 Kolom Editorial Seperti Referensi) -->
        <section aria-label="Pendahuluan dan kebutuhan alat" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 space-y-4">
                <h2 class="text-lg sm:text-xl font-extrabold text-[#101a2c] tracking-tight pb-2 border-b border-[#dfe4ec]">
                    Pendahuluan &amp; Keselamatan
                </h2>

                @if($guide->summary)
                    <p class="text-sm sm:text-[15px] text-[#101a2c] leading-relaxed">
                        {{ $guide->summary }}
                    </p>
                @endif

                @if($guide->prerequisites)
                    <div class="bg-[#f4f6f9] border border-[#dfe4ec] p-4 rounded-none text-[13px] sm:text-sm text-[#3e4a5c] leading-relaxed">
                        <strong class="text-[#101a2c] uppercase text-xs tracking-wider block mb-1">Persiapan Awal</strong>
                        {{ $guide->prerequisites }}
                    </div>
                @endif

                @if($guide->warnings)
                    <div class="bg-[#fff8eb] border-l-4 border-[#d97706] border-y border-r border-[#e5c174] p-4 rounded-none text-[13px] sm:text-sm text-[#6e4200] leading-relaxed">
                        <strong class="uppercase text-xs tracking-wider block mb-1">Peringatan Keselamatan</strong>
                        {{ $guide->warnings }}
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-5 bg-[#f8fafc] border border-[#dfe4ec] rounded-none p-5 sm:p-6 space-y-5">
                <div>
                    <div class="flex items-center justify-between gap-2 pb-2 border-b border-[#dfe4ec]">
                        <h2 class="text-xs font-extrabold uppercase tracking-[0.9px] text-[#101a2c]">
                            Alat yang Diperlukan ({{ $guide->tools->count() }})
                        </h2>
                        <a href="{{ route('essentials.index') }}" class="text-xs font-extrabold text-[#245cd7] hover:underline">
                            Semua alat
                        </a>
                    </div>
                    @if($guide->tools->isNotEmpty())
                        <ul class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2 text-[13px]">
                            @foreach($guide->tools as $tool)
                                <li class="flex items-start gap-2">
                                    <span class="w-1.5 h-1.5 bg-[#101a2c] mt-2 flex-shrink-0" aria-hidden="true"></span>
                                    <a href="{{ route('essentials.show', $tool->slug) }}" class="font-bold text-[#101a2c] hover:text-[#245cd7] hover:underline">
                                        {{ $tool->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-2.5 text-[13px] text-[#4b5668]">Tidak memerlukan peralatan khusus.</p>
                    @endif
                </div>

                @if($guide->parts->isNotEmpty())
                    <div class="pt-4 border-t border-[#dfe4ec]">
                        <h2 class="text-xs font-extrabold uppercase tracking-[0.9px] text-[#101a2c] pb-2 border-b border-[#dfe4ec]">
                            Suku Cadang ({{ $guide->parts->count() }})
                        </h2>
                        <ul class="mt-3 space-y-1.5 text-[13px] text-[#101a2c] font-bold">
                            @foreach($guide->parts as $part)
                                <li class="flex items-start gap-2">
                                    <span class="w-1.5 h-1.5 bg-[#ffad20] mt-2 flex-shrink-0" aria-hidden="true"></span>
                                    <span>{{ $part->name }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="pt-4 border-t border-[#dfe4ec] flex flex-wrap items-center justify-between gap-3 text-xs font-extrabold">
                    <a href="{{ route('service-centers.index', ['brand' => $guide->device?->brand_id]) }}" class="text-[#245cd7] hover:underline">
                        Cari Service Center Resmi
                    </a>
                    <a href="{{ route('troubleshoot.index') }}" class="text-[#3e4a5c] hover:text-[#101a2c] hover:underline">
                        Cek Gejala Awal
                    </a>
                </div>
            </aside>
        </section>

        <!-- Baris 2: Prosedur Langkah Demi Langkah Berbasis Foto 2-Kolom (Gaya Referensi) -->
        <section aria-label="Langkah perbaikan">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b-2 border-[#101a2c]">
                <div>
                    <p class="uppercase font-extrabold tracking-[1.4px] text-[11px] text-[#7c4a00] mb-0.5">Prosedur Pembongkaran &amp; Pemasangan</p>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight">
                        Langkah demi Langkah ({{ $totalSteps }} Tahap)
                    </h2>
                </div>
                @if($totalSteps > 0)
                    <div class="flex items-center gap-3">
                        <div class="w-32 sm:w-44 h-2 bg-[#e5e9f0] overflow-hidden" aria-hidden="true">
                            <div
                                class="h-full bg-[#ffad20] transition-all duration-200"
                                :style="'width: ' + Math.round((completedSteps.length / {{ $totalSteps }}) * 100) + '%'"
                            ></div>
                        </div>
                        <span class="text-xs font-mono font-extrabold text-[#101a2c]">
                            <span x-text="completedSteps.length">0</span>/{{ $totalSteps }} selesai
                        </span>
                    </div>
                @endif
            </div>

            @forelse($guide->steps as $index => $step)
                @php
                    $stepNum = $step->step_number ?? ($index + 1);
                    $stepImages = $step->resolvedImages();
                    $rawLines = preg_split('/\r\n|\r|\n/', trim((string) $step->content)) ?: [];
                    $bulletLines = collect($rawLines)
                        ->map(fn ($l) => trim(ltrim($l, "-*• \t")))
                        ->filter()
                        ->values();
                    if ($bulletLines->count() === 1) {
                        $sentences = preg_split('/(?<=[.!?])\s+(?=[A-Z0-9])/', $bulletLines->first()) ?: [];
                        if (count($sentences) > 1) {
                            $bulletLines = collect($sentences)->map(fn ($s) => trim($s))->filter()->values();
                        }
                    }
                @endphp

                <article
                    id="langkah-{{ $stepNum }}"
                    x-data="{ activeImg: 0 }"
                    class="border-b border-[#dfe4ec] py-8 sm:py-10"
                >
                    <!-- Header Langkah -->
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div class="flex items-center gap-3">
                            <span class="px-2.5 py-1 bg-[#11161d] text-white font-mono text-xs font-extrabold uppercase tracking-wider">
                                Langkah {{ $stepNum }}
                            </span>
                            <h3 class="text-lg sm:text-xl font-extrabold text-[#101a2c] tracking-tight">
                                {{ $step->title }}
                            </h3>
                        </div>

                        <label class="fixlo-card-interactive inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.6px] text-[#3e4a5c] px-3.5 py-2 min-h-[42px] sm:min-h-[36px]">
                            <input
                                type="checkbox"
                                value="{{ $step->id }}"
                                x-model="completedSteps"
                                class="rounded-none border-[#94a3b8] text-[#11161d] focus:ring-[#11161d] h-4 w-4"
                            >
                            <span>Selesai</span>
                        </label>
                    </div>

                    <!-- Grid 2-Kolom Utama: Foto Besar Kiri + Thumbnail & Bullet Instruksi Kanan -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                        <!-- Kolom Kiri: Foto Utama Langkah (4:3, Klik untuk Perbesar) -->
                        <div class="lg:col-span-7">
                            @if(!empty($stepImages))
                                <div class="border border-[#dfe4ec] bg-[#f4f6f9] overflow-hidden">
                                    @foreach($stepImages as $imgIdx => $imgUrl)
                                        <button
                                            type="button"
                                            x-show="activeImg === {{ $imgIdx }}"
                                            @if($imgIdx > 0) style="display: none;" @endif
                                            @click="openLightbox(@js($imgUrl), @js('Langkah ' . $stepNum . ': ' . $step->title))"
                                            aria-label="Perbesar foto Langkah {{ $stepNum }}: {{ $step->title }}"
                                            class="group relative block w-full aspect-[4/3] bg-white overflow-hidden text-left"
                                        >
                                            <img
                                                src="{{ $imgUrl }}"
                                                alt="Langkah {{ $stepNum }} - {{ $step->title }} (Foto {{ $imgIdx + 1 }})"
                                                width="720"
                                                height="540"
                                                @if($index === 0 && $imgIdx === 0) fetchpriority="high" @else loading="lazy" @endif
                                                class="w-full h-full object-cover"
                                            >
                                            <span class="absolute bottom-2.5 right-2.5 px-2.5 py-1 bg-[#11161d]/85 text-white text-[11px] font-extrabold uppercase tracking-wider opacity-0 group-hover:opacity-100 group-focus-visible:opacity-100 transition-opacity">
                                                Perbesar Foto
                                            </span>
                                        </button>
                                    @endforeach
                                </div>
                            @else
                                <div class="aspect-[4/3] max-h-[340px] w-full border border-[#dfe4ec] bg-[#f1f4f8] overflow-hidden">
                                    <x-schematic-placeholder :slug="$catSlug" label="BELUM ADA FOTO LANGKAH" />
                                </div>
                            @endif
                        </div>

                        <!-- Kolom Kanan: Strip Thumbnail Sudut Foto + Instruksi Poin Berwarna -->
                        <div class="lg:col-span-5 space-y-5">
                            @if(count($stepImages) > 1)
                                <div class="grid grid-cols-3 gap-2.5" role="group" aria-label="Pilihan sudut foto Langkah {{ $stepNum }}">
                                    @foreach($stepImages as $thumbIdx => $thumbUrl)
                                        <button
                                            type="button"
                                            @click="activeImg = {{ $thumbIdx }}"
                                            @mouseenter="activeImg = {{ $thumbIdx }}"
                                            :aria-pressed="(activeImg === {{ $thumbIdx }}).toString()"
                                            aria-label="Tampilkan foto {{ $thumbIdx + 1 }} untuk Langkah {{ $stepNum }}"
                                            class="relative aspect-[4/3] overflow-hidden bg-white border-2 transition-colors"
                                            :class="activeImg === {{ $thumbIdx }} ? 'border-[#101a2c]' : 'border-[#dfe4ec] hover:border-[#94a3b8]'"
                                        >
                                            <img
                                                src="{{ $thumbUrl }}"
                                                alt="Sudut {{ $thumbIdx + 1 }} Langkah {{ $stepNum }}"
                                                width="180"
                                                height="135"
                                                loading="lazy"
                                                class="w-full h-full object-cover"
                                            >
                                            <span
                                                x-show="activeImg === {{ $thumbIdx }}"
                                                aria-hidden="true"
                                                class="absolute bottom-0 inset-x-0 h-[3px] bg-[#ffad20]"
                                            ></span>
                                        </button>
                                    @endforeach
                                </div>
                            @endif

                            <ul class="space-y-3 text-sm sm:text-[15px] text-[#101a2c] leading-relaxed">
                                @foreach($bulletLines as $line)
                                    <li class="flex items-start gap-3">
                                        <span class="w-2 h-2 bg-[#101a2c] mt-2 flex-shrink-0" aria-hidden="true"></span>
                                        <span>{{ $line }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            @if($step->warning)
                                <div class="bg-[#fff8eb] border-l-4 border-[#d97706] border-y border-r border-[#e5c174] p-4 rounded-none text-xs sm:text-[13px] text-[#6e4200] leading-relaxed">
                                    <div class="flex items-start gap-2.5">
                                        <span class="w-2 h-2 bg-[#d97706] mt-1.5 flex-shrink-0" aria-hidden="true"></span>
                                        <div>
                                            <strong class="uppercase tracking-wider text-[11px] block mb-0.5">Perhatian Keselamatan</strong>
                                            {{ $step->warning }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="border-b border-[#dfe4ec] py-10 text-sm text-[#4b5668]">
                    Langkah-langkah detail untuk panduan ini sedang dilengkapi.
                </div>
            @endforelse
        </section>

        <!-- Pita Penutup & Tindak Lanjut -->
        <section class="bg-[#f4f6f9] border border-[#dfe4ec] p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base sm:text-lg font-extrabold text-[#101a2c]">
                    Selesai mengikuti prosedur atau butuh bantuan teknisi?
                </h2>
                <p class="mt-1 text-xs sm:text-sm text-[#4b5668]">
                    Catat progres perbaikan ke riwayat akunmu atau temukan pusat servis resmi terdekat jika menemukan kerusakan berat.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 flex-shrink-0">
                @auth
                    <form action="{{ route('repair-guides.history', $guide->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="px-5 py-2.5 min-h-[44px] rounded-none bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-xs uppercase tracking-[0.8px] transition-colors">
                            Simpan ke Riwayat
                        </button>
                    </form>
                @endauth
                <a href="{{ route('service-centers.index', ['brand' => $guide->device?->brand_id]) }}" class="px-5 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-none bg-[#11161d] hover:bg-[#1f2937] text-white font-extrabold text-xs uppercase tracking-[0.8px] transition-colors">
                    Cari Service Center
                </a>
            </div>
        </section>

        @if($relatedGuides->isNotEmpty())
            <section class="pt-4">
                <h2 class="text-lg sm:text-xl font-extrabold text-[#101a2c] tracking-tight mb-4 pb-2 border-b border-[#dfe4ec]">
                    Panduan lain untuk perangkat ini
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach($relatedGuides as $rg)
                        <a href="{{ route('repair-guides.show', $rg->slug) }}" class="fixlo-card-interactive p-4 group">
                            <h3 class="text-sm font-extrabold text-[#101a2c] group-hover:text-[#245cd7] transition-colors">{{ $rg->title }}</h3>
                            <p class="text-xs text-[#4b5668] mt-1">{{ $rg->estimated_minutes ?? 30 }} menit</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <!-- Modal Lightbox Perbesar Foto Langkah (Aksesibel Keyboard & Escape) -->
    <div
        x-show="lightboxSrc"
        style="display: none;"
        role="dialog"
        aria-modal="true"
        :aria-label="lightboxCaption"
        @click.self="closeLightbox()"
        class="fixed inset-0 z-50 bg-[#0b111e]/85 flex items-center justify-center p-4 sm:p-8"
    >
        <div class="relative max-w-4xl w-full bg-white border border-[#cfd6e0] shadow-2xl">
            <div class="px-4 py-3 bg-[#11161d] text-white flex items-center justify-between gap-4">
                <p class="text-xs sm:text-sm font-extrabold truncate" x-text="lightboxCaption"></p>
                <button
                    type="button"
                    @click="closeLightbox()"
                    aria-label="Tutup pratinjau foto"
                    class="w-9 h-9 inline-flex items-center justify-center bg-[#1e293b] hover:bg-[#334155] text-white text-sm font-extrabold"
                >
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="bg-[#f4f6f9] flex items-center justify-center max-h-[78vh] overflow-hidden">
                <img :src="lightboxSrc" :alt="lightboxCaption" class="max-h-[78vh] w-auto object-contain">
            </div>
        </div>
    </div>
</div>
@endsection
