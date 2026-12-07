@extends('layouts.public')

@section('title', 'Pilih Brand ' . $category->name . ' - Guide Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    <header class="space-y-3">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-600 font-medium">
            <a href="{{ route('guides.index') }}" class="hover:text-blue-600">Guide</a>
            <span>/</span>
            <span class="text-slate-900 font-bold">{{ $category->name }}</span>
        </nav>

        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center flex-shrink-0">
                <x-gadget-icon :slug="$category->slug" class="w-7 h-7" />
            </div>
            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Pilih Brand {{ $category->name }}</h1>
                <p class="text-sm sm:text-base text-slate-700 mt-1">Langkah 2 dari 4: pilih merek perangkatmu untuk melihat daftar model yang tersedia.</p>
            </div>
        </div>
    </header>

    <section class="space-y-4">
        <h2 class="text-lg font-bold text-slate-900">Merek Tersedia di Kategori {{ $category->name }}</h2>
        @if($brands->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach($brands as $brand)
                    <a href="{{ route('guides.brand', [$category->slug, $brand->slug]) }}" class="bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-6 text-center transition-colors group">
                        <span class="block text-lg font-extrabold text-slate-900 group-hover:text-blue-600">{{ $brand->name }}</span>
                        <span class="block text-xs font-semibold text-slate-600 mt-1">{{ $brand->devices_count }} model</span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center">
                <p class="text-sm font-semibold text-slate-700">Belum ada brand terdaftar pada kategori {{ $category->name }}.</p>
                <a href="{{ route('guides.index') }}" class="inline-block mt-2 text-xs font-bold text-blue-700 hover:underline">Kembali ke semua kategori</a>
            </div>
        @endif
    </section>

    @if($popularDevices->isNotEmpty())
        <section class="space-y-4 pt-4 border-t border-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Langsung Pilih Model {{ $category->name }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($popularDevices as $device)
                    <a href="{{ route('guides.model', [$category->slug, $device->brand->slug, $device->slug]) }}" class="bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-5 flex flex-col justify-between transition-colors group">
                        <div>
                            <span class="text-xs font-bold text-blue-700 uppercase">{{ $device->brand->name }}</span>
                            <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-600 mt-1">{{ $device->name }}</h3>
                            <p class="text-xs text-slate-600 mt-1">Model {{ $device->model_number ?? '-' }}</p>
                        </div>
                        <div class="pt-3 mt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
                            <span>{{ $device->repair_guides_count }} panduan</span>
                            <span class="font-bold text-blue-700">Buka</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
