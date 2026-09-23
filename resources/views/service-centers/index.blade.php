@extends('layouts.public')

@section('title', 'Service Centers - Fixlo')

@section('content')
<div class="bg-white border-b border-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900">Service Centers</h1>
        <p class="mt-2 text-gray-600">Find official and authorized repair centers for your devices.</p>
    </div>
</div>

<div class="py-12 bg-gray-50 flex-grow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-8 flex flex-col sm:flex-row gap-4 items-end">
            <form action="/service-centers" method="GET" class="flex-grow flex flex-col sm:flex-row gap-4 w-full">
                <div class="flex-grow">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Brand</label>
                    <select name="brand" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        <option value="">All Brands</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-grow">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select name="type" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        <option value="">All Types</option>
                        <option value="official" {{ request('type') == 'official' ? 'selected' : '' }}>Official</option>
                        <option value="authorized" {{ request('type') == 'authorized' ? 'selected' : '' }}>Authorized</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-2.5 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($centers as $center)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col h-full hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $center->type == 'official' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }} mb-2">
                                {{ ucfirst($center->type) }}
                            </span>
                            <h3 class="text-lg font-bold text-gray-900">{{ $center->name }}</h3>
                            <p class="text-sm font-medium text-blue-600">{{ $center->brand->name }}</p>
                        </div>
                    </div>
                    
                    <div class="mt-4 space-y-3 text-sm text-gray-600 flex-grow">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 mr-3 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ $center->address }}, {{ $center->city }}</span>
                        </div>
                        @if($center->phone)
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>{{ $center->phone }}</span>
                        </div>
                        @endif
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-gray-50 flex justify-end">
                        <a href="#" class="text-sm font-medium text-blue-600 hover:text-blue-800 transition-colors flex items-center">
                            View on Map
                            <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-gray-100">
                    <p class="text-gray-500">No service centers match your criteria.</p>
                </div>
            @endforelse
        </div>
        
        <div class="mt-8">
            {{ $centers->links() }}
        </div>
    </div>
</div>
@endsection

