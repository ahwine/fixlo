@props([
    'variant' => 'white',
    'class' => 'h-8 w-auto',
])

@php
    $wordmarkFill = $variant === 'dark' ? '#0E141D' : '#FFFFFF';
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 140 40" fill="none" role="img" aria-label="Fixlo">
    <path
        fill="#FFAD20"
        fill-rule="evenodd"
        clip-rule="evenodd"
        d="M18.1 2.45a3.8 3.8 0 0 1 3.8 0l12.2 7.04a3.8 3.8 0 0 1 1.9 3.29v14.44a3.8 3.8 0 0 1-1.9 3.29l-12.2 7.04a3.8 3.8 0 0 1-3.8 0L5.9 30.51A3.8 3.8 0 0 1 4 27.22V12.78a3.8 3.8 0 0 1 1.9-3.29L18.1 2.45ZM14 10h14.2v4.3h-9.4v3.3h7.2v4.1h-7.2v4.1l-1.2 3.4h-2.4L14 25.8V10Z"
    />
    <g fill="{{ $wordmarkFill }}">
        <path d="M47.5 10h14.2v4.2h-9.6v3.9h8v4.1h-8V30h-4.6V10Z" />
        <path d="M66.6 10h4.6v20h-4.6V10Z" />
        <path d="M76 10h5.4l3.8 6 3.8-6h5.4L88 19.8 94.7 30h-5.5l-4-6.4-4 6.4h-5.5l6.7-10.2L76 10Z" />
        <path d="M99.2 10h4.6v15.7h9V30H99.2V10Z" />
        <path fill-rule="evenodd" clip-rule="evenodd" d="M125.6 9.6c5.85 0 10.2 4.35 10.2 10.4s-4.35 10.4-10.2 10.4-10.2-4.35-10.2-10.4 4.35-10.4 10.2-10.4Zm0 4.25c-3.35 0-5.55 2.45-5.55 6.15s2.2 6.15 5.55 6.15 5.55-2.45 5.55-6.15-2.2-6.15-5.55-6.15Z" />
    </g>
</svg>
