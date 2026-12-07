@extends('layouts.public')

@section('title', 'Model ' . $brand->name . ' (' . $category->name . ') - Guide Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">

    <header class="space-y-3">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-600 font-medium">
            <a href="{{ route('guides.index') }}" class="hover:text-blue-600">Guide</a>
            <span>/</span>
            <a href="{{ route('guides.category', $category->slug) }}" class="hover:text-blue-600">{{ $category->name }}</a>
            <span>/</span>
            <span class="text-slate-900 font-bold">{{ $brand->name }}</span>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $brand->name }} ({{ $category->name }})</h1>
                <p class="text-sm sm:text-base text-slate-700 mt-1">Langkah 3 dari 4: pilih model perangkat yang sesuai dengan nomor model gadgetmu.</p>
            </div>
            <a href="{{ route('service-centers.index', ['brand' => $brand->id]) }}" class="inline-flex items-center px-4 py-2.5 min-h-[44px] rounded-lg bg-[#0c1527] hover:bg-slate-800 text-white text-xs font-bold transition-colors self-start">
                Service Center Resmi {{ $brand->name }}
            </a>
        </div>
    </header>

    @if($devices->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($devices as $device)
                @php
                    $score = $device->overallRepairabilityScore();
                    $imgUrl = \App\Support\MediaStorage::url($device->image);
                @endphp
                <a href="{{ route('guides.model', [$category->slug, $brand->slug, $device->slug]) }}" class="bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-5 flex flex-col justify-between transition-colors group">
                    <div>
                        <div class="aspect-video bg-slate-100 rounded-xl mb-4 overflow-hidden flex items-center justify-center border border-slate-200/70">
                            @if($imgUrl)
                                <img src="{{ $imgUrl }}" alt="{{ $device->name }}" width="320" height="180" loading="lazy" class="w-full h-full object-cover">
                            @else
                                <x-gadget-icon :slug="$category->slug" class="w-8 h-8 text-slate-500" />
                            @endif
                        </div>
                        <h2 class="text-base font-bold text-slate-900 group-hover:text-blue-600">{{ $device->name }}</h2>
                        <p class="text-xs text-slate-600 mt-1">Model {{ $device->model_number ?? '-' }} / Rilis {{ $device->release_year ?? '-' }}</p>
                    </div>
                    <div class="pt-3 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-semibold text-slate-700">{{ $device->repair_guides_count }} panduan</span>
                        <span class="font-bold text-blue-700">{{ $score !== null ? 'Skor ' . number_format($score, 1) . '/10' : 'Lihat detail' }}</span>
                    </div>
                </a>
            @endforeach
        </div>

        @if($devices->hasPages())
            <div class="mt-6">{{ $devices->links() }}</div>
        @endif
    @else
        <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center space-y-2">
            <h2 class="text-lg font-bold text-slate-900">Belum ada model {{ $brand->name }} di kategori {{ $category->name }}</h2>
            <p class="text-sm text-slate-600">Pilih brand atau kategori lain untuk melihat panduan servis yang tersedia.</p>
            <a href="{{ route('guides.category', $category->slug) }}" class="inline-block mt-2 text-xs font-bold text-blue-700 hover:underline">Kembali ke pilihan brand</a>
        </div>
    @endif

</div>
@endsection
