@props(['slug' => 'handphone', 'class' => 'w-full aspect-[12/5]'])

@php
    $normalized = strtolower((string) $slug);
    $kind = match (true) {
        str_contains($normalized, 'tablet') => 'tablet',
        str_contains($normalized, 'laptop') || $normalized === 'pc' => 'laptop-pc',
        $normalized === 'mac' => 'mac',
        str_contains($normalized, 'console') || str_contains($normalized, 'konsol') => 'console',
        default => 'handphone',
    };
@endphp

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-none select-none bg-[#f8fafc] border border-[#e2e8f0] ' . $class]) }}>
    <x-device-svg-illustration :category="$kind" class="w-full h-full" />
</div>
