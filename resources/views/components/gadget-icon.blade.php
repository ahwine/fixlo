@props(['slug' => 'handphone', 'class' => 'w-7 h-7'])

@php
    $normalized = strtolower($slug);
@endphp

@if(str_contains($normalized, 'tablet'))
    <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
        <rect x="4" y="3" width="16" height="18" rx="2" stroke-width="1.8" />
        <path stroke-linecap="round" stroke-width="2" d="M12 18h.01" />
    </svg>
@elseif(str_contains($normalized, 'laptop'))
    <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
        <rect x="4" y="5" width="16" height="11" rx="1.5" stroke-width="1.8" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2 18h20" />
    </svg>
@elseif($normalized === 'pc')
    <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
        <rect x="3" y="4" width="11" height="10" rx="1.5" stroke-width="1.8" />
        <path stroke-linecap="round" stroke-width="1.8" d="M6 18h5M8.5 14v4" />
        <rect x="16" y="4" width="5" height="15" rx="1" stroke-width="1.8" />
        <path stroke-linecap="round" stroke-width="2" d="M18.5 8h.01M18.5 15h.01" />
    </svg>
@elseif($normalized === 'mac')
    <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
        <rect x="3" y="4" width="18" height="12" rx="2" stroke-width="1.8" />
        <path stroke-linecap="round" stroke-width="1.8" d="M9 20h6M12 16v4M3 13.5h18" />
    </svg>
@elseif(str_contains($normalized, 'console'))
    <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6.5 9h11a3.5 3.5 0 013.4 4.3l-.9 3.6a2.2 2.2 0 01-3.6 1.1L14.5 16h-5l-1.9 2a2.2 2.2 0 01-3.6-1.1l-.9-3.6A3.5 3.5 0 016.5 9z" />
        <path stroke-linecap="round" stroke-width="1.8" d="M8 12.5h2M9 11.5v2M15.5 12h.01M17 13.5h.01" />
    </svg>
@else
    <svg {{ $attributes->merge(['class' => $class]) }} fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
        <rect x="7" y="2.5" width="10" height="19" rx="2" stroke-width="1.8" />
        <path stroke-linecap="round" stroke-width="2" d="M12 18h.01" />
    </svg>
@endif
