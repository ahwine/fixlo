@extends('layouts.public')

@section('title', 'Katalog Perangkat - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">
    <div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Katalog Perangkat</h1>
        <p class="mt-2 text-slate-600 text-sm sm:text-base">Pilih kategori perangkat yang ingin kamu diagnosa atau perbaiki.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($categories as $category)
            <a href="/devices/{{ $category->slug }}" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md hover:border-blue-400 transition-all flex items-center space-x-4 group">
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <span class="text-xl font-black">{{ strtoupper(substr($category->name, 0, 2)) }}</span>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{{ $category->name }}</h2>
                    <p class="text-xs text-slate-500 mt-1">{{ $category->devices_count }} perangkat terdaftar</p>
                </div>
            </a>
        @empty
            <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-slate-200">
                <p class="font-medium text-slate-600">Belum ada kategori perangkat yang ditambahkan.</p>
                <p class="text-xs text-slate-400 mt-1">Silakan tambahkan data melalui panel Admin.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
