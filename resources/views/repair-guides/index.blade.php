@extends('layouts.public')

@section('title', 'Repair Guides - Fixlo')

@section('content')
<div class="bg-white border-b border-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900">Repair Guides</h1>
        <p class="mt-2 text-gray-600">Browse step-by-step repair guides for your devices.</p>
    </div>
</div>

<div class="py-12 bg-gray-50 flex-grow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($guides as $guide)
                <a href="/repair-guides/{{ $guide->slug }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:border-blue-200 transition-all group flex flex-col">
                    <div class="aspect-video bg-gray-100 flex items-center justify-center relative">
                        <svg class="w-12 h-12 text-gray-300 group-hover:text-blue-200 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <div class="absolute top-4 right-4">
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $guide->difficulty == 'easy' ? 'bg-green-100 text-green-800' : ($guide->difficulty == 'moderate' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($guide->difficulty) }}
                            </span>
                        </div>
                    </div>
                    <div class="p-6 flex-grow flex flex-col">
                        <div class="text-xs font-semibold text-blue-600 uppercase tracking-wider mb-2">
                            {{ $guide->device ? $guide->device->name : 'General' }}
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition-colors mb-2 line-clamp-2">{{ $guide->title }}</h3>
                        <p class="text-sm text-gray-600 line-clamp-3 mb-4">{{ $guide->summary }}</p>
                        <div class="mt-auto pt-4 flex items-center text-sm text-gray-500 border-t border-gray-50">
                            <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $guide->estimated_minutes ? $guide->estimated_minutes . ' mins' : 'Varies' }}
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-gray-100">
                    <p class="text-gray-500">No repair guides available yet.</p>
                </div>
            @endforelse
        </div>
        
        <div class="mt-8">
            {{ $guides->links() }}
        </div>
    </div>
</div>
@endsection

