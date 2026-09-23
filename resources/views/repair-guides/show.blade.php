@extends('layouts.public')

@section('title', $guide->title . ' - Fixlo')

@section('content')
<div class="bg-white border-b border-gray-100 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="/repair-guides" class="hover:text-blue-600">Guides</a>
            <span>/</span>
            @if($guide->device)
                <a href="/devices/d/{{ $guide->device->slug }}" class="hover:text-blue-600">{{ $guide->device->name }}</a>
                <span>/</span>
            @endif
            <span class="text-gray-900 font-medium truncate max-w-xs">{{ $guide->title }}</span>
        </div>
        
        <div class="flex items-center space-x-3 mb-4">
            <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $guide->difficulty == 'easy' ? 'bg-green-100 text-green-800' : ($guide->difficulty == 'moderate' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                {{ ucfirst($guide->difficulty) }}
            </span>
            <span class="inline-flex items-center text-sm text-gray-600 font-medium">
                <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ $guide->estimated_minutes ?? 'Unknown' }} mins
            </span>
        </div>
        
        <h1 class="text-3xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">{{ $guide->title }}</h1>
        <p class="text-lg text-gray-600 leading-relaxed">{{ $guide->summary }}</p>
    </div>
</div>

<div class="py-12 bg-gray-50 flex-grow">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($guide->warnings)
            <div class="mb-10 bg-red-50 border-l-4 border-red-500 p-6 rounded-r-xl">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-bold text-red-800 uppercase tracking-wider">Safety Warning</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <p>{{ $guide->warnings }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Tools Required
                </h3>
                @if($guide->tools->count() > 0)
                    <ul class="space-y-3">
                        @foreach($guide->tools as $tool)
                            <li class="flex items-center text-gray-700 text-sm">
                                <span class="w-2 h-2 rounded-full bg-blue-400 mr-3"></span>
                                {{ $tool->name }}
                                @if($tool->pivot->quantity > 1)
                                    <span class="ml-2 text-gray-400 text-xs">x{{ $tool->pivot->quantity }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-gray-500">No specific tools listed.</p>
                @endif
            </div>
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                    </svg>
                    Parts Needed
                </h3>
                @if($guide->parts->count() > 0)
                    <ul class="space-y-3">
                        @foreach($guide->parts as $part)
                            <li class="flex items-center text-gray-700 text-sm">
                                <span class="w-2 h-2 rounded-full bg-blue-400 mr-3"></span>
                                {{ $part->name }}
                                @if($part->pivot->quantity > 1)
                                    <span class="ml-2 text-gray-400 text-xs">x{{ $part->pivot->quantity }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-gray-500">No parts required for this guide.</p>
                @endif
            </div>
        </div>

        <div class="space-y-12 relative before:absolute before:inset-0 before:ml-6 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-gray-200 before:to-transparent">
            @forelse($guide->steps as $index => $step)
                <div class="relative flex items-start justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                    
                    <div class="flex items-center justify-center w-12 h-12 rounded-full border-4 border-white bg-blue-50 text-blue-600 shadow flex-shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 font-bold text-lg z-10 relative">
                        {{ $step->step_number }}
                    </div>
                    
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-3rem)] bg-white p-6 rounded-2xl shadow-sm border border-gray-100 ml-4 md:ml-0">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">{{ $step->title }}</h3>
                        <div class="prose prose-sm text-gray-600">
                            {{ $step->content }}
                        </div>
                        @if($step->warning)
                            <div class="mt-4 p-3 bg-yellow-50 text-yellow-800 text-sm rounded-lg flex">
                                <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span>{{ $step->warning }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-white rounded-2xl border border-gray-100 z-10 relative">
                    <p class="text-gray-500">Steps for this guide are currently being written.</p>
                </div>
            @endforelse
        </div>
        
    </div>
</div>
@endsection

