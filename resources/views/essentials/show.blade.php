@extends('layouts.public')

@section('title', $tool->name . ' - Self-Service Essentials Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-10">

    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-600 font-medium">
        <a href="{{ route('essentials.index') }}" class="hover:text-blue-600">Self-Service Essentials</a>
        <span>/</span>
        <span class="text-slate-900 font-bold">{{ $tool->name }}</span>
    </nav>

    <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-3">
        <span class="inline-block text-xs font-bold text-blue-700 bg-blue-50 px-3 py-1 rounded">Peralatan Esensial Servis Mandiri</span>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">{{ $tool->name }}</h1>
        <p class="text-sm sm:text-base text-slate-700 leading-relaxed max-w-3xl">
            {{ $tool->description ?? 'Perkakas ini digunakan untuk membantu proses pembongkaran atau perawatan komponen gadget dengan aman.' }}
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <section class="lg:col-span-2 space-y-4">
            <h2 class="text-xl font-bold text-slate-900">Panduan yang Menggunakan {{ $tool->name }} ({{ $guides->count() }})</h2>
            @forelse($guides as $guide)
                <a href="{{ route('repair-guides.show', $guide->slug) }}" class="block bg-white border border-slate-200 hover:border-blue-500 rounded-2xl p-5 transition-colors group">
                    <div class="flex flex-wrap items-center gap-2 text-xs mb-1.5">
                        <span class="font-bold text-blue-700 uppercase">{{ $guide->device?->name ?? 'Gadget' }}</span>
                        <span class="text-slate-600">{{ $guide->steps_count }} langkah</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-600">{{ $guide->title }}</h3>
                    <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $guide->summary }}</p>
                </a>
            @empty
                <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center text-sm text-slate-600">
                    Belum ada panduan terbit yang menautkan perkakas ini.
                </div>
            @endforelse
        </section>

        <aside class="bg-white border border-slate-200 rounded-2xl p-6 space-y-3">
            <h2 class="text-sm font-bold text-slate-900">Peralatan Esensial Lainnya</h2>
            <ul class="divide-y divide-slate-100 text-sm">
                @foreach($otherTools as $other)
                    <li class="py-2.5 first:pt-0 last:pb-0">
                        <a href="{{ route('essentials.show', $other->slug) }}" class="font-semibold text-slate-800 hover:text-blue-600">
                            {{ $other->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>
    </div>

</div>
@endsection
