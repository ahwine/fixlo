@extends('layouts.public')

@section('title', $guide->title . ' - Fixlo')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
    
    <!-- Breadcrumb -->
    <div class="text-xs sm:text-sm text-slate-500 font-medium flex items-center gap-2">
        <a href="/repair-guides" class="hover:text-blue-600">Panduan</a>
        <span>/</span>
        @if($guide->device)
            <a href="/devices/d/{{ $guide->device->slug }}" class="hover:text-blue-600">{{ $guide->device->name }}</a>
            <span>/</span>
        @endif
        <span class="text-slate-900 font-bold truncate max-w-xs">{{ $guide->title }}</span>
    </div>

    <!-- Header Panduan -->
    <div class="space-y-4">
        <div class="flex items-center gap-3">
            @if($guide->difficulty == 'easy')
                <span class="bg-emerald-100 text-emerald-700 font-bold px-3 py-1 text-xs rounded-md">Mudah</span>
            @elseif($guide->difficulty == 'moderate')
                <span class="bg-amber-100 text-amber-700 font-bold px-3 py-1 text-xs rounded-md">Sedang</span>
            @else
                <span class="bg-rose-100 text-rose-700 font-bold px-3 py-1 text-xs rounded-md">Sulit</span>
            @endif

            <span class="text-xs sm:text-sm text-slate-500 font-semibold flex items-center gap-1.5">
                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Estimasi: {{ $guide->estimated_minutes ?? '30' }} menit
            </span>
        </div>

        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
            {{ $guide->title }}
        </h1>
        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
            {{ $guide->summary }}
        </p>
    </div>

    <!-- Peringatan Keselamatan -->
    @if($guide->warnings)
        <div class="bg-amber-50 border border-amber-200 p-5 rounded-2xl flex items-start gap-3">
            <svg class="w-5 h-5 text-amber-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
                <h3 class="text-xs font-bold text-amber-900 uppercase tracking-wider mb-1">Peringatan Keselamatan</h3>
                <p class="text-xs sm:text-sm text-amber-800 leading-relaxed">{{ $guide->warnings }}</p>
            </div>
        </div>
    @endif

    <!-- Kebutuhan Perkakas & Sparepart -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="font-bold text-slate-900 text-sm mb-3">Perkakas yang Dibutuhkan</h3>
            @if($guide->tools && $guide->tools->count() > 0)
                <ul class="space-y-2 text-xs sm:text-sm text-slate-700">
                    @foreach($guide->tools as $tool)
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            {{ $tool->name }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-xs text-slate-400">Tidak membutuhkan perkakas khusus.</p>
            @endif
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h3 class="font-bold text-slate-900 text-sm mb-3">Suku Cadang / Sparepart</h3>
            @if($guide->parts && $guide->parts->count() > 0)
                <ul class="space-y-2 text-xs sm:text-sm text-slate-700">
                    @foreach($guide->parts as $part)
                        <li class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            {{ $part->name }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-xs text-slate-400">Tidak memerlukan pergantian suku cadang.</p>
            @endif
        </div>
    </div>

    <!-- Langkah-Langkah Perbaikan Bertahap -->
    <div class="space-y-6 pt-4">
        <h2 class="text-xl font-bold text-slate-900">Langkah-Langkah Perbaikan</h2>

        @forelse($guide->steps as $index => $step)
            <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-full bg-blue-600 text-white font-bold text-sm flex items-center justify-center flex-shrink-0">
                        {{ $step->step_number ?? ($index + 1) }}
                    </span>
                    <h3 class="text-base sm:text-lg font-bold text-slate-900">{{ $step->title }}</h3>
                </div>

                <div class="bg-slate-100 rounded-xl h-48 flex items-center justify-center text-slate-400 font-medium text-xs">
                    [Foto Instruksi Langkah {{ $step->step_number ?? ($index + 1) }}]
                </div>

                <p class="text-sm text-slate-700 leading-relaxed">
                    {{ $step->content }}
                </p>

                @if($step->warning)
                    <div class="p-3 bg-amber-50 text-amber-900 border border-amber-200 text-xs rounded-lg">
                        <strong>Perhatian:</strong> {{ $step->warning }}
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center text-slate-500 text-sm shadow-sm">
                Langkah-langkah perbaikan untuk panduan ini sedang dalam proses penyusunan.
            </div>
        @endforelse
    </div>

</div>
@endsection
