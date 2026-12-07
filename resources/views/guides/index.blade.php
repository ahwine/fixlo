@extends('layouts.public')

@section('title', 'Panduan Servis Gadget (Guide) - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-12">

    <header class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="space-y-2 max-w-2xl">
            <p class="text-xs font-bold text-blue-700 uppercase tracking-wider">Alur Panduan: Kategori / Brand / Model / Guide</p>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Pilih Kategori Gadget</h1>
            <p class="text-slate-700 text-sm sm:text-base">
                Temukan panduan servis langkah demi langkah yang ditulis tim Fixlo dan kontributor komunitas. Pilih jenis gadgetmu terlebih dahulu.
            </p>
        </div>

        <a href="{{ route('community.guides.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 min-h-[44px] rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm transition-colors self-start">
            + Tulis Panduan Baru
        </a>
    </header>

    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($categories as $category)
            @php $guideTotal = (int) ($publishedGuideCounts[$category->id] ?? 0); @endphp
            <a href="{{ route('guides.category', $category->slug) }}" class="bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-6 transition-colors flex items-start gap-4 group">
                <div class="w-14 h-14 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <x-gadget-icon :slug="$category->slug" class="w-7 h-7" />
                </div>
                <div class="min-w-0">
                    <h2 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{{ $category->name }}</h2>
                    <p class="text-xs font-semibold text-slate-600 mt-0.5">
                        {{ $category->devices_count }} model / {{ $guideTotal }} panduan
                    </p>
                    @if($category->description)
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">{{ $category->description }}</p>
                    @endif
                </div>
            </a>
        @empty
            <div class="col-span-full bg-white border border-slate-200 rounded-2xl p-10 text-center">
                <p class="font-semibold text-slate-800">Belum ada kategori gadget tersedia.</p>
            </div>
        @endforelse
    </section>

    @if($recentGuides->isNotEmpty())
        <section class="space-y-5 pt-4 border-t border-slate-200">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-xl font-bold text-slate-900">Panduan Terbaru yang Sudah Terbit</h2>
                <a href="{{ route('repair-guides.index') }}" class="text-sm font-bold text-blue-700 hover:underline">Filter semua panduan</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($recentGuides as $guide)
                    <a href="{{ route('repair-guides.show', $guide->slug) }}" class="bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-5 flex flex-col justify-between transition-colors group">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs mb-2">
                                <span class="font-bold text-blue-700 uppercase">{{ $guide->device?->name ?? 'Gadget' }}</span>
                                @if($guide->is_community)
                                    <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-800 font-bold border border-indigo-200">Kontribusi Komunitas</span>
                                @endif
                            </div>
                            <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-600 mb-2">{{ $guide->title }}</h3>
                            <p class="text-xs text-slate-600 line-clamp-2">{{ $guide->summary }}</p>
                        </div>
                        <div class="pt-3 mt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
                            <span>{{ $guide->steps_count }} langkah</span>
                            <span class="font-semibold text-slate-800">{{ $guide->estimated_minutes ?? 30 }} menit</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection
