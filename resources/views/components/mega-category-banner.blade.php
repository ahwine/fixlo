@props(['slug' => 'handphone', 'class' => 'w-full h-[76px]'])

@php
    $normalized = strtolower((string) $slug);
    $kind = match (true) {
        str_contains($normalized, 'tablet') => 'tablet',
        str_contains($normalized, 'laptop') => 'laptop',
        $normalized === 'pc' => 'pc',
        $normalized === 'mac' => 'mac',
        str_contains($normalized, 'console') || str_contains($normalized, 'konsol') => 'console',
        default => 'handphone',
    };
@endphp

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-none select-none ' . $class]) }}>
    @if($kind === 'handphone')
        {{-- Horizontal close-up: smartphone internal assembly & precision driver on dark slate --}}
        <svg class="w-full h-full block" viewBox="0 0 240 100" fill="none" aria-hidden="true">
            <rect width="240" height="100" fill="#162235" />
            <path d="M0 78L240 42V100H0Z" fill="#1d2c44" />
            <g transform="rotate(-8 118 52)">
                <rect x="44" y="18" width="136" height="66" rx="6" fill="#2b3d59" stroke="#64748b" stroke-width="1.6" />
                <rect x="52" y="24" width="74" height="54" fill="#0f172a" stroke="#475569" stroke-width="1.2" />
                <rect x="132" y="24" width="40" height="26" fill="#1e293b" stroke="#94a3b8" stroke-width="1.2" />
                <circle cx="145" cy="37" r="7" fill="#0b111e" stroke="#ffad20" stroke-width="1.6" />
                <circle cx="161" cy="37" r="5" fill="#0b111e" stroke="#94a3b8" stroke-width="1.3" />
                <rect x="132" y="54" width="40" height="24" fill="#334155" />
                <path d="M64 50h46" stroke="#ffad20" stroke-width="2" />
                <path d="M64 60h30" stroke="#94a3b8" stroke-width="1.5" />
            </g>
            <path d="M188 12L162 46" stroke="#cbd5e1" stroke-width="3.5" />
            <path d="M204 -4L185 18" stroke="#ffad20" stroke-width="7" />
        </svg>
    @elseif($kind === 'tablet')
        {{-- Horizontal close-up: wide tablet display panel lifted with opening pick on warm light studio --}}
        <svg class="w-full h-full block" viewBox="0 0 240 100" fill="none" aria-hidden="true">
            <rect width="240" height="100" fill="#e8edf3" />
            <rect x="28" y="22" width="166" height="62" rx="4" fill="#1e293b" />
            <rect x="34" y="16" width="166" height="62" rx="4" fill="#ffffff" stroke="#334155" stroke-width="1.8" />
            <rect x="42" y="23" width="150" height="48" fill="#cbd5e1" />
            <path d="M42 71L128 23H192V71H42Z" fill="#dbe3ec" />
            {{-- Triangle opening pick wedged at edge --}}
            <polygon points="184,54 216,38 210,72" fill="#ffad20" stroke="#101a2c" stroke-width="1.4" />
        </svg>
    @elseif($kind === 'laptop')
        {{-- Horizontal close-up: laptop dual cooling fans & copper heatpipe assembly --}}
        <svg class="w-full h-full block" viewBox="0 0 240 100" fill="none" aria-hidden="true">
            <rect width="240" height="100" fill="#1e293b" />
            <rect x="18" y="14" width="204" height="72" fill="#0f172a" stroke="#475569" stroke-width="1.5" />
            <circle cx="62" cy="50" r="23" fill="#1e293b" stroke="#64748b" stroke-width="1.5" />
            <circle cx="62" cy="50" r="8" fill="#334155" />
            <circle cx="178" cy="50" r="23" fill="#1e293b" stroke="#64748b" stroke-width="1.5" />
            <circle cx="178" cy="50" r="8" fill="#334155" />
            {{-- Copper thermal heatpipes --}}
            <path d="M62 28H178" stroke="#d97706" stroke-width="5" />
            <path d="M62 35H178" stroke="#f59e0b" stroke-width="3.5" />
            <rect x="102" y="42" width="36" height="26" fill="#1e293b" stroke="#94a3b8" stroke-width="1.3" />
            <rect x="111" y="49" width="18" height="12" fill="#ffad20" />
        </svg>
    @elseif($kind === 'pc')
        {{-- Horizontal close-up: desktop graphics card shroud & dual axial fans on crisp stone --}}
        <svg class="w-full h-full block" viewBox="0 0 240 100" fill="none" aria-hidden="true">
            <rect width="240" height="100" fill="#eef2f6" />
            <rect x="26" y="18" width="188" height="60" fill="#182234" stroke="#0f172a" stroke-width="1.8" />
            <path d="M26 18L54 18L38 78H26V18Z" fill="#25344d" />
            <circle cx="86" cy="48" r="22" fill="#0f172a" stroke="#64748b" stroke-width="1.6" />
            <circle cx="86" cy="48" r="6" fill="#ffad20" />
            <circle cx="156" cy="48" r="22" fill="#0f172a" stroke="#64748b" stroke-width="1.6" />
            <circle cx="156" cy="48" r="6" fill="#ffad20" />
            {{-- PCIe gold connector strip --}}
            <rect x="52" y="78" width="112" height="6" fill="#f59e0b" />
            <line x1="74" y1="78" x2="74" y2="84" stroke="#eef2f6" stroke-width="3" />
        </svg>
    @elseif($kind === 'mac')
        {{-- Horizontal close-up: anodized aluminium unibody profile & battery cells --}}
        <svg class="w-full h-full block" viewBox="0 0 240 100" fill="none" aria-hidden="true">
            <rect width="240" height="100" fill="#dde3ec" />
            <rect x="24" y="14" width="192" height="72" rx="3" fill="#f8fafc" stroke="#64748b" stroke-width="1.6" />
            <rect x="34" y="22" width="172" height="22" fill="#1e293b" />
            <circle cx="120" cy="33" r="6" fill="#334155" stroke="#ffad20" stroke-width="1.5" />
            {{-- 3 Modular battery cells --}}
            <rect x="34" y="49" width="54" height="29" fill="#0f172a" />
            <rect x="93" y="49" width="54" height="29" fill="#1e293b" />
            <rect x="152" y="49" width="54" height="29" fill="#0f172a" />
        </svg>
    @else
        {{-- Horizontal close-up: console turbine fan, M.2 heatsink bay & controller buttons --}}
        <svg class="w-full h-full block" viewBox="0 0 240 100" fill="none" aria-hidden="true">
            <rect width="240" height="100" fill="#121b2d" />
            <path d="M0 18Q90 6 168 22L152 100H0Z" fill="#f1f5f9" />
            <circle cx="72" cy="56" r="26" fill="#1e293b" stroke="#0f172a" stroke-width="2" />
            <circle cx="72" cy="56" r="16" stroke="#64748b" stroke-width="1.4" stroke-dasharray="4 3" />
            <circle cx="72" cy="56" r="5" fill="#ffad20" />
            {{-- M.2 NVMe slot bay --}}
            <rect x="112" y="44" width="32" height="36" fill="#334155" stroke="#0f172a" stroke-width="1.4" />
            <rect x="116" y="49" width="24" height="8" fill="#ffad20" />
            {{-- Right side controller buttons motif --}}
            <circle cx="196" cy="40" r="5" stroke="#94a3b8" stroke-width="1.6" />
            <circle cx="210" cy="54" r="5" stroke="#ffad20" stroke-width="1.8" />
            <circle cx="182" cy="54" r="5" stroke="#94a3b8" stroke-width="1.6" />
            <circle cx="196" cy="68" r="5" stroke="#94a3b8" stroke-width="1.6" />
        </svg>
    @endif
</div>
