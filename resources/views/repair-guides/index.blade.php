@extends('layouts.public')

@section('title', 'Semua Panduan Perbaikan - Fixlo')

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-6">

    <div class="pt-10 sm:pt-12 pb-7">
        <nav aria-label="Breadcrumb" class="text-[13px] text-[#556070] mb-5 flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('guides.index') }}" class="font-bold text-[#245cd7] hover:underline">Panduan</a>
            <span aria-hidden="true">/</span>
            <span>Semua Panduan</span>
        </nav>
        <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
            Semua panduan perbaikan
        </h1>
        <p class="mt-2 text-sm sm:text-[15px] text-[#556070]">
            Instruksi langkah demi langkah lengkap dengan daftar peralatan, suku cadang, dan catatan keselamatan.
        </p>
    </div>

    <form action="{{ route('repair-guides.index') }}" method="GET" class="flex flex-wrap gap-3 mb-7">
        <div class="flex-1 min-w-[220px]">
            <label for="guide-q" class="sr-only">Cari judul panduan</label>
            <input id="guide-q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari panduan, contoh: ganti baterai, bersihkan kipas" class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#d8dee7] rounded-lg bg-white text-sm text-[#101a2c] placeholder-[#556070]">
        </div>
        <div>
            <label for="guide-cat" class="sr-only">Kategori</label>
            <select id="guide-cat" name="category" class="px-3.5 py-2.5 min-h-[44px] border border-[#d8dee7] rounded-lg bg-white text-sm text-[#101a2c]">
                <option value="">Semua perangkat</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="guide-diff" class="sr-only">Kesulitan</label>
            <select id="guide-diff" name="difficulty" class="px-3.5 py-2.5 min-h-[44px] border border-[#d8dee7] rounded-lg bg-white text-sm text-[#101a2c]">
                <option value="">Semua tingkat</option>
                <option value="easy" {{ request('difficulty') === 'easy' ? 'selected' : '' }}>Mudah</option>
                <option value="moderate" {{ request('difficulty') === 'moderate' ? 'selected' : '' }}>Sedang</option>
                <option value="advanced" {{ request('difficulty') === 'advanced' ? 'selected' : '' }}>Sulit</option>
            </select>
        </div>
        <button type="submit" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-[#ffad20] hover:bg-[#f3a112] text-[#142033] font-bold text-sm transition-colors">
            Cari
        </button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($guides as $guide)
            @include('partials.guide-card', ['guide' => $guide, 'variant' => $loop->index, 'showSummary' => true])
        @empty
            <div class="col-span-full py-12 text-center border border-[#e4e8ee] rounded-xl space-y-2">
                <p class="font-bold text-[#101a2c] text-sm">Belum ada panduan servis yang cocok dengan filter ini.</p>
                <a href="{{ route('repair-guides.index') }}" class="inline-block text-xs font-bold text-[#245cd7] hover:underline">Tampilkan semua panduan</a>
            </div>
        @endforelse
    </div>

    @if($guides->hasPages())
        <div class="mt-8">{{ $guides->links() }}</div>
    @endif

</div>
@endsection
