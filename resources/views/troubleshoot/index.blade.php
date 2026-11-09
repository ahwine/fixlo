@extends('layouts.public')

@section('title', 'Diagnosa Kerusakan - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Diagnosa Kerusakan Interaktif</h1>
        <p class="mt-2 text-slate-600 text-sm sm:text-base">Pilih masalah atau alur diagnosa di bawah ini untuk mengidentifikasi penyebab kerusakan perangkatmu.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <ul class="divide-y divide-slate-100">
            @forelse($flows as $flow)
                <li>
                    <a href="/troubleshoot/f/{{ $flow->slug }}" class="block hover:bg-slate-50 p-6 transition-colors group">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{{ $flow->name }}</h3>
                                <div class="mt-2 flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-500">
                                    @if($flow->device)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                            {{ $flow->device->name }}
                                        </span>
                                    @elseif($flow->deviceCategory)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                            {{ $flow->deviceCategory->name }}
                                        </span>
                                    @endif
                                    <span>{{ $flow->description ?? 'Mulai diagnosa interaktif untuk mengetahui penyebab dan solusinya.' }}</span>
                                </div>
                            </div>
                            <div class="text-slate-400 group-hover:text-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </div>
                    </a>
                </li>
            @empty
                <li class="p-12 text-center text-slate-400">
                    <p class="font-medium text-slate-600 mb-1">Belum ada alur diagnosa yang ditambahkan.</p>
                    <p class="text-xs text-slate-400">Silakan tambahkan data melalui panel Admin.</p>
                </li>
            @endforelse
        </ul>
    </div>

    <div class="mt-6">
        {{ $flows->links() }}
    </div>
</div>
@endsection
