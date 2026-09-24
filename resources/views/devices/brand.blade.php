@extends('layouts.public')

@section('title', $brand->name . ' Devices - Fixlo')

@section('content')
<div class="bg-white border-b border-gray-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900">{{ $brand->name }} Devices</h1>
        <p class="mt-2 text-gray-600">Browse all troubleshooting and repair guides for {{ $brand->name }}.</p>
    </div>
</div>

<div class="py-12 bg-gray-50 flex-grow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($devices->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($devices as $device)
                    <a href="/devices/d/{{ $device->slug }}" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md block">
                        <h2 class="text-lg font-bold text-gray-900">{{ $device->name }}</h2>
                        <p class="text-sm text-gray-500">{{ $device->category->name ?? '' }}</p>
                    </a>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $devices->links() }}
            </div>
        @else
            <div class="text-center py-12 text-gray-500">No devices found for this brand.</div>
        @endif
    </div>
</div>
@endsection
