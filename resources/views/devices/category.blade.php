@extends('layouts.public')

@section('title', $category->name . ' - Fixlo')

@section('content')
<div class="bg-white border-b border-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center space-x-2 text-sm text-gray-500 mb-4">
            <a href="/devices" class="hover:text-blue-600">Devices</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">{{ $category->name }}</span>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h1>
        <p class="mt-2 text-gray-600">{{ $category->description ?? 'Browse all ' . strtolower($category->name) . ' devices available for repair guides and troubleshooting.' }}</p>
    </div>
</div>

<div class="py-12 bg-gray-50 flex-grow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($devices->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($devices as $device)
                    <a href="/devices/d/{{ $device->slug }}" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-100 transition-all flex flex-col group">
                        <div class="aspect-video bg-gray-100 rounded-xl mb-4 flex items-center justify-center text-gray-400 group-hover:bg-blue-50 transition-colors">
                            <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="text-xs font-semibold text-blue-600 uppercase tracking-wider mb-1">{{ $device->brand->name }}</div>
                        <h2 class="text-lg font-bold text-gray-900 leading-tight group-hover:text-blue-600 transition-colors">{{ $device->name }}</h2>
                        <div class="mt-auto pt-4 flex items-center justify-between">
                            <span class="text-sm text-gray-500">{{ $device->release_year ?? 'Unknown Year' }}</span>
                            <span class="text-blue-600">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $devices->links() }}
            </div>
        @else
            <div class="text-center py-12 bg-white rounded-2xl border border-gray-100">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No devices found</h3>
                <p class="mt-2 text-gray-500">We don't have any devices in this category yet.</p>
            </div>
        @endif
    </div>
</div>
@endsection

