@extends('layouts.public')

@section('title', 'Diagnostic: ' . $flow->name . ' - Fixlo')

@section('content')
<div class="bg-gray-50 flex-grow py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8">
            <a href="/troubleshoot" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800 transition-colors">
                <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Diagnostics
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-12">
            <div class="mb-8 border-b border-gray-100 pb-8">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $flow->name }}</h1>
                <p class="text-gray-600">Please answer the following questions to help us identify the issue.</p>
            </div>

            <form action="/troubleshoot/f/{{ $flow->slug }}" method="POST">
                @csrf
                @if($device_id)
                    <input type="hidden" name="device_id" value="{{ $device_id }}">
                @endif
                
                @if($flow->questions->count() > 0)
                    <div class="space-y-10">
                        @foreach($flow->questions as $index => $question)
                            <div class="space-y-4">
                                <h3 class="text-lg font-bold text-gray-900">
                                    <span class="inline-block w-8 h-8 bg-blue-100 text-blue-600 rounded-full text-center leading-8 text-sm mr-2">{{ $index + 1 }}</span>
                                    {{ $question->question_text }}
                                </h3>
                                
                                <div class="ml-10 space-y-3">
                                    @foreach($question->options as $option)
                                        <label class="flex items-center p-4 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-50 hover:border-blue-200 transition-colors">
                                            <input type="radio" name="q_{{ $question->id }}" value="{{ $option->value }}" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300" {{ $question->is_required ? 'required' : '' }}>
                                            <span class="ml-3 block text-sm font-medium text-gray-900">
                                                {{ $option->label }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-10 ml-10">
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            Analyze Results
                        </button>
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-500">This diagnostic flow has no questions yet.</p>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection

