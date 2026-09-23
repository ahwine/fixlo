@extends('layouts.public')

@section('title', 'Diagnostic Result - Fixlo')

@section('content')
<div class="bg-white border-b border-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                Diagnostic Complete
            </span>
        </div>
        <h1 class="text-3xl font-bold text-gray-900">{{ $result->name }}</h1>
        <p class="mt-2 text-xl text-gray-600">{{ $result->summary }}</p>
    </div>
</div>

<div class="py-12 bg-gray-50 flex-grow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">
                @if($result->guides->count() > 0)
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Recommended Repair Guides</h2>
                    <div class="space-y-4">
                        @foreach($result->guides as $guide)
                            <a href="/repair-guides/{{ $guide->slug }}" class="block bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-200 transition-all overflow-hidden group">
                                <div class="p-6 sm:p-8">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <div class="flex items-center space-x-3 mb-2 text-sm">
                                                <span class="font-medium px-2.5 py-0.5 rounded-full {{ $guide->difficulty == 'easy' ? 'bg-green-100 text-green-800' : ($guide->difficulty == 'moderate' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                    {{ ucfirst($guide->difficulty) }}
                                                </span>
                                                <span class="text-gray-500">{{ $guide->estimated_minutes }} mins</span>
                                            </div>
                                            <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors mb-2">{{ $guide->title }}</h3>
                                            <p class="text-gray-600 line-clamp-2">{{ $guide->summary }}</p>
                                        </div>
                                        <div class="hidden sm:block ml-6 flex-shrink-0 text-blue-600 bg-blue-50 p-3 rounded-xl group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white p-8 rounded-2xl border border-gray-100 text-center">
                        <p class="text-gray-500 text-lg">No direct repair guides available for this issue.</p>
                        <a href="/service-centers" class="mt-4 inline-flex items-center text-blue-600 font-medium hover:text-blue-800 transition-colors">
                            Find a Service Center instead
                            <svg class="ml-1 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                @endif
            </div>
            
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6">
                    <h3 class="font-bold text-gray-900 text-lg mb-4">Diagnostic Details</h3>
                    
                    <dl class="space-y-4">
                        @if($result->severity)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Severity</dt>
                            <dd class="mt-1 text-sm text-gray-900 capitalize">{{ $result->severity }}</dd>
                        </div>
                        @endif
                        
                        @if($result->affected_component)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Affected Component</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $result->affected_component }}</dd>
                        </div>
                        @endif
                        
                        @if($result->estimated_cost_min || $result->estimated_cost_max)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Estimated Cost</dt>
                            <dd class="mt-1 text-sm font-semibold text-gray-900">
                                @if($result->estimated_cost_min && $result->estimated_cost_max)
                                    ${{ $result->estimated_cost_min }} - ${{ $result->estimated_cost_max }}
                                @elseif($result->estimated_cost_min)
                                    From ${{ $result->estimated_cost_min }}
                                @else
                                    Up to ${{ $result->estimated_cost_max }}
                                @endif
                            </dd>
                        </div>
                        @endif
                        
                        @if($result->repairability_score)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Repairability Score</dt>
                            <dd class="mt-1 flex items-center">
                                <span class="text-2xl font-bold {{ $result->repairability_score >= 7 ? 'text-green-600' : ($result->repairability_score >= 4 ? 'text-yellow-600' : 'text-red-600') }}">
                                    {{ $result->repairability_score }}
                                </span>
                                <span class="text-gray-400 ml-1">/10</span>
                            </dd>
                        </div>
                        @endif
                    </dl>
                    
                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <a href="/service-centers" class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                            Find Service Centers
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection

