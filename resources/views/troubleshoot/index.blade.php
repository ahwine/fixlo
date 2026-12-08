@extends('layouts.public')

@section('title', 'Cek Gejala Perangkat - Fixlo')

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-6">

    <div class="pt-10 sm:pt-12 pb-7">
        <nav aria-label="Breadcrumb" class="text-[13px] text-[#556070] mb-5 flex flex-wrap items-center gap-1.5">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <span>Cek Gejala</span>
        </nav>
        <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
            Apa masalah perangkatmu?
        </h1>
        <p class="mt-2 text-sm sm:text-[15px] text-[#556070] max-w-2xl">
            Pemeriksaan awal membantu memilih tindakan yang lebih aman. Bukan diagnosis pasti.
        </p>
    </div>

    <form action="{{ route('troubleshoot.index') }}" method="GET" class="flex flex-wrap gap-3 mb-6">
        <div class="flex-1 min-w-[220px]">
            <label for="troubleshoot-q" class="sr-only">Cari gejala kerusakan</label>
            <input
                id="troubleshoot-q"
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari gejala, contoh: baterai boros, cepat panas, layar berkedip"
                class="w-full px-3.5 py-2.5 min-h-[44px] border border-[#d8dee7] rounded-lg bg-white text-sm text-[#101a2c] placeholder-[#556070]"
            >
        </div>
        <div>
            <label for="troubleshoot-cat" class="sr-only">Filter jenis perangkat</label>
            <select id="troubleshoot-cat" name="category" class="px-3.5 py-2.5 min-h-[44px] border border-[#d8dee7] rounded-lg bg-white text-sm text-[#101a2c]">
                <option value="">Semua perangkat</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-5 py-2.5 min-h-[44px] rounded-lg bg-[#ffad20] hover:bg-[#f3a112] text-[#142033] font-bold text-sm transition-colors">
            Cari
        </button>
    </form>

    <div class="border-t border-[#e4e8ee]">
        @forelse($flows as $flow)
            @php $catSlug = $flow->deviceCategory?->slug ?? $flow->device?->category?->slug ?? 'handphone'; @endphp
            <div class="py-5 border-b border-[#e4e8ee] flex items-center gap-4">
                <div class="hidden sm:grid w-[54px] h-[54px] rounded-[10px] bg-[#f5f7fa] place-items-center text-[#101a2c] flex-shrink-0">
                    <x-gadget-icon :slug="$catSlug" class="w-6 h-6" />
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        @if($flow->device)
                            <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2 py-0.5 rounded-[5px]">{{ $flow->device->name }}</span>
                        @elseif($flow->deviceCategory)
                            <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2 py-0.5 rounded-[5px]">{{ $flow->deviceCategory->name }}</span>
                        @endif
                        <span class="text-xs text-[#556070] font-medium">{{ $flow->questions_count }} pertanyaan</span>
                    </div>
                    <h2 class="text-base sm:text-lg font-bold text-[#101a2c]">
                        {{ $flow->name }}
                    </h2>
                    <p class="mt-0.5 text-xs sm:text-sm text-[#556070]">
                        {{ $flow->description ?? 'Pemeriksaan bertahap untuk mengenali kemungkinan penyebab kerusakan dan langkah aman berikutnya.' }}
                    </p>
                </div>

                <a
                    href="{{ route('troubleshoot.flow', ['flow_slug' => $flow->slug, 'restart' => 1]) }}"
                    class="px-4 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-white hover:bg-[#f5f7fa] border border-[#cdd5df] text-[#101a2c] font-bold text-[13px] transition-colors flex-shrink-0"
                >
                    Mulai
                </a>
            </div>
        @empty
            <div class="py-12 border-b border-[#e4e8ee] text-center space-y-2">
                <p class="font-bold text-sm text-[#101a2c]">Belum ada pemeriksaan gejala yang cocok.</p>
                <a href="{{ route('troubleshoot.index') }}" class="inline-block text-xs font-bold text-[#245cd7] hover:underline">Tampilkan semua daftar gejala</a>
            </div>
        @endforelse
    </div>

    @if($flows->hasPages())
        <div class="mt-8">{{ $flows->links() }}</div>
    @endif

</div>
@endsection
