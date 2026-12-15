@extends('layouts.public')

@section('title', $category->name . ' - Fixlo')

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 py-10 sm:py-12 space-y-8">
    <div class="space-y-3">
        <nav aria-label="Breadcrumb" class="flex items-center space-x-2 text-xs sm:text-sm text-slate-600 font-medium">
            <a href="{{ route('devices.index') }}" class="hover:text-blue-600">Perangkat</a>
            <span>/</span>
            <span class="text-slate-900 font-bold">{{ $category->name }}</span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $category->name }}</h1>
        <p class="text-slate-700 text-sm sm:text-base max-w-3xl">
            {{ $category->description ?? 'Daftar perangkat ' . strtolower($category->name) . ' beserta panduan perbaikan dan informasi kerusakannya.' }}
        </p>
    </div>

    @if($brands->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('devices.category', $category->slug) }}" class="px-3.5 py-2 min-h-[40px] inline-flex items-center rounded-none text-xs font-bold border {{ !request('brand') ? 'bg-[#101a2c] text-white border-[#101a2c]' : 'bg-white text-slate-700 border-slate-300 hover:bg-[#101a2c]/[0.045]' }}">
                Semua Merek
            </a>
            @foreach($brands as $brand)
                <a href="{{ route('devices.category', ['category_slug' => $category->slug, 'brand' => $brand->id]) }}" class="px-3.5 py-2 min-h-[40px] inline-flex items-center rounded-none text-xs font-bold border {{ (string) request('brand') === (string) $brand->id ? 'bg-[#101a2c] text-white border-[#101a2c]' : 'bg-white text-slate-700 border-slate-300 hover:bg-[#101a2c]/[0.045]' }}">
                    {{ $brand->name }}
                </a>
            @endforeach
        </div>
    @endif

    @if($devices->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($devices as $device)
                @php
                    $score = $device->overallRepairabilityScore();
                    $imgUrl = \App\Support\MediaStorage::url($device->image);
                @endphp
                <a href="{{ route('devices.show', $device->slug) }}" class="fixlo-card-interactive p-5 flex flex-col justify-between group">
                    <div>
                        <div class="fixlo-card-media aspect-[4/3] mb-4 bg-white flex items-center justify-center border border-[#e8ecf2]">
                            @if($imgUrl)
                                <img src="{{ $imgUrl }}" alt="{{ $device->name }}" width="360" height="270" loading="lazy" class="w-full h-full object-contain p-1.5 bg-white">
                            @else
                                <x-device-svg-illustration :category="$category->slug" :brand="$device->brand?->slug" />
                            @endif
                        </div>
                        <div class="text-xs font-bold text-blue-700 uppercase tracking-wider mb-1">{{ $device->brand?->name ?? 'Merek' }}</div>
                        <h2 class="text-lg font-bold text-slate-900 leading-tight group-hover:text-blue-600 transition-colors">{{ $device->name }}</h2>
                        <p class="text-xs text-slate-600 mt-1">Model {{ $device->model_number ?? '-' }} / Rilis {{ $device->release_year ?? '-' }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-600 font-medium">Kemudahan Servis</span>
                        <span class="font-bold text-blue-700">{{ $score !== null ? number_format($score, 1) . ' / 10' : 'Info dasar' }}</span>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-6">
            {{ $devices->links() }}
        </div>
    @else
        <div class="text-center py-12 bg-white rounded-[3px] border border-slate-200 space-y-2">
            <h2 class="text-lg font-bold text-slate-900">Perangkat belum tersedia</h2>
            <p class="text-sm text-slate-600">Belum ada model yang cocok untuk filter kategori ini.</p>
            <a href="{{ route('devices.index') }}" class="inline-block mt-2 text-sm font-bold text-blue-600 hover:underline">Kembali ke katalog perangkat</a>
        </div>
    @endif
</div>
@endsection
