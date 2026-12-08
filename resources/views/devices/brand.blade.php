@extends('layouts.public')

@section('title', 'Perangkat ' . $brand->name . ' - Fixlo')

@section('content')
<div class="max-w-[1230px] mx-auto px-4 sm:px-6 py-10 sm:py-12 space-y-8">
    <div class="space-y-3">
        <nav aria-label="Breadcrumb" class="flex items-center space-x-2 text-xs sm:text-sm text-slate-600 font-medium">
            <a href="{{ route('devices.index') }}" class="hover:text-blue-600">Perangkat</a>
            <span>/</span>
            <span class="text-slate-900 font-bold">{{ $brand->name }}</span>
        </nav>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Perangkat {{ $brand->name }}</h1>
                <p class="mt-2 text-slate-700 text-sm sm:text-base">Telusuri model {{ $brand->name }} untuk melihat masalah umum, panduan servis, dan skor perbaikannya.</p>
            </div>
            <a href="{{ route('service-centers.index', ['brand' => $brand->id]) }}" class="inline-flex items-center px-4 py-2.5 rounded-lg bg-[#0c1527] text-white text-xs font-bold hover:bg-slate-800 transition-colors">
                Cari Service Center {{ $brand->name }}
            </a>
        </div>
    </div>

    @if($devices->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($devices as $device)
                @php $score = $device->overallRepairabilityScore(); @endphp
                <a href="{{ route('devices.show', $device->slug) }}" class="bg-white p-5 rounded-[3px] border border-slate-200 hover:border-blue-500 transition-colors flex flex-col justify-between group">
                    <div>
                        <span class="text-xs font-bold text-blue-700 uppercase">{{ $device->category?->name ?? 'Gadget' }}</span>
                        <h2 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 mt-1">{{ $device->name }}</h2>
                        <p class="text-xs text-slate-600 mt-1">Model {{ $device->model_number ?? '-' }} / {{ $device->release_year ?? '-' }}</p>
                    </div>
                    <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-600">Skor Servis</span>
                        <span class="font-bold text-blue-700">{{ $score !== null ? number_format($score, 1) . ' / 10' : '-' }}</span>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-6">
            {{ $devices->links() }}
        </div>
    @else
        <div class="text-center py-12 bg-white rounded-[3px] border border-slate-200">
            <p class="font-semibold text-slate-700">Belum ada perangkat untuk merek {{ $brand->name }}.</p>
        </div>
    @endif
</div>
@endsection
