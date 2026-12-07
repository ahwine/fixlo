@props(['slug' => '', 'class' => 'w-full h-36'])

@php
    $key = strtolower((string) $slug);
@endphp

@if(str_contains($key, 'obeng') || str_contains($key, 'screwdriver') || str_contains($key, 'pentalobe') || str_contains($key, 'phillips'))
    {{-- Orthographic diagram: precision screwdriver case & bit set --}}
    <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 240 150" fill="none" aria-hidden="true">
        <rect x="34" y="16" width="72" height="118" rx="6" fill="#1e293b" />
        <rect x="40" y="22" width="60" height="106" rx="4" fill="#334155" />
        <text x="70" y="80" text-anchor="middle" fill="#cbd5e1" font-size="8" font-weight="700" font-family="sans-serif" letter-spacing="1">FIXLO</text>

        <rect x="116" y="20" width="88" height="114" rx="5" fill="#0c1527" stroke="#334155" stroke-width="2" />
        {{-- Left & right precision bit racks --}}
        @foreach([32, 54, 76, 98] as $y)
            <rect x="123" y="{{ $y }}" width="24" height="6" rx="1.5" fill="#1e293b" />
            <rect x="126" y="{{ $y - 8 }}" width="4" height="14" rx="1" fill="#94a3b8" />
            <rect x="134" y="{{ $y - 8 }}" width="4" height="14" rx="1" fill="#cbd5e1" />
            <rect x="142" y="{{ $y - 8 }}" width="4" height="14" rx="1" fill="#94a3b8" />

            <rect x="173" y="{{ $y }}" width="24" height="6" rx="1.5" fill="#1e293b" />
            <rect x="176" y="{{ $y - 8 }}" width="4" height="14" rx="1" fill="#cbd5e1" />
            <rect x="184" y="{{ $y - 8 }}" width="4" height="14" rx="1" fill="#94a3b8" />
            <rect x="192" y="{{ $y - 8 }}" width="4" height="14" rx="1" fill="#cbd5e1" />
        @endforeach
        {{-- Center precision driver handle --}}
        <rect x="155" y="28" width="10" height="12" rx="2" fill="#f59e0b" />
        <rect x="154" y="40" width="12" height="58" rx="3" fill="#2563eb" />
        <line x1="154" y1="54" x2="166" y2="54" stroke="#1d4ed8" stroke-width="2" />
        <line x1="154" y1="78" x2="166" y2="78" stroke="#1d4ed8" stroke-width="2" />
        <rect x="158" y="98" width="4" height="22" fill="#cbd5e1" />
        <polygon points="158,120 162,120 160.5,127 159.5,127" fill="#f59e0b" />
    </svg>
@elseif(str_contains($key, 'spudger') || str_contains($key, 'pick') || str_contains($key, 'opening') || str_contains($key, 'suction'))
    {{-- Orthographic diagram: nylon spudgers, opening picks & suction lifter --}}
    <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 240 150" fill="none" aria-hidden="true">
        {{-- Triangle opening picks --}}
        <path d="M56 20 L74 50 Q56 54 38 50 Z" fill="#2563eb" />
        <path d="M84 36 L102 66 Q84 70 66 66 Z" fill="#3b82f6" />
        {{-- Nylon pry spudgers --}}
        <path d="M36 68 L42 60 L48 68 L46 130 L38 130 Z" fill="#1d4ed8" />
        <rect x="37" y="88" width="10" height="24" rx="2" fill="#0c1527" />

        <path d="M64 80 L78 80 L74 96 L74 130 L68 130 L68 96 Z" fill="#2563eb" />
        {{-- Suction cup lifter --}}
        <circle cx="132" cy="42" r="20" fill="#e2e8f0" stroke="#94a3b8" stroke-width="2" />
        <circle cx="132" cy="34" r="9" stroke="#0c1527" stroke-width="2.5" fill="none" />
        <rect x="127" y="39" width="10" height="9" rx="2" fill="#0c1527" />
        {{-- Wide metal/ESD opening blade --}}
        <rect x="116" y="74" width="24" height="56" rx="5" fill="#cbd5e1" stroke="#94a3b8" stroke-width="1.5" />
        <rect x="116" y="96" width="24" height="34" rx="3" fill="#0c1527" />
        <text x="128" y="116" text-anchor="middle" fill="#f59e0b" font-size="6.5" font-weight="700" font-family="sans-serif">PRY</text>
        {{-- Dual-ended pry tool --}}
        <polygon points="172,24 184,24 181,42 175,42" fill="#94a3b8" />
        <rect x="172" y="42" width="12" height="66" rx="3" fill="#0c1527" />
        <rect x="172" y="54" width="12" height="42" fill="#2563eb" />
        <polygon points="175,108 181,108 185,128 171,128" fill="#94a3b8" />
    </svg>
@elseif(str_contains($key, 'pinset') || str_contains($key, 'tweezer') || str_contains($key, 'esd'))
    {{-- Orthographic diagram: anti-static ESD precision tweezers pair --}}
    <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 240 150" fill="none" aria-hidden="true">
        {{-- Straight precision tweezers --}}
        <path d="M86 18 L94 18 L100 106 L96 132 L94 132 L92 106 L90 42 L88 106 L86 132 L84 132 L80 106 Z" fill="#0c1527" />
        <rect x="83" y="54" width="14" height="34" rx="2" fill="#2563eb" />
        <polygon points="84,124 86,124 85.5,134 84.5,134" fill="#cbd5e1" />
        <polygon points="94,124 96,124 95.5,134 94.5,134" fill="#cbd5e1" />

        {{-- Curved tip ESD tweezers --}}
        <path d="M142 18 L150 18 L156 102 L162 128 L159 129 L150 104 L146 42 L143 104 L152 129 L149 130 L137 104 Z" fill="#1e293b" />
        <rect x="139" y="54" width="14" height="34" rx="2" fill="#f59e0b" />
    </svg>
@elseif(str_contains($key, 'alkohol') || str_contains($key, 'pasta') || str_contains($key, 'thermal') || str_contains($key, 'microfiber'))
    {{-- Orthographic diagram: isopropyl alcohol bottle, thermal syringe & lint-free pad --}}
    <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 240 150" fill="none" aria-hidden="true">
        {{-- IPA 99% bottle --}}
        <rect x="52" y="22" width="16" height="10" rx="2" fill="#2563eb" />
        <rect x="48" y="32" width="24" height="8" rx="2" fill="#0c1527" />
        <rect x="38" y="40" width="44" height="88" rx="7" fill="#f1f5f9" stroke="#94a3b8" stroke-width="2" />
        <rect x="42" y="62" width="36" height="40" rx="3" fill="#0c1527" />
        <text x="60" y="81" text-anchor="middle" fill="#ffffff" font-size="8" font-weight="700" font-family="sans-serif">IPA 99%</text>
        <text x="60" y="93" text-anchor="middle" fill="#f59e0b" font-size="6.5" font-weight="700" font-family="sans-serif">CLEANER</text>

        {{-- Thermal / applicator syringe --}}
        <rect x="108" y="24" width="16" height="8" rx="2" fill="#64748b" />
        <rect x="113" y="32" width="6" height="22" fill="#94a3b8" />
        <rect x="104" y="54" width="24" height="52" rx="3" fill="#1e293b" />
        <rect x="108" y="64" width="16" height="28" rx="1.5" fill="#2563eb" />
        <polygon points="112,106 120,106 117.5,126 114.5,126" fill="#f59e0b" />

        {{-- Microfiber cleaning pad --}}
        <rect x="148" y="66" width="54" height="54" rx="6" fill="#dbeafe" stroke="#2563eb" stroke-width="1.8" />
        <line x1="156" y1="78" x2="194" y2="78" stroke="#93c5fd" stroke-width="2" />
        <line x1="156" y1="92" x2="194" y2="92" stroke="#93c5fd" stroke-width="2" />
        <line x1="156" y1="106" x2="184" y2="106" stroke="#93c5fd" stroke-width="2" />
    </svg>
@elseif(str_contains($key, 'heat') || str_contains($key, 'panas'))
    {{-- Orthographic diagram: controlled hot-air opener tool --}}
    <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 240 150" fill="none" aria-hidden="true">
        <rect x="46" y="46" width="96" height="36" rx="10" fill="#0c1527" />
        <rect x="60" y="54" width="52" height="10" rx="4" fill="#2563eb" />
        <rect x="142" y="53" width="26" height="22" rx="3" fill="#94a3b8" />
        <path d="M98 82 L118 82 L126 128 L104 128 Z" fill="#1e293b" />
        <rect x="102" y="94" width="8" height="14" rx="2" fill="#f59e0b" />
        {{-- Gentle heat wave lines --}}
        <path d="M178 55 Q186 51 194 55 T210 55" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" />
        <path d="M178 65 Q186 61 194 65 T210 65" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" />
        <path d="M178 75 Q186 71 194 75 T210 75" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" />
    </svg>
@else
    {{-- Orthographic diagram: anti-static cleaning brush & precision air blower --}}
    <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 240 150" fill="none" aria-hidden="true">
        {{-- ESD cleaning brush --}}
        <rect x="66" y="22" width="24" height="22" rx="2" fill="#f59e0b" />
        <line x1="71" y1="22" x2="71" y2="36" stroke="#b45309" stroke-width="1.5" />
        <line x1="78" y1="22" x2="78" y2="36" stroke="#b45309" stroke-width="1.5" />
        <line x1="85" y1="22" x2="85" y2="36" stroke="#b45309" stroke-width="1.5" />
        <rect x="64" y="42" width="28" height="10" rx="2" fill="#94a3b8" />
        <rect x="72" y="52" width="12" height="76" rx="5" fill="#0c1527" />

        {{-- Precision air blower bulb --}}
        <polygon points="154,20 160,20 162,54 152,54" fill="#2563eb" />
        <ellipse cx="157" cy="92" rx="28" ry="38" fill="#1e293b" />
        <ellipse cx="157" cy="92" rx="18" ry="26" fill="#334155" />
    </svg>
@endif
