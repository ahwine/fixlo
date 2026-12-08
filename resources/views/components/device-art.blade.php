@props(['slug' => 'handphone', 'variant' => 0, 'class' => 'w-[92%] h-[95%]'])

@php
    $normalized = strtolower((string) $slug);
    $typeIndex = match (true) {
        str_contains($normalized, 'tablet') => 1,
        str_contains($normalized, 'laptop') => 2,
        $normalized === 'pc' => 3,
        $normalized === 'mac' => 4,
        str_contains($normalized, 'console') || str_contains($normalized, 'konsol') => 5,
        default => 0,
    };

    $colors = ['#52718c', '#9a94c4', '#50657c', '#6b9d99', '#526681', '#c38d5b'];
    $accent = $colors[($typeIndex + (int) $variant) % 6];
    $gradId = 'scr_' . $typeIndex . '_' . (int) $variant . '_' . substr(md5(uniqid('', true)), 0, 6);
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 180 145" aria-hidden="true">
    <defs>
        <linearGradient id="{{ $gradId }}" x1="0" y1="0" x2="1" y2="1">
            <stop stop-color="{{ $accent }}" />
            <stop offset=".6" stop-color="#b7d6df" />
            <stop offset="1" stop-color="#5474a9" />
        </linearGradient>
    </defs>

    <ellipse cx="90" cy="129" rx="64" ry="7" fill="#dce2e9" />

    @if($typeIndex === 0 || $typeIndex === 1)
        @php
            $w = $typeIndex === 0 ? 62 : 105;
            $x = (180 - $w) / 2;
        @endphp
        <rect x="{{ $x - 18 }}" y="20" width="{{ $w }}" height="104" rx="12" fill="{{ $accent }}" stroke="#27384c" stroke-width="2" transform="rotate(-12 90 75)" />
        <circle cx="{{ $x - 6 }}" cy="34" r="6" fill="#243243" />
        <rect x="{{ $x + 10 }}" y="17" width="{{ $w }}" height="111" rx="12" fill="#18283b" />
        <rect x="{{ $x + 14 }}" y="21" width="{{ $w - 8 }}" height="103" rx="8" fill="url(#{{ $gradId }})" />
        <rect x="{{ $x + $w / 2 - 2 }}" y="23" width="24" height="5" rx="3" fill="#172435" />
    @elseif($typeIndex === 2 || $typeIndex === 4)
        <rect x="31" y="25" width="118" height="83" rx="6" fill="#253346" />
        <rect x="36" y="30" width="108" height="73" rx="2" fill="url(#{{ $gradId }})" />
        <path d="M31 108h118l19 14H12z" fill="#9ca8b7" />
        <path d="M75 108h30l5 5H70z" fill="#56677e" />
    @elseif($typeIndex === 3)
        <rect x="15" y="31" width="99" height="66" rx="5" fill="#1c293a" />
        <rect x="20" y="36" width="89" height="56" fill="url(#{{ $gradId }})" />
        <path d="M64 97v14m-20 0h40" stroke="#657488" stroke-width="5" />
        <rect x="125" y="20" width="36" height="103" rx="5" fill="#324157" />
        <circle cx="143" cy="44" r="9" stroke="#81b8db" stroke-width="3" fill="none" />
        <circle cx="143" cy="74" r="9" stroke="#81b8db" stroke-width="3" fill="none" />
    @else
        <path d="M51 13q-12 50-6 114h42l-3-114z" fill="#dce1e8" stroke="#a4afbd" />
        <path d="M87 14h28l10 113H84z" fill="#26364d" />
        <path d="M115 13q12 50 6 114h-13l-4-114z" fill="#eef0f5" />
        <path d="M42 88q-17 0-25 22t9 20l16-11h20l16 11q17 2 9-20T62 88z" fill="#c9d1dc" stroke="#8d9bab" />
        <path d="M29 104h13m-6-6v12" stroke="#334357" stroke-width="3" />
        <circle cx="68" cy="105" r="3" fill="#334357" />
    @endif
</svg>
