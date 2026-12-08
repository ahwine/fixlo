@props(['class' => 'w-full block', 'decorative' => false])

<svg
    {{ $attributes->merge(['class' => $class]) }}
    viewBox="0 0 480 370"
    @if($decorative) aria-hidden="true" @else role="img" aria-label="Ilustrasi perangkat dan alat perbaikan" @endif
>
    <defs>
        <linearGradient id="fixlo-hero-mat" x1="0" x2="1" y1="0" y2="1">
            <stop stop-color="#233c56" />
            <stop offset="1" stop-color="#101a2c" />
        </linearGradient>
    </defs>
    <g transform="rotate(-9 260 180)">
        <rect x="42" y="45" width="390" height="280" rx="20" fill="url(#fixlo-hero-mat)" />
        <g stroke="#708198" opacity=".23">
            @for($i = 0; $i < 7; $i++)
                <path d="M{{ 70 + $i * 52 }} 50v270" />
            @endfor
            @for($i = 0; $i < 5; $i++)
                <path d="M45 {{ 85 + $i * 53 }}h385" />
            @endfor
        </g>
        <rect x="155" y="75" width="116" height="225" rx="19" fill="#c4ccd7" />
        <rect x="163" y="83" width="100" height="209" rx="13" fill="#223249" />
        <rect x="175" y="117" width="76" height="115" rx="5" fill="#667b90" />
        <path d="M188 143h50m-50 8h40m-40 54h47" stroke="#b5c5d4" stroke-width="3" />
        <circle cx="184" cy="100" r="8" fill="#a8bbca" />
        <circle cx="206" cy="100" r="6" fill="#a8bbca" />
        <rect x="175" y="241" width="76" height="34" rx="4" fill="#3d5b55" />
        <rect x="287" y="85" width="95" height="201" rx="13" fill="#182333" stroke="#8090a6" stroke-width="3" />
        <rect x="293" y="91" width="83" height="189" rx="9" fill="#57768e" />
        <path d="M293 240l83-115v155h-83z" fill="#7794a9" />
        <rect x="322" y="94" width="29" height="5" rx="2" fill="#172333" />
        <path d="M73 256l54-120" stroke="#c5d3e0" stroke-width="8" />
        <path d="M60 279l13-29 15 7-13 29z" fill="#ffad20" />
        <path d="M117 79l-27 41 42 6z" fill="#ffad20" />
        <circle cx="111" cy="207" r="16" fill="none" stroke="#9db0c4" stroke-width="6" />
        <path d="M390 270l22-101m-10 101l10-101" stroke="#b1c1ce" stroke-width="4" stroke-linecap="round" />
    </g>
</svg>
