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
                <input id="guide-q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari panduan, contoh: ganti baterai, bersihkan kipas" class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-[3px] bg-white text-sm text-[#101a2c] placeholder-[#4b5668]">
            </div>
            <div>
                <label for="guide-cat" class="sr-only">Kategori</label>
                <select id="guide-cat" name="category" class="pl-3.5 pr-10 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-[3px] bg-white text-sm text-[#101a2c]">
                    <option value="">Semua perangkat</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="guide-diff" class="sr-only">Kesulitan</label>
                <select id="guide-diff" name="difficulty" class="pl-3.5 pr-10 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-[3px] bg-white text-sm text-[#101a2c]">
                    <option value="">Semua tingkat</option>
                    <option value="easy" {{ request('difficulty') === 'easy' ? 'selected' : '' }}>Mudah</option>
                    <option value="moderate" {{ request('difficulty') === 'moderate' ? 'selected' : '' }}>Sedang</option>
                    <option value="advanced" {{ request('difficulty') === 'advanced' ? 'selected' : '' }}>Sulit</option>
                </select>
            </div>
            <button type="submit" class="px-5 py-2.5 min-h-[44px] rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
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
            <div class="col-span-full py-12 text-center border border-[#dfe4ec] rounded-[3px] space-y-2">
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
