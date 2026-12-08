@extends('layouts.public')

@section('title', 'Cek Gejala Perangkat - Fixlo')

@section('content')

<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-8 sm:py-10">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-3 flex flex-wrap items-center gap-1.5 font-semibold">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <span>Cek Gejala</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight leading-tight">
            Apa masalah perangkatmu?
        </h1>
        <p class="mt-1.5 text-sm sm:text-[15px] text-[#4b5668] max-w-2xl">
            Pemeriksaan awal membantu memilih tindakan yang lebih aman sebelum membongkar perangkat. Bukan diagnosis pasti.
        </p>

        <form action="{{ route('troubleshoot.index') }}" method="GET" class="mt-5 flex flex-wrap gap-2.5">
            <div class="flex-1 min-w-[220px]">
                <label for="troubleshoot-q" class="sr-only">Cari gejala kerusakan</label>
                <input
                    id="troubleshoot-q"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari gejala, contoh: baterai boros, cepat panas, layar berkedip"
                    class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-[3px] bg-white text-sm text-[#101a2c] placeholder-[#4b5668]"
                >
            </div>
            <div>
                <label for="troubleshoot-cat" class="sr-only">Filter jenis perangkat</label>
                <select id="troubleshoot-cat" name="category" class="px-3.5 py-2.5 min-h-[44px] border border-[#cfd6e0] rounded-[3px] bg-white text-sm text-[#101a2c]">
                    <option value="">Semua perangkat</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-5 py-2.5 min-h-[44px] rounded-[3px] bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
                Cari
            </button>
        </form>
    </div>
</div>

<div class="w-full max-w-[1280px] mx-auto px-4 sm:px-8 py-8 sm:py-10">

    <div class="border border-[#dfe4ec] rounded-[3px] divide-y divide-[#dfe4ec] bg-white">
        @forelse($flows as $flow)
            @php $catSlug = $flow->deviceCategory?->slug ?? $flow->device?->category?->slug ?? 'handphone'; @endphp
            <div class="p-4 sm:p-5 flex items-center gap-4 hover:bg-[#f8fafc] transition-colors">
                <div class="hidden sm:grid w-[50px] h-[50px] rounded-[3px] border border-[#dfe4ec] bg-[#f4f6f9] place-items-center text-[#101a2c] flex-shrink-0">
                    <x-gadget-icon :slug="$catSlug" class="w-6 h-6" />
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        @if($flow->device)
                            <span class="inline-block bg-[#f1f4f8] border border-[#dfe4ec] text-[#3e4a5c] text-[11px] font-extrabold px-2 py-0.5 rounded-[2px]">{{ $flow->device->name }}</span>
                        @elseif($flow->deviceCategory)
                            <span class="inline-block bg-[#f1f4f8] border border-[#dfe4ec] text-[#3e4a5c] text-[11px] font-extrabold px-2 py-0.5 rounded-[2px]">{{ $flow->deviceCategory->name }}</span>
                        @endif
                        <span class="text-xs text-[#4b5668] font-semibold">{{ $flow->questions_count }} pertanyaan</span>
                    </div>
                    <h2 class="text-base sm:text-lg font-extrabold text-[#101a2c]">
                        {{ $flow->name }}
                    </h2>
                    <p class="mt-0.5 text-xs sm:text-sm text-[#4b5668]">
                        {{ $flow->description ?? 'Pemeriksaan bertahap untuk mengenali kemungkinan penyebab kerusakan dan langkah aman berikutnya.' }}
                    </p>
                </div>

                <a
                    href="{{ route('troubleshoot.flow', ['flow_slug' => $flow->slug, 'restart' => 1]) }}"
                    class="px-4 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-[3px] bg-[#101a2c] hover:bg-slate-800 text-white font-extrabold text-xs sm:text-[13px] transition-colors flex-shrink-0"
                >
                    Mulai
                </a>
            </div>
        @empty
            <div class="p-10 text-center space-y-2">
                <p class="font-extrabold text-sm text-[#101a2c]">Belum ada pemeriksaan gejala yang cocok.</p>
                <a href="{{ route('troubleshoot.index') }}" class="inline-block text-xs font-extrabold text-[#245cd7] hover:underline">Tampilkan semua daftar gejala</a>
            </div>
        @endforelse
    </div>

    @if($flows->hasPages())
        <div class="mt-8">{{ $flows->links() }}</div>
    @endif

</div>
@endsection
