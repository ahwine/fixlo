@extends('layouts.public')

@section('title', 'Troubleshooting - Fixlo')

@section('content')
<div class="bg-white border-b border-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900">Troubleshooting Diagnostic</h1>
        <p class="mt-2 text-gray-600">Select a problem to start the diagnostic flow and find a repair guide.</p>
    </div>
</div>

<div class="py-12 bg-gray-50 flex-grow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <ul class="divide-y divide-gray-100">
                @forelse($flows as $flow)
                    <li>
                        <a href="/troubleshoot/f/{{ $flow->slug }}" class="block hover:bg-gray-50 p-6 transition-colors group">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition-colors">{{ $flow->name }}</h3>
                                    <div class="mt-1 flex items-center text-sm text-gray-500 space-x-2">
                                        @if($flow->device)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ $flow->device->name }}
                                            </span>
                                        @elseif($flow->deviceCategory)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                {{ $flow->deviceCategory->name }}
                                            </span>
                                        @endif
                                        <span>{{ $flow->description ?? 'Start diagnostic to find out the issue' }}</span>
                                    </div>
                                </div>
                                <div class="text-gray-400 group-hover:text-blue-600 transition-colors">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="p-12 text-center text-gray-500">
                        No troubleshooting flows available yet.
                    </li>
                @endforelse
            </ul>
        </div>
        <div class="mt-8">
            {{ $flows->links() }}
        </div>
    </div>
</div>
@endsection

