@extends('layouts.public')

@section('title', 'Semua Panduan - Fixlo')

@section('content')

<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-8 sm:py-10">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-3 flex flex-wrap items-center gap-1.5 font-semibold">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('guides.index') }}" class="font-bold text-[#245cd7] hover:underline">Panduan</a>
            <span aria-hidden="true">/</span>
            <span>Semua Panduan</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight leading-tight">
            Semua panduan perbaikan
        </h1>
        <p class="mt-1.5 text-sm sm:text-[15px] text-[#4b5668]">
            Instruksi langkah demi langkah lengkap dengan daftar peralatan, suku cadang, dan catatan keselamatan.
        </p>

        <form action="{{ route('repair-guides.index') }}" method="GET" class="mt-5 flex flex-wrap gap-2.5">
            <div class="flex-1 min-w-[220px]">
                <label for="guide-q" class="sr-only">Cari judul panduan</label>
                <input id="guide-q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari panduan, contoh: ganti baterai, bersihkan kipas" class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-none bg-white text-sm text-[#101a2c] placeholder-[#4b5668]">
            </div>
            <div class="w-full sm:w-auto sm:min-w-[205px]">
                <label for="guide-cat" class="sr-only">Kategori</label>
                <x-fixlo-select
                    id="guide-cat"
                    name="category"
                    placeholder="Semua perangkat"
                    label="Kategori perangkat"
                    size="lg"
                    :value="request('category')"
                    :options="$categories"
                />
            </div>
            <div class="w-full sm:w-auto sm:min-w-[175px]">
                <label for="guide-diff" class="sr-only">Kesulitan</label>
                <x-fixlo-select
                    id="guide-diff"
                    name="difficulty"
                    placeholder="Semua tingkat"
                    label="Tingkat kesulitan"
                    size="lg"
                    :value="request('difficulty')"
                    :options="[
                        'easy' => 'Mudah',
                        'moderate' => 'Sedang',
                        'advanced' => 'Sulit',
                    ]"
                />
            </div>
            <button type="submit" class="px-5 py-2.5 min-h-[44px] rounded-none bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
                Terapkan
            </button>
        </form>
    </div>
</div>

<div class="w-full max-w-[1360px] mx-auto px-4 sm:px-8 py-10">

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($guides as $guide)
            @include('partials.guide-card', ['guide' => $guide, 'variant' => $loop->index, 'showSummary' => true])
        @empty
            <div class="col-span-full py-12 text-center border border-[#dfe4ec] rounded-none space-y-2">
                <p class="font-extrabold text-[#101a2c] text-sm">Belum ada panduan servis yang cocok dengan filter ini.</p>
                <a href="{{ route('repair-guides.index') }}" class="inline-block text-xs font-extrabold text-[#245cd7] hover:underline">Tampilkan semua panduan</a>
            </div>
        @endforelse
    </div>

    @if($guides->hasPages())
        <div class="mt-8">{{ $guides->links() }}</div>
    @endif

</div>
@endsection
