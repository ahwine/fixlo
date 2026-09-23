@extends('layouts.public')

@section('title', 'Devices - Fixlo')

@section('content')
<div class="bg-white border-b border-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900">Select a Device Category</h1>
        <p class="mt-2 text-gray-600">Choose the type of device you want to troubleshoot or repair.</p>
    </div>
</div>

<div class="py-12 bg-gray-50 flex-grow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($categories as $category)
                <a href="/devices/{{ $category->slug }}" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-100 transition-all flex items-center space-x-4 group">
                    <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-blue-100 transition-colors">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">{{ $category->name }}</h2>
                        <p class="text-sm text-gray-500">{{ $category->devices_count }} devices available</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection

