@extends('layouts.public')

@section('title', 'Panduan Servis Mandiri - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">
    <div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Panduan Servis Mandiri</h1>
        <p class="mt-2 text-slate-700 text-sm sm:text-base">Instruksi langkah demi langkah lengkap dengan daftar perkakas, suku cadang, dan peringatan keselamatan.</p>
    </div>

    <form action="{{ route('repair-guides.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 bg-white p-4 rounded-2xl border border-slate-200">
        <div class="sm:col-span-5">
            <label for="guide-q" class="sr-only">Cari judul panduan</label>
            <input id="guide-q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari panduan, contoh: ganti baterai, bersihkan kipas" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div class="sm:col-span-3">
            <label for="guide-cat" class="sr-only">Kategori</label>
            <select id="guide-cat" name="category" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <label for="guide-diff" class="sr-only">Kesulitan</label>
            <select id="guide-diff" name="difficulty" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="">Semua Tingkat</option>
                <option value="easy" {{ request('difficulty') === 'easy' ? 'selected' : '' }}>Mudah</option>
                <option value="moderate" {{ request('difficulty') === 'moderate' ? 'selected' : '' }}>Sedang</option>
                <option value="advanced" {{ request('difficulty') === 'advanced' ? 'selected' : '' }}>Sulit</option>
            </select>
        </div>
        <div class="sm:col-span-2">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 min-h-[44px] px-4 rounded-lg text-sm transition-colors">
                Terapkan
            </button>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($guides as $guide)
            <a href="{{ route('repair-guides.show', $guide->slug) }}" class="bg-white rounded-2xl border border-slate-200 hover:border-blue-500 transition-colors p-6 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3 text-xs">
                        <span class="font-bold text-blue-700 uppercase">
                            {{ $guide->device?->name ?? 'Perangkat Umum' }}
                        </span>
                        @if($guide->difficulty === 'easy')
                            <span class="bg-emerald-100 text-emerald-800 font-bold px-2.5 py-0.5 rounded">Mudah</span>
                        @elseif($guide->difficulty === 'moderate')
                            <span class="bg-amber-100 text-amber-800 font-bold px-2.5 py-0.5 rounded">Sedang</span>
                        @else
                            <span class="bg-rose-100 text-rose-800 font-bold px-2.5 py-0.5 rounded">Sulit</span>
                        @endif
                    </div>
                    <h2 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors mb-2">
                        {{ $guide->title }}
                    </h2>
                    <p class="text-sm text-slate-600 line-clamp-2 mb-5 leading-relaxed">
                        {{ $guide->summary }}
                    </p>
                </div>
                <div class="pt-3 flex items-center justify-between text-xs text-slate-600 border-t border-slate-100">
                    <span class="font-semibold">{{ $guide->steps_count }} langkah</span>
                    <span class="font-bold text-slate-800">{{ $guide->estimated_minutes ? $guide->estimated_minutes . ' menit' : '30 menit' }}</span>
                </div>
            </a>
        @empty
            <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-slate-200 space-y-2">
                <p class="font-semibold text-slate-700">Belum ada panduan servis yang cocok dengan filter ini.</p>
                <a href="{{ route('repair-guides.index') }}" class="inline-block text-xs font-bold text-blue-700 hover:underline">Tampilkan semua panduan</a>
            </div>
        @endforelse
    </div>

    @if($guides->hasPages())
        <div class="mt-6">
            {{ $guides->links() }}
        </div>
    @endif
</div>
@endsection
