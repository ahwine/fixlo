@props([
    'variant' => 'white',
    'class' => 'h-7 w-auto',
])

@php
    $wordmarkFill = $variant === 'dark' ? '#0E141D' : '#FFFFFF';
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 123 40" fill="none" role="img" aria-label="Fixlo">
    <path
        fill="#FFAD20"
        d="M2.41 11L18 2l15.59 9-7.28 4.2L18 10.4 9.69 15.2v5.4L18 15.8l3.63 2.1v4.21L9.69 29v4.2L2.41 29V11Z"
    />
    <path
        fill="#FFAD20"
        d="M33.59 16.4V29L18 38l-3.64-2.1v-4.2l11.95-6.9v-4.2l7.28-4.2Z"
    />
    <g fill="{{ $wordmarkFill }}">
        <path d="M43.5 7.6h15.8v4.2H48.3v5.2h9.2v4.1h-9.2v11.4h-4.8V7.6Z" />
        <path d="M62.7 7h4.5v4.3h-4.5V7Zm0 7.4h4.5v18.1h-4.5V14.4Z" />
        <path d="M70.8 14.4h5.1l3.8 5.7 3.8-5.7h5.1l-6.2 8.9 6.5 9.2h-5.2l-4-6-4 6h-5.2l6.5-9.2-6.2-8.9Z" />
        <path d="M92.1 7h4.5v25.5h-4.5V7Z" />
        <path fill-rule="evenodd" clip-rule="evenodd" d="M110.4 13.95c5.55 0 9.6 3.95 9.6 9.5s-4.05 9.5-9.6 9.5-9.6-3.95-9.6-9.5 4.05-9.5 9.6-9.5Zm0 4.05c-3.1 0-5.1 2.2-5.1 5.45s2 5.45 5.1 5.45 5.1-2.2 5.1-5.45-2-5.45-5.1-5.45Z" />
    </g>
</svg>
