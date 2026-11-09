@extends('layouts.public')

@section('title', 'Panduan Servis Mandiri - Fixlo')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">
    <div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Panduan Servis Mandiri</h1>
        <p class="mt-2 text-slate-600 text-sm sm:text-base">Pelajari cara memperbaiki perangkatmu secara mandiri dengan instruksi langkah demi langkah.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($guides as $guide)
            <a href="/repair-guides/{{ $guide->slug }}" class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md hover:border-blue-400 transition-all group flex flex-col">
                <div class="h-44 bg-slate-100 flex items-center justify-center relative text-slate-400 font-medium text-sm">
                    [Foto panduan]
                    <div class="absolute top-4 right-4">
                        @if($guide->difficulty == 'easy')
                            <span class="bg-emerald-100 text-emerald-700 font-semibold px-2.5 py-1 text-xs rounded-md">Mudah</span>
                        @elseif($guide->difficulty == 'moderate')
                            <span class="bg-amber-100 text-amber-700 font-semibold px-2.5 py-1 text-xs rounded-md">Sedang</span>
                        @else
                            <span class="bg-rose-100 text-rose-700 font-semibold px-2.5 py-1 text-xs rounded-md">Sulit</span>
                        @endif
                    </div>
                </div>
                <div class="p-6 flex-grow flex flex-col justify-between">
                    <div>
                        <div class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-2">
                            {{ $guide->device ? $guide->device->name : 'Perangkat Elektronik' }}
                        </div>
                        <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-600 transition-colors mb-2 line-clamp-2">
                            {{ $guide->title }}
                        </h3>
                        <p class="text-xs text-slate-500 line-clamp-2 mb-4 leading-relaxed">
                            {{ $guide->summary }}
                        </p>
                    </div>
                    <div class="pt-3 flex items-center justify-between text-xs text-slate-500 border-t border-slate-100">
                        <span class="font-medium">Estimasi Waktu:</span>
                        <span class="font-bold text-slate-800">{{ $guide->estimated_minutes ? $guide->estimated_minutes . ' menit' : '30 menit' }}</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-slate-200">
                <p class="font-medium text-slate-600">Belum ada panduan servis yang tersedia.</p>
                <p class="text-xs text-slate-400 mt-1">Silakan tambahkan data melalui panel Admin.</p>
            </div>
        @endforelse
    </div>
    
    <div class="mt-6">
        {{ $guides->links() }}
    </div>
</div>
@endsection
