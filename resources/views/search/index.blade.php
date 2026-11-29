@extends('layouts.public')

@section('title', 'Hasil Pencarian: ' . ($query ?: 'Fixlo'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">
    <div class="max-w-3xl mx-auto text-center space-y-4">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Pencarian Fixlo</h1>
        <form action="{{ route('search') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
            <label for="search-page-input" class="sr-only">Kata kunci pencarian</label>
            <input
                id="search-page-input"
                type="search"
                name="q"
                value="{{ $query }}"
                placeholder="Cari perangkat, model, gejala, panduan, perkakas, atau kota..."
                class="flex-1 border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 placeholder-slate-500 bg-white"
            >
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 min-h-[44px] rounded-lg text-sm transition-colors">
                Cari
            </button>
        </form>
    </div>

    @if($query !== '')
        <div class="space-y-10">
            <h2 class="text-xl font-bold text-slate-900 border-b border-slate-200 pb-3">
                Hasil pencarian untuk: <span class="text-blue-700">"{{ $query }}"</span>
            </h2>

            <!-- Perangkat -->
            <section class="space-y-3">
                <h3 class="text-base font-bold text-slate-900">Perangkat ({{ $devices->count() }})</h3>
                @if($devices->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($devices as $device)
                            <a href="{{ route('devices.show', $device->slug) }}" class="bg-white p-5 rounded-2xl border border-slate-200 hover:border-blue-500 block group transition-colors">
                                <span class="text-xs font-bold text-blue-700 uppercase">{{ $device->brand?->name ?? 'Merek' }}</span>
                                <h4 class="font-bold text-slate-900 group-hover:text-blue-600 mt-1">{{ $device->name }}</h4>
                                <p class="text-xs text-slate-600 mt-1">Model {{ $device->model_number ?? '-' }}</p>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-600">Tidak ada perangkat yang cocok.</p>
                @endif
            </section>

            <!-- Diagnosa -->
            @if($flows->isNotEmpty())
                <section class="space-y-3">
                    <h3 class="text-base font-bold text-slate-900">Alur Diagnosa ({{ $flows->count() }})</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($flows as $flow)
                            <a href="{{ route('troubleshoot.flow', ['flow_slug' => $flow->slug, 'restart' => 1]) }}" class="bg-white p-5 rounded-2xl border border-slate-200 hover:border-blue-500 block group transition-colors">
                                <h4 class="font-bold text-slate-900 group-hover:text-blue-600 mb-1">{{ $flow->name }}</h4>
                                <p class="text-xs text-slate-600">{{ $flow->description }}</p>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Panduan -->
            <section class="space-y-3">
                <h3 class="text-base font-bold text-slate-900">Panduan Servis ({{ $guides->count() }})</h3>
                @if($guides->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($guides as $guide)
                            <a href="{{ route('repair-guides.show', $guide->slug) }}" class="bg-white p-5 rounded-2xl border border-slate-200 hover:border-blue-500 block group transition-colors">
                                <h4 class="font-bold text-slate-900 group-hover:text-blue-600 mb-1">{{ $guide->title }}</h4>
                                <p class="text-xs text-slate-600 line-clamp-2">{{ $guide->summary }}</p>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-600">Tidak ada panduan servis yang cocok.</p>
                @endif
            </section>

            <!-- Perkakas, Suku Cadang, dan Service Center -->
            @if($tools->isNotEmpty() || $parts->isNotEmpty() || $centers->isNotEmpty())
                <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @if($tools->isNotEmpty())
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 space-y-2">
                            <h3 class="text-sm font-bold text-slate-900">Perkakas Terkait</h3>
                            <ul class="space-y-1.5 text-sm text-slate-700">
                                @foreach($tools as $tool)
                                    <li><span class="font-semibold">{{ $tool->name }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if($parts->isNotEmpty())
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 space-y-2">
                            <h3 class="text-sm font-bold text-slate-900">Suku Cadang Terkait</h3>
                            <ul class="space-y-1.5 text-sm text-slate-700">
                                @foreach($parts as $part)
                                    <li><span class="font-semibold">{{ $part->name }}</span></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if($centers->isNotEmpty())
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 space-y-2">
                            <h3 class="text-sm font-bold text-slate-900">Service Center</h3>
                            <ul class="space-y-2 text-xs text-slate-700">
                                @foreach($centers as $center)
                                    <li>
                                        <a href="{{ route('service-centers.index', ['q' => $center->city]) }}" class="font-bold text-blue-700 hover:underline">{{ $center->name }}</a>
                                        <span class="block text-slate-600">{{ $center->city }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </section>
            @endif
        </div>
    @else
        <div class="text-center text-slate-600 text-sm py-12 bg-white rounded-2xl border border-slate-200">
            Ketik nama gadget, kode model, atau masalah kerusakan pada kolom pencarian di atas.
        </div>
    @endif
</div>
@endsection
