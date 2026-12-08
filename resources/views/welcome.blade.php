@extends('layouts.public')

@section('title', 'Fixlo - Panduan Perbaikan & Cek Gejala Perangkat')

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-4">

    <!-- Hero Section -->
    <section class="mt-6 sm:mt-7 bg-[#f2f5f8] rounded-[18px] overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[340px] lg:min-h-[400px]">
        <div class="lg:col-span-7 p-6 sm:p-10 lg:py-12 lg:pl-12 lg:pr-4 self-center">
            <p class="uppercase font-extrabold tracking-[1.6px] text-[11px] text-[#866000]">
                Panduan perbaikan untuk semua
            </p>
            <h1 class="mt-3.5 text-3xl sm:text-5xl lg:text-[54px] font-extrabold text-[#101a2c] tracking-[-0.04em] leading-[1.08] max-w-[620px]">
                Perbaiki sendiri.<br>Lebih percaya diri.
            </h1>
            <p class="mt-4 text-sm sm:text-base text-[#556070] leading-relaxed max-w-xl">
                Temukan panduan servis, kenali kerusakan, dan rawat perangkatmu bersama komunitas Fixlo.
            </p>

            <form action="{{ route('search') }}" method="GET" role="search" class="mt-6 flex items-center p-1.5 bg-white border border-[#dce2e9] rounded-[10px] gap-1.5 max-w-[520px]">
                <label for="hero-search-input" class="sr-only">Cari perangkat, gejala, atau panduan</label>
                <input
                    id="hero-search-input"
                    type="search"
                    name="q"
                    placeholder="Cari model, gejala, atau panduan..."
                    class="min-w-0 flex-1 border-0 px-3 py-2.5 text-sm sm:text-[15px] text-[#101a2c] placeholder-[#556070] bg-white focus:ring-0"
                >
                <button type="submit" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-[#ffad20] hover:bg-[#f3a112] text-[#142033] font-bold text-sm transition-colors">
                    Cari
                </button>
            </form>

            <div class="mt-3.5 text-[13px] text-[#556070] flex flex-wrap items-center gap-x-2 gap-y-1">
                <span>Populer:</span>
                @foreach($popularDevices as $popDevice)
                    <a href="{{ route('guides.model', [$popDevice->category->slug, $popDevice->brand->slug, $popDevice->slug]) }}" class="font-bold text-[#245cd7] hover:underline py-0.5">
                        {{ $popDevice->name }}
                    </a>
                    <span aria-hidden="true">·</span>
                @endforeach
                <a href="{{ route('troubleshoot.index') }}" class="font-bold text-[#245cd7] hover:underline py-0.5">
                    Baterai boros
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 self-center min-w-0 max-h-[240px] sm:max-h-[300px] lg:max-h-none overflow-hidden">
            <x-redesign-hero-art />
        </div>
    </section>

    <!-- Kategori Perangkat -->
    <section class="pt-12 sm:pt-[52px]">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-5">
            <div>
                <h2 class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] tracking-tight">
                    Perangkat apa yang ingin kamu perbaiki?
                </h2>
                <p class="mt-1 text-sm sm:text-[15px] text-[#556070]">
                    Pilih jenis perangkat untuk menemukan panduan yang sesuai.
                </p>
            </div>
            <a href="{{ route('guides.index') }}" class="text-sm font-bold text-[#245cd7] hover:underline whitespace-nowrap py-1">
                Semua perangkat
            </a>
        </div>

        @if($categories->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
                @foreach($categories as $category)
                    @php $guideCount = (int) ($publishedGuideCounts[$category->id] ?? 0); @endphp
                    <a href="{{ route('guides.category', $category->slug) }}" class="group block min-w-0 transition-transform hover:-translate-y-0.5">
                        <div class="h-[120px] sm:h-[145px] bg-[#f5f7fa] rounded-xl flex items-center justify-center overflow-hidden">
                            <x-device-art :slug="$category->slug" />
                        </div>
                        <h3 class="mt-3 text-base font-bold text-[#101a2c] group-hover:text-[#245cd7]">
                            {{ $category->name }}
                        </h3>
                        <p class="mt-0.5 text-[13px] text-[#556070]">
                            {{ $category->devices_count }} model · {{ $guideCount }} panduan
                        </p>
                    </a>
                @endforeach
            </div>
        @else
            <div class="border border-[#e4e8ee] rounded-xl p-8 text-center text-sm text-[#556070]">
                Belum ada kategori perangkat terdaftar.
            </div>
        @endif
    </section>

    <!-- Dua Kartu Fitur: Cek Gejala & Service Center -->
    <section class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-5">
        <article class="p-7 bg-[#101a2c] text-white rounded-xl flex flex-col items-start">
            <span class="uppercase font-extrabold tracking-[1.6px] text-[11px] text-[#ffbf50]">
                Cek gejala
            </span>
            <h2 class="mt-3 text-xl sm:text-[23px] font-extrabold tracking-tight">
                Tidak tahu bagian mana yang rusak?
            </h2>
            <p class="mt-2 mb-5 text-sm sm:text-[15px] text-[#bac7da] leading-relaxed">
                Jawab beberapa pertanyaan singkat untuk menentukan langkah pemeriksaan berikutnya secara lebih aman.
            </p>
            <a href="{{ route('troubleshoot.index') }}" class="mt-auto px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-[#ffad20] hover:bg-[#f3a112] text-[#142033] font-bold text-sm transition-colors">
                Mulai cek gejala
            </a>
        </article>

        <article class="p-7 bg-[#f7f8fa] border border-[#e4e8ee] rounded-xl flex flex-col items-start">
            <span class="uppercase font-extrabold tracking-[1.6px] text-[11px] text-[#866000]">
                Bantuan teknisi
            </span>
            <h2 class="mt-3 text-xl sm:text-[23px] font-extrabold text-[#101a2c] tracking-tight">
                Lebih aman ditangani profesional?
            </h2>
            <p class="mt-2 mb-5 text-sm sm:text-[15px] text-[#556070] leading-relaxed">
                Temukan pusat servis resmi dan authorized sesuai merek serta lokasi perangkatmu{{ $serviceCenterCount > 0 ? ' (' . $serviceCenterCount . ' lokasi terverifikasi)' : '' }}.
            </p>
            <a href="{{ route('service-centers.index') }}" class="mt-auto px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-white hover:bg-[#f1f3f6] border border-[#cdd5df] text-[#101a2c] font-bold text-sm transition-colors">
                Cari service center
            </a>
        </article>
    </section>

    <!-- Panduan Perbaikan Pilihan -->
    @if($recentGuides->isNotEmpty())
        <section class="pt-12 sm:pt-[52px]">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] tracking-tight">
                        Panduan perbaikan pilihan
                    </h2>
                    <p class="mt-1 text-sm sm:text-[15px] text-[#556070]">
                        Mulai dengan panduan sesuai kebutuhan perangkatmu.
                    </p>
                </div>
                <a href="{{ route('repair-guides.index') }}" class="text-sm font-bold text-[#245cd7] hover:underline whitespace-nowrap py-1">
                    Semua panduan
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($recentGuides as $guide)
                    @include('partials.guide-card', ['guide' => $guide, 'variant' => $loop->index + 1])
                @endforeach
            </div>
        </section>
    @endif

    <!-- Peralatan Servis (Self-Service Essentials) -->
    <section class="pt-12 sm:pt-[52px]">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-5">
            <div>
                <p class="uppercase font-extrabold tracking-[1.6px] text-[11px] text-[#866000] mb-1">
                    Self-Service Essentials
                </p>
                <h2 class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] tracking-tight">
                    Siapkan peralatan yang tepat
                </h2>
                <p class="mt-1 text-sm sm:text-[15px] text-[#556070]">
                    Kenali fungsi alat sebelum membongkar perangkat.
                </p>
            </div>
            <a href="{{ route('essentials.index') }}" class="text-sm font-bold text-[#245cd7] hover:underline whitespace-nowrap py-1">
                Semua peralatan
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($essentials as $tool)
                @php $toolImg = \App\Support\MediaStorage::url($tool->image); @endphp
                <article class="border border-[#e4e8ee] rounded-xl p-4 bg-white flex flex-col justify-between">
                    <div>
                        <div class="h-[125px] bg-[#f5f7fa] rounded-xl flex items-center justify-center overflow-hidden p-2">
                            @if($toolImg)
                                <img src="{{ $toolImg }}" alt="{{ $tool->name }}" width="220" height="120" loading="lazy" class="w-full h-full object-contain">
                            @else
                                <x-tool-illustration :slug="$tool->slug" class="w-full h-28" />
                            @endif
                        </div>
                        <h3 class="mt-3.5 text-base font-bold text-[#101a2c]">
                            {{ $tool->name }}
                        </h3>
                        <p class="mt-1 text-[13px] text-[#556070] line-clamp-2 leading-relaxed">
                            {{ $tool->description ?? 'Peralatan dasar untuk membantu proses pembongkaran perangkat secara aman.' }}
                        </p>
                    </div>
                    <div class="mt-3 pt-2.5 border-t border-[#e4e8ee]">
                        <a href="{{ route('essentials.show', $tool->slug) }}" class="text-[13px] font-bold text-[#245cd7] hover:underline">
                            Lihat panduan terkait ({{ $tool->guides_count }})
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Banner Komunitas -->
    <section class="pt-12 sm:pt-[52px]">
        <div class="bg-[#f5f7fa] rounded-xl p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight">
                    Perbaikan lebih mudah bersama komunitas.
                </h2>
                <p class="mt-1 text-sm sm:text-[15px] text-[#556070]">
                    Bagikan panduan perbaikanmu kepada pengguna lain, atau lihat ruang diskusi komunitas yang sedang disiapkan.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 flex-shrink-0">
                <a href="{{ route('community.guides.create') }}" class="px-4 py-3 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-white hover:bg-[#eef1f5] border border-[#cdd5df] text-[#101a2c] font-bold text-sm transition-colors">
                    Tulis panduan
                </a>
                <a href="{{ route('community.index') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-[#101a2c] hover:bg-slate-800 text-white font-bold text-sm transition-colors">
                    Jelajahi komunitas
                </a>
            </div>
        </div>
    </section>

</div>
@endsection
