@extends('layouts.public')

@section('title', $device->name . ' - Fixlo')

@section('content')
<div class="bg-white border-b border-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center space-x-2 text-sm text-gray-500 mb-4">
            <a href="/devices" class="hover:text-blue-600">Devices</a>
            <span>/</span>
            <a href="/devices/{{ $device->category->slug }}" class="hover:text-blue-600">{{ $device->category->name }}</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">{{ $device->name }}</span>
        </div>
        
        <div class="flex flex-col md:flex-row gap-8">
            <div class="w-full md:w-1/3 aspect-square bg-gray-50 rounded-2xl flex items-center justify-center border border-gray-100">
                <svg class="w-24 h-24 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div class="w-full md:w-2/3 flex flex-col justify-center">
                <div class="text-sm font-semibold text-blue-600 uppercase tracking-wider mb-2">{{ $device->brand->name }}</div>
                <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $device->name }}</h1>
                <p class="text-lg text-gray-600 mb-6">{{ $device->description ?? 'No description available for this device.' }}</p>
                
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <span class="block text-gray-500 mb-1">Model Number</span>
                        <span class="font-medium text-gray-900">{{ $device->model_number ?? 'Unknown' }}</span>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <span class="block text-gray-500 mb-1">Release Year</span>
                        <span class="font-medium text-gray-900">{{ $device->release_year ?? 'Unknown' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="py-12 bg-gray-50 flex-grow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Common Problems & Troubleshooting</h2>
            
            @if($problems->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($problems as $problem)
                        <a href="/troubleshoot/f/{{ $problem->slug }}?device={{ $device->id }}" class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all group flex justify-between items-center">
                            <div>
                                <h3 class="font-bold text-gray-900 group-hover:text-blue-600 transition-colors">{{ $problem->name }}</h3>
                                <p class="text-sm text-gray-500 mt-1 line-clamp-1">{{ $problem->short_description }}</p>
                            </div>
                            <div class="text-blue-600 bg-blue-50 p-2 rounded-lg group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="bg-white p-8 rounded-2xl border border-gray-100 text-center">
                    <p class="text-gray-500">No specific troubleshooting flows found for this device yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
