@extends('layouts.public')

@section('title', 'Diagnosa Kerusakan - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">
    <div>
        <span class="inline-block text-xs font-bold uppercase tracking-wider text-blue-700 mb-1">Cek Gejala Cepat</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Cek Gejala Kerusakan Gadget</h1>
        <p class="mt-2 text-slate-700 text-sm sm:text-base max-w-3xl">Jawab 2 sampai 3 pertanyaan singkat untuk melihat apakah kerusakan aman diperbaiki sendiri lewat Panduan Servis atau lebih aman dibawa ke Service Center Resmi.</p>
    </div>

    <form action="{{ route('troubleshoot.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 bg-white p-4 rounded-2xl border border-slate-200">
        <div class="sm:col-span-6">
            <label for="troubleshoot-q" class="sr-only">Cari gejala kerusakan</label>
            <input id="troubleshoot-q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari gejala, contoh: baterai boros, mati total, layar bergaris" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div class="sm:col-span-4">
            <label for="troubleshoot-cat" class="sr-only">Filter kategori</label>
            <select id="troubleshoot-cat" name="category" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="">Semua Kategori Gadget</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 min-h-[44px] px-4 rounded-lg text-sm transition-colors">
                Filter
            </button>
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <ul class="divide-y divide-slate-200">
            @forelse($flows as $flow)
                <li>
                    <a href="{{ route('troubleshoot.flow', ['flow_slug' => $flow->slug, 'restart' => 1]) }}" class="block hover:bg-slate-50 p-5 sm:p-6 transition-colors group">
                        <div class="flex items-center justify-between gap-4">
                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    @if($flow->device)
                                        <span class="px-2.5 py-0.5 rounded bg-blue-50 text-blue-800 font-bold">{{ $flow->device->name }}</span>
                                    @elseif($flow->deviceCategory)
                                        <span class="px-2.5 py-0.5 rounded bg-slate-100 text-slate-800 font-bold">{{ $flow->deviceCategory->name }}</span>
                                    @endif
                                    <span class="text-slate-600 font-semibold">{{ $flow->questions_count }} pertanyaan</span>
                                </div>
                                <h2 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{{ $flow->name }}</h2>
                                <p class="text-xs sm:text-sm text-slate-600">{{ $flow->description ?? 'Mulai tanya-jawab singkat untuk melihat kemungkinan penyebab dan panduan perbaikannya.' }}</p>
                            </div>
                            <span class="text-xs sm:text-sm font-bold text-blue-700 flex-shrink-0">Mulai</span>
                        </div>
                    </a>
                </li>
            @empty
                <li class="p-12 text-center space-y-2">
                    <p class="font-semibold text-slate-700">Belum ada alur diagnosa yang cocok.</p>
                    <p class="text-xs text-slate-600">Ubah kata kunci pencarian atau tambahkan alur diagnosa melalui panel Admin.</p>
                </li>
            @endforelse
        </ul>
    </div>

    @if($flows->hasPages())
        <div class="mt-6">
            {{ $flows->links() }}
        </div>
    @endif
</div>
@endsection
