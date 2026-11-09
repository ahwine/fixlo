@extends('layouts.public')

@section('title', 'Hasil Pencarian: ' . ($query ?? '') . ' - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">
    <div class="max-w-3xl mx-auto text-center space-y-4">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Pencarian Fixlo</h1>
        <form action="/search" method="GET" class="flex gap-2">
            <input 
                type="text" 
                name="q" 
                value="{{ $query }}" 
                placeholder="Cari perangkat, masalah, atau panduan..." 
                class="flex-1 border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-slate-400 bg-white"
            >
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-lg text-sm transition-colors shadow-sm">
                Cari
            </button>
        </form>
    </div>

    @if($query)
        <div class="space-y-10 pt-4">
            <h2 class="text-xl font-bold text-slate-900 border-b border-slate-200 pb-3">
                Hasil pencarian untuk: <span class="text-blue-600">"{{ $query }}"</span>
            </h2>

            <!-- Perangkat -->
            <div class="space-y-4">
                <h3 class="text-base font-bold text-slate-800">Perangkat ({{ $devices->count() }})</h3>
                @if($devices->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($devices as $device)
                            <a href="/devices/d/{{ $device->slug }}" class="bg-white p-5 rounded-2xl shadow-sm hover:shadow-md border border-slate-200 block group transition-all">
                                <span class="text-xs font-bold text-blue-600 uppercase">{{ $device->brand?->name ?? 'Merek' }}</span>
                                <h4 class="font-bold text-slate-900 group-hover:text-blue-600 mt-1">{{ $device->name }}</h4>
                                <p class="text-xs text-slate-400 mt-1">Model {{ $device->model_number ?? '-' }}</p>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-400 italic">Tidak ada perangkat yang cocok.</p>
                @endif
            </div>

            <!-- Panduan -->
            <div class="space-y-4">
                <h3 class="text-base font-bold text-slate-800">Panduan Servis ({{ $guides->count() }})</h3>
                @if($guides->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($guides as $guide)
                            <a href="/repair-guides/{{ $guide->slug }}" class="bg-white p-5 rounded-2xl shadow-sm hover:shadow-md border border-slate-200 block group transition-all">
                                <h4 class="font-bold text-slate-900 group-hover:text-blue-600 mb-1">{{ $guide->title }}</h4>
                                <p class="text-xs text-slate-500 line-clamp-2">{{ $guide->summary }}</p>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-400 italic">Tidak ada panduan servis yang cocok.</p>
                @endif
            </div>
        </div>
    @else
        <div class="text-center text-slate-400 text-sm py-16">
            Ketik kata kunci di atas untuk mencari perangkat atau panduan.
        </div>
    @endif
</div>
@endsection
