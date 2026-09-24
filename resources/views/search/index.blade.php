@extends('layouts.public')

@section('title', 'Search Results - Fixlo')

@section('content')
<div class="bg-white border-b border-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Search Fixlo</h1>
        <form action="/search" method="GET" class="max-w-2xl mx-auto flex">
            <input type="text" name="q" value="{{ $query }}" placeholder="Search devices, guides, or problems..." class="flex-grow rounded-l-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
            <button type="submit" class="bg-blue-600 text-white px-6 rounded-r-lg hover:bg-blue-700">Search</button>
        </form>
    </div>
</div>

<div class="py-12 bg-gray-50 flex-grow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($query)
            <h2 class="text-xl font-bold mb-6">Results for "{{ $query }}"</h2>
            
            <div class="space-y-8">
                <!-- Devices -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Devices ({{ $devices->count() }})</h3>
                    @if($devices->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            @foreach($devices as $device)
                                <a href="/devices/d/{{ $device->slug }}" class="bg-white p-4 rounded-xl shadow-sm hover:shadow-md border border-gray-100 block">
                                    <h4 class="font-bold text-gray-900">{{ $device->name }}</h4>
                                    <p class="text-sm text-gray-500">{{ $device->brand->name }}</p>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No devices found.</p>
                    @endif
                </div>

                <!-- Guides -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Repair Guides ({{ $guides->count() }})</h3>
                    @if($guides->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($guides as $guide)
                                <a href="/repair-guides/{{ $guide->slug }}" class="bg-white p-4 rounded-xl shadow-sm hover:shadow-md border border-gray-100 block">
                                    <h4 class="font-bold text-gray-900">{{ $guide->title }}</h4>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">No guides found.</p>
                    @endif
                </div>
            </div>
        @else
            <div class="text-center text-gray-500 py-12">
                Enter a search term above to find devices and guides.
            </div>
        @endif
    </div>
</div>
@endsection
