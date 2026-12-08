@extends('layouts.public')

@section('title', 'Katalog Perangkat - Fixlo')

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 py-10 sm:py-12 space-y-10">
    <div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Katalog Perangkat</h1>
        <p class="mt-2 text-slate-700 text-sm sm:text-base">Pilih kategori atau merek gadget untuk melihat masalah umum, skor kemudahan servis, dan panduan perbaikannya.</p>
    </div>

    <section class="space-y-4">
        <h2 class="text-xl font-bold text-slate-900">Kategori Gadget</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($categories as $category)
                <a href="{{ route('devices.category', $category->slug) }}" class="bg-white p-6 rounded-[3px] border border-slate-200 hover:border-blue-500 transition-colors flex items-start gap-4 group">
                    <div class="w-14 h-14 bg-blue-50 text-blue-700 rounded-[3px] flex items-center justify-center flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <span class="text-lg font-black">{{ strtoupper(substr($category->name, 0, 2)) }}</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{{ $category->name }}</h3>
                        <p class="text-xs font-semibold text-slate-600 mt-0.5">{{ $category->devices_count }} perangkat terdaftar</p>
                        @if($category->description)
                            <p class="text-xs text-slate-600 mt-2">{{ $category->description }}</p>
                        @endif
                    </div>
                </a>
            @empty
                <div class="col-span-full py-12 text-center bg-white rounded-[3px] border border-slate-200">
                    <p class="font-semibold text-slate-700">Belum ada kategori perangkat yang ditambahkan.</p>
                    <p class="text-xs text-slate-600 mt-1">Tambahkan kategori seperti Handphone, Tablet, dan Laptop melalui panel Admin.</p>
                </div>
            @endforelse
        </div>
    </section>

    @if($brands->isNotEmpty())
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-slate-900">Jelajahi Berdasarkan Merek</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($brands as $brand)
                    <a href="{{ route('brands.show', $brand->slug) }}" class="bg-white border border-slate-200 hover:border-blue-500 rounded-[3px] p-4 text-center transition-colors">
                        <span class="block text-sm font-bold text-slate-900">{{ $brand->name }}</span>
                        <span class="block text-xs text-slate-600 mt-1">{{ $brand->devices_count }} model</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
