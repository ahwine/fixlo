@props([
    'slug' => 'handphone',
    'label' => 'SKEMATIK',
    'class' => 'w-full h-full',
])

@php
    $normalized = strtolower((string) $slug);
    $kind = match (true) {
        str_contains($normalized, 'community-write') => 'community-write',
        str_contains($normalized, 'community-learn') => 'community-learn',
        str_contains($normalized, 'community-qa') => 'community-qa',
        str_contains($normalized, 'community-event') => 'community-event',
        str_contains($normalized, 'tablet') => 'tablet',
        str_contains($normalized, 'laptop') => 'laptop',
        $normalized === 'pc' => 'pc',
        $normalized === 'mac' => 'mac',
        str_contains($normalized, 'console') || str_contains($normalized, 'konsol') => 'console',
        default => 'handphone',
    };
@endphp

<div {{ $attributes->merge(['class' => 'relative bg-[#f1f4f8] select-none overflow-hidden flex items-center justify-center ' . $class]) }}>
    <svg class="w-full h-full max-h-[190px]" viewBox="0 0 280 160" fill="none" aria-hidden="true">
        {{-- Technical CAD corner registration marks (distinct Fixlo schematic motif, no background grid) --}}
        <g stroke="#94a3b8" stroke-width="1.2">
            <path d="M14 18h8M18 14v8" />
            <path d="M258 18h8M262 14v8" />
            <path d="M14 142h8M18 138v8" />
            <path d="M258 142h8M262 138v8" />
        </g>

        {{-- Dimension / centerline ticks --}}
        <line x1="36" y1="80" x2="54" y2="80" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="3 3" />
        <line x1="226" y1="80" x2="244" y2="80" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="3 3" />

        @if($kind === 'handphone')
            <rect x="106" y="20" width="68" height="120" rx="4" fill="#ffffff" stroke="#1e293b" stroke-width="1.8" />
            <rect x="112" y="30" width="56" height="96" rx="1.5" stroke="#64748b" stroke-width="1.2" />
            <line x1="132" y1="25" x2="148" y2="25" stroke="#1e293b" stroke-width="1.5" />
            {{-- Internal battery & connector schematic --}}
            <rect x="118" y="44" width="32" height="54" stroke="#1e293b" stroke-width="1.3" fill="#f8fafc" />
            <path d="M131 66h6m-3-3v6" stroke="#d97706" stroke-width="1.6" />
            <rect x="153" y="44" width="9" height="32" stroke="#64748b" stroke-width="1.1" />
            <rect x="118" y="103" width="44" height="14" stroke="#1e293b" stroke-width="1.2" />
            <circle cx="140" cy="133" r="2.5" stroke="#64748b" stroke-width="1.2" />
            {{-- Amber callout pointer --}}
            <path d="M150 62l22-14h16" stroke="#d97706" stroke-width="1.5" />
            <circle cx="150" cy="62" r="2.5" fill="#ffad20" stroke="#101a2c" stroke-width="1" />
        @elseif($kind === 'tablet')
            <rect x="78" y="24" width="124" height="112" rx="4" fill="#ffffff" stroke="#1e293b" stroke-width="1.8" />
            <rect x="86" y="32" width="108" height="96" rx="1.5" stroke="#64748b" stroke-width="1.2" />
            <rect x="94" y="42" width="54" height="74" stroke="#1e293b" stroke-width="1.3" fill="#f8fafc" />
            <rect x="154" y="42" width="32" height="44" stroke="#64748b" stroke-width="1.2" />
            <rect x="154" y="92" width="32" height="24" stroke="#1e293b" stroke-width="1.2" />
            <path d="M148 74l20-16h18" stroke="#d97706" stroke-width="1.5" />
            <circle cx="148" cy="74" r="2.5" fill="#ffad20" stroke="#101a2c" stroke-width="1" />
        @elseif($kind === 'laptop' || $kind === 'mac')
            <rect x="74" y="26" width="132" height="82" rx="3" fill="#ffffff" stroke="#1e293b" stroke-width="1.8" />
            <rect x="81" y="33" width="118" height="68" stroke="#64748b" stroke-width="1.2" />
            {{-- Heatsink & fan schematic --}}
            <circle cx="116" cy="67" r="16" stroke="#1e293b" stroke-width="1.4" fill="#f8fafc" />
            <circle cx="116" cy="67" r="5" stroke="#d97706" stroke-width="1.4" />
            <path d="M132 67h34v16" stroke="#d97706" stroke-width="1.8" />
            <rect x="154" y="46" width="32" height="16" stroke="#1e293b" stroke-width="1.2" />
            <rect x="154" y="78" width="32" height="16" stroke="#64748b" stroke-width="1.2" />
            <path d="M58 108h164l10 18H48z" fill="#ffffff" stroke="#1e293b" stroke-width="1.8" />
            <rect x="122" y="114" width="36" height="7" stroke="#64748b" stroke-width="1.1" />
        @elseif($kind === 'pc')
            {{-- Desktop monitor + ATX chassis CAD --}}
            <rect x="54" y="34" width="102" height="70" rx="2" fill="#ffffff" stroke="#1e293b" stroke-width="1.8" />
            <rect x="60" y="40" width="90" height="56" stroke="#64748b" stroke-width="1.2" />
            <path d="M105 104v18m-20 0h40" stroke="#1e293b" stroke-width="1.8" />
            <rect x="172" y="24" width="54" height="108" rx="2" fill="#ffffff" stroke="#1e293b" stroke-width="1.8" />
            <circle cx="199" cy="50" r="13" stroke="#1e293b" stroke-width="1.3" />
            <circle cx="199" cy="50" r="4" fill="#ffad20" />
            <circle cx="199" cy="84" r="13" stroke="#1e293b" stroke-width="1.3" />
            <rect x="182" y="106" width="34" height="16" stroke="#64748b" stroke-width="1.2" />
        @elseif($kind === 'console')
            <rect x="74" y="24" width="76" height="112" rx="3" fill="#ffffff" stroke="#1e293b" stroke-width="1.8" />
            <line x1="92" y1="24" x2="92" y2="136" stroke="#64748b" stroke-width="1.2" />
            <circle cx="120" cy="60" r="18" stroke="#1e293b" stroke-width="1.4" fill="#f8fafc" />
            <circle cx="120" cy="60" r="5" fill="#ffad20" />
            <rect x="102" y="92" width="36" height="28" stroke="#64748b" stroke-width="1.2" />
            {{-- Controller outline --}}
            <rect x="164" y="74" width="56" height="38" rx="10" fill="#ffffff" stroke="#1e293b" stroke-width="1.6" />
            <path d="M176 93h10m-5-5v10" stroke="#1e293b" stroke-width="1.6" />
            <circle cx="204" cy="90" r="3" fill="#ffad20" stroke="#1e293b" stroke-width="1" />
            <circle cx="211" cy="96" r="3" stroke="#1e293b" stroke-width="1.2" />
        @elseif($kind === 'community-write')
            <rect x="78" y="24" width="124" height="112" rx="2" fill="#ffffff" stroke="#1e293b" stroke-width="1.8" />
            <line x1="94" y1="46" x2="164" y2="46" stroke="#1e293b" stroke-width="2" />
            <line x1="94" y1="64" x2="184" y2="64" stroke="#64748b" stroke-width="1.4" />
            <line x1="94" y1="78" x2="174" y2="78" stroke="#64748b" stroke-width="1.4" />
            <rect x="94" y="94" width="44" height="24" stroke="#1e293b" stroke-width="1.3" fill="#f8fafc" />
            <path d="M158 116l28-28 8 8-28 28-11 3z" fill="#ffad20" stroke="#101a2c" stroke-width="1.5" />
        @elseif($kind === 'community-learn')
            <rect x="68" y="30" width="70" height="100" rx="2" fill="#ffffff" stroke="#1e293b" stroke-width="1.8" />
            <rect x="142" y="30" width="70" height="100" rx="2" fill="#ffffff" stroke="#1e293b" stroke-width="1.8" />
            <line x1="82" y1="52" x2="124" y2="52" stroke="#1e293b" stroke-width="1.6" />
            <line x1="82" y1="68" x2="124" y2="68" stroke="#64748b" stroke-width="1.3" />
            <line x1="82" y1="84" x2="114" y2="84" stroke="#64748b" stroke-width="1.3" />
            <rect x="156" y="50" width="42" height="34" stroke="#d97706" stroke-width="1.5" fill="#fff8eb" />
            <line x1="156" y1="98" x2="198" y2="98" stroke="#64748b" stroke-width="1.3" />
        @elseif($kind === 'community-qa')
            <rect x="68" y="30" width="110" height="68" rx="3" fill="#ffffff" stroke="#1e293b" stroke-width="1.8" />
            <line x1="84" y1="52" x2="158" y2="52" stroke="#1e293b" stroke-width="1.6" />
            <line x1="84" y1="68" x2="140" y2="68" stroke="#64748b" stroke-width="1.4" />
            <rect x="116" y="76" width="96" height="54" rx="3" fill="#fff8eb" stroke="#1e293b" stroke-width="1.8" />
            <line x1="132" y1="98" x2="194" y2="98" stroke="#d97706" stroke-width="1.8" />
            <line x1="132" y1="112" x2="176" y2="112" stroke="#64748b" stroke-width="1.4" />
        @else
            <rect x="74" y="30" width="132" height="100" rx="3" fill="#ffffff" stroke="#1e293b" stroke-width="1.8" />
            <line x1="74" y1="54" x2="206" y2="54" stroke="#1e293b" stroke-width="1.6" />
            <rect x="92" y="68" width="24" height="20" fill="#ffad20" stroke="#101a2c" stroke-width="1.2" />
            <rect x="128" y="68" width="24" height="20" stroke="#64748b" stroke-width="1.2" />
            <rect x="164" y="68" width="24" height="20" stroke="#64748b" stroke-width="1.2" />
            <rect x="92" y="96" width="24" height="20" stroke="#64748b" stroke-width="1.2" />
            <rect x="128" y="96" width="24" height="20" stroke="#64748b" stroke-width="1.2" />
        @endif
    </svg>

    @if($label)
        <span class="absolute bottom-2 right-2.5 bg-white/90 border border-[#cfd6e0] px-1.5 py-0.5 rounded-[2px] text-[10px] font-extrabold uppercase tracking-wider text-[#4b5668]">
            {{ $label }}
        </span>
    @endif
</div>
