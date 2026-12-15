@props([
    'category' => 'handphone',
    'brand' => null,
    'class' => 'w-full h-full',
])

@php
    $cat = strtolower((string) $category);
    $catKey = match (true) {
        str_contains($cat, 'tablet') => 'tablet',
        str_contains($cat, 'laptop') || $cat === 'pc' => 'laptop-pc',
        $cat === 'mac' => 'mac',
        str_contains($cat, 'console') || str_contains($cat, 'konsol') => 'console',
        default => 'handphone',
    };
    $brandKey = $brand ? strtolower((string) $brand) : null;
    $variant = $brandKey ? "{$catKey}:{$brandKey}" : $catKey;
@endphp

<svg
    {{ $attributes->merge(['class' => 'block select-none ' . $class]) }}
    viewBox="0 0 260 165"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    aria-hidden="true"
>
    @switch($variant)
        {{-- =========================================================
             HANDPHONE: BRAND VARIANTS
             ========================================================= --}}
        @case('handphone:apple')
            {{-- Isometric Triple-Lens Smartphone (Rear-Up Technical Axonometric) --}}
            <ellipse cx="132" cy="126" rx="74" ry="16" fill="#f1f5f9" />
            {{-- Extruded titanium chassis thickness --}}
            <path d="M52 94L138 44L208 84V95L122 145L52 105V94Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <path d="M122 134L208 84V95L122 145V134Z" fill="#94a3b8" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Top back-glass plane --}}
            <polygon points="52,94 138,44 208,84 122,134" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Subtle glass sheen --}}
            <polygon points="68,93 138,52 160,65 90,106" fill="#f1f5f9" />
            {{-- Raised isometric camera plateau --}}
            <path d="M114 66L142 50L170 66V71L142 87L114 71V66Z" fill="#dce3ed" stroke="#101a2c" stroke-width="1.8" stroke-linejoin="round" />
            <polygon points="114,66 142,50 170,66 142,82" fill="#f8fafc" stroke="#101a2c" stroke-width="1.8" stroke-linejoin="round" />
            {{-- 3 Isometric Camera Rings --}}
            <ellipse cx="141" cy="59" rx="7.5" ry="4.6" fill="#101a2c" />
            <ellipse cx="141" cy="59" rx="3.4" ry="2.1" fill="#ffad20" />
            <ellipse cx="129" cy="66" rx="7.5" ry="4.6" fill="#101a2c" />
            <ellipse cx="129" cy="66" rx="3.2" ry="1.9" fill="#94a3b8" />
            <ellipse cx="143" cy="73" rx="7.5" ry="4.6" fill="#101a2c" />
            <ellipse cx="143" cy="73" rx="3.2" ry="1.9" fill="#94a3b8" />
            <ellipse cx="156" cy="66" rx="3.2" ry="2" fill="#64748b" />
            {{-- Wireless coil center ring motif --}}
            <ellipse cx="122" cy="95" rx="18" ry="10.5" stroke="#cbd5e1" stroke-width="1.8" stroke-dasharray="4 3" />
            {{-- Bottom port & speaker detail on left-front rail --}}
            <line x1="82" y1="117" x2="92" y2="123" stroke="#101a2c" stroke-width="2.2" stroke-linecap="round" />
            <circle cx="73" cy="112" r="1.4" fill="#101a2c" />
            <circle cx="101" cy="128" r="1.4" fill="#101a2c" />
            {{-- Side buttons on right-front rail --}}
            <line x1="154" y1="121" x2="164" y2="115" stroke="#101a2c" stroke-width="2" stroke-linecap="round" />
            <line x1="172" y1="110" x2="180" y2="105" stroke="#101a2c" stroke-width="2" stroke-linecap="round" />
            @break

        @case('handphone:samsung')
            {{-- Sharp-Cornered Isometric Ultra Phone + Precision Stylus --}}
            <ellipse cx="132" cy="128" rx="78" ry="15" fill="#f1f5f9" />
            {{-- Sharp rectangular slab body --}}
            <path d="M44 94L134 42L196 78V88L106 140L44 104V94Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <path d="M106 130L196 78V88L106 140V130Z" fill="#94a3b8" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="44,94 134,42 196,78 106,130" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Edge-to-edge display --}}
            <polygon points="51,94 133,47 189,79 107,126" fill="#edf2f7" stroke="#101a2c" stroke-width="1.6" stroke-linejoin="round" />
            <polygon points="51,94 133,47 156,60 74,107" fill="#f8fafc" />
            {{-- Punch-hole front camera --}}
            <ellipse cx="160" cy="64" rx="2.5" ry="1.5" fill="#101a2c" />
            {{-- Clean isometric UI blocks on screen --}}
            <polygon points="116,66 142,51 168,66 142,81" fill="#ffffff" stroke="#94a3b8" stroke-width="1.4" />
            <polygon points="88,83 114,68 128,76 102,91" fill="#ffad20" stroke="#101a2c" stroke-width="1.4" />
            <polygon points="107,94 121,86 139,96 125,104" fill="#cbd5e1" />
            {{-- Isometric S-Pen Stylus alongside --}}
            <path d="M138 134L216 89L222 92L144 137L134 139L138 134Z" fill="#101a2c" stroke="#101a2c" stroke-width="1.6" stroke-linejoin="round" />
            <polygon points="212,91 218,88 223,91 217,94" fill="#ffad20" stroke="#101a2c" stroke-width="1.4" />
            @break

        @case('handphone:xiaomi')
            {{-- Isometric Flagship Phone with Circular Optical Camera Island --}}
            <ellipse cx="130" cy="126" rx="74" ry="15" fill="#f1f5f9" />
            <path d="M50 94L138 43L206 82V93L118 144L50 105V94Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <path d="M118 133L206 82V93L118 144V133Z" fill="#94a3b8" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="50,94 138,43 206,82 118,133" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Large circular isometric camera module --}}
            <ellipse cx="148" cy="73" rx="25" ry="15" fill="#cbd5e1" stroke="#101a2c" stroke-width="1.8" />
            <ellipse cx="148" cy="70" rx="25" ry="15" fill="#101a2c" stroke="#101a2c" stroke-width="1.8" />
            <ellipse cx="148" cy="70" rx="21" ry="12.4" fill="#1e293b" stroke="#94a3b8" stroke-width="1.2" />
            {{-- 4 symmetric lenses + amber optical coating --}}
            <ellipse cx="140" cy="66" rx="5.2" ry="3.1" fill="#0f172a" stroke="#ffad20" stroke-width="1.6" />
            <ellipse cx="155" cy="66" rx="5.2" ry="3.1" fill="#0f172a" stroke="#cbd5e1" stroke-width="1.4" />
            <ellipse cx="140" cy="74" rx="5.2" ry="3.1" fill="#0f172a" stroke="#cbd5e1" stroke-width="1.4" />
            <ellipse cx="155" cy="74" rx="5.2" ry="3.1" fill="#0f172a" stroke="#cbd5e1" stroke-width="1.4" />
            {{-- Clean industrial seam line --}}
            <line x1="78" y1="98" x2="120" y2="122" stroke="#cbd5e1" stroke-width="1.6" />
            <line x1="80" y1="117" x2="90" y2="123" stroke="#101a2c" stroke-width="2.2" stroke-linecap="round" />
            @break

        @case('handphone:realme')
            {{-- Isometric Twin-Ring Camera Smartphone with Vertical Precision Stripe --}}
            <ellipse cx="130" cy="126" rx="74" ry="15" fill="#f1f5f9" />
            <path d="M50 94L138 43L206 82V93L118 144L50 105V94Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <path d="M118 133L206 82V93L118 144V133Z" fill="#94a3b8" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="50,94 138,43 206,82 118,133" fill="#f8fafc" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Precision amber track stripe running down the back --}}
            <polygon points="72,106 160,55 166,59 78,110" fill="#ffe3a8" stroke="#101a2c" stroke-width="1.2" />
            {{-- Twin oversized circular lens rings --}}
            <ellipse cx="145" cy="64" rx="11" ry="6.8" fill="#ffffff" stroke="#101a2c" stroke-width="2" />
            <ellipse cx="145" cy="64" rx="6.5" ry="4" fill="#101a2c" />
            <ellipse cx="145" cy="64" rx="2.6" ry="1.6" fill="#ffad20" />
            <ellipse cx="126" cy="75" rx="11" ry="6.8" fill="#ffffff" stroke="#101a2c" stroke-width="2" />
            <ellipse cx="126" cy="75" rx="6.5" ry="4" fill="#101a2c" />
            <ellipse cx="126" cy="75" rx="2.6" ry="1.6" fill="#94a3b8" />
            <ellipse cx="145" cy="77" rx="3" ry="1.8" fill="#ffad20" stroke="#101a2c" stroke-width="1.2" />
            <line x1="80" y1="117" x2="90" y2="123" stroke="#101a2c" stroke-width="2.2" stroke-linecap="round" />
            @break

        @case('handphone')
            {{-- Default Category: Isometric Smartphone + Modular Internal Accent --}}
            <ellipse cx="130" cy="127" rx="76" ry="15" fill="#f1f5f9" />
            <path d="M48 94L138 42L208 82V93L118 145L48 105V94Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <path d="M118 134L208 82V93L118 145V134Z" fill="#94a3b8" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="48,94 138,42 208,82 118,134" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Illuminated display glass --}}
            <polygon points="57,94 137,48 199,83 119,129" fill="#edf2f7" stroke="#101a2c" stroke-width="1.6" stroke-linejoin="round" />
            <polygon points="57,94 137,48 164,63 84,109" fill="#f8fafc" />
            {{-- Top speaker island --}}
            <line x1="158" y1="63" x2="169" y2="69" stroke="#101a2c" stroke-width="2.6" stroke-linecap="round" />
            {{-- Crisp diagnostic grid tiles on display --}}
            <polygon points="116,69 138,56 156,66 134,79" fill="#ffad20" stroke="#101a2c" stroke-width="1.5" stroke-linejoin="round" />
            <polygon points="138,81 160,68 178,78 156,91" fill="#ffffff" stroke="#101a2c" stroke-width="1.4" stroke-linejoin="round" />
            <polygon points="91,83 113,70 131,80 109,93" fill="#ffffff" stroke="#101a2c" stroke-width="1.4" stroke-linejoin="round" />
            <polygon points="113,95 135,82 153,92 131,105" fill="#cbd5e1" stroke="#101a2c" stroke-width="1.4" stroke-linejoin="round" />
            {{-- USB-C port & bottom screw markers --}}
            <line x1="78" y1="116" x2="88" y2="122" stroke="#101a2c" stroke-width="2.2" stroke-linecap="round" />
            <circle cx="70" cy="112" r="1.5" fill="#101a2c" />
            <circle cx="96" cy="127" r="1.5" fill="#101a2c" />
            @break

        {{-- =========================================================
             TABLET: CATEGORY & BRAND VARIANTS
             ========================================================= --}}
        @case('tablet:apple')
            {{-- Isometric Flat-Edge iPad + Docked Magnetic Pencil --}}
            <ellipse cx="132" cy="129" rx="86" ry="16" fill="#f1f5f9" />
            <path d="M36 90L132 35L222 87V96L126 151L36 99V90Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <path d="M126 142L222 87V96L126 151V142Z" fill="#94a3b8" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="36,90 132,35 222,87 126,142" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="46,90 132,41 212,87 126,136" fill="#edf2f7" stroke="#101a2c" stroke-width="1.6" stroke-linejoin="round" />
            <polygon points="46,90 132,41 168,62 82,111" fill="#f8fafc" />
            {{-- Split view workspace --}}
            <polygon points="62,90 130,51 158,67 90,106" fill="#ffffff" stroke="#94a3b8" stroke-width="1.3" />
            <polygon points="96,109 164,70 196,88 128,127" fill="#dce3ed" stroke="#94a3b8" stroke-width="1.3" />
            <polygon points="118,80 134,71 148,79 132,88" fill="#ffad20" stroke="#101a2c" stroke-width="1.4" />
            {{-- Magnetic stylus docked on top-right rail --}}
            <path d="M150 41L208 75L204 78L146 44L150 41Z" fill="#ffffff" stroke="#101a2c" stroke-width="1.6" stroke-linejoin="round" />
            <polygon points="146,44 141,40 150,41" fill="#ffad20" stroke="#101a2c" stroke-width="1.4" />
            @break

        @case('tablet:samsung')
            {{-- Wide 16:10 Isometric Galaxy Tab + S-Pen --}}
            <ellipse cx="132" cy="128" rx="88" ry="15" fill="#f1f5f9" />
            <path d="M32 94L138 33L224 83V91L118 152L32 102V94Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <path d="M118 144L224 83V91L118 152V144Z" fill="#94a3b8" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="32,94 138,33 224,83 118,144" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="41,94 138,38 215,83 118,139" fill="#edf2f7" stroke="#101a2c" stroke-width="1.6" />
            {{-- Landscape toolbar & note canvas --}}
            <polygon points="48,94 137,43 147,49 58,100" fill="#101a2c" />
            <polygon points="65,103 154,52 204,81 115,132" fill="#ffffff" stroke="#94a3b8" stroke-width="1.3" />
            <path d="M102 96Q126 78 154 90" stroke="#ffad20" stroke-width="3" stroke-linecap="round" />
            {{-- S-Pen resting across corner --}}
            <path d="M154 128L224 88L229 91L159 131L149 133L154 128Z" fill="#101a2c" />
            @break

        @case('tablet:xiaomi')
            {{-- Isometric Unibody Tablet (Rear-Up Square Camera Deco & Quad Speaker Slots) --}}
            <ellipse cx="130" cy="128" rx="84" ry="15" fill="#f1f5f9" />
            <path d="M38 90L134 35L220 85V94L124 149L38 99V90Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <path d="M124 140L220 85V94L124 149V140Z" fill="#94a3b8" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="38,90 134,35 220,85 124,140" fill="#f8fafc" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Square camera deco island --}}
            <polygon points="120,52 138,42 156,52 138,62" fill="#101a2c" stroke="#101a2c" stroke-width="1.6" stroke-linejoin="round" />
            <ellipse cx="135" cy="50" rx="5.5" ry="3.3" fill="#334155" stroke="#ffad20" stroke-width="1.5" />
            <ellipse cx="144" cy="55" rx="4" ry="2.4" fill="#334155" stroke="#cbd5e1" stroke-width="1.2" />
            {{-- Antenna line & pogo dots --}}
            <line x1="56" y1="84" x2="140" y2="133" stroke="#cbd5e1" stroke-width="1.8" />
            <circle cx="88" cy="123" r="1.6" fill="#101a2c" />
            <circle cx="94" cy="126.5" r="1.6" fill="#ffad20" />
            <circle cx="100" cy="130" r="1.6" fill="#101a2c" />
            @break

        @case('tablet:lenovo')
            {{-- Isometric Dual-Tone Productivity Tablet with Kickstand Seam --}}
            <ellipse cx="130" cy="128" rx="84" ry="15" fill="#f1f5f9" />
            <path d="M38 90L134 35L220 85V94L124 149L38 99V90Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <path d="M124 140L220 85V94L124 149V140Z" fill="#94a3b8" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Dual-tone upper & lower metallic planes --}}
            <polygon points="38,90 134,35 220,85 124,140" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="38,90 134,35 166,54 70,109" fill="#dce3ed" stroke="#101a2c" stroke-width="1.8" stroke-linejoin="round" />
            {{-- Pill camera bar + amber badge tab --}}
            <polygon points="122,50 138,41 147,46 131,55" fill="#101a2c" />
            <ellipse cx="134" cy="48" rx="4.2" ry="2.5" fill="#ffad20" />
            <polygon points="56,95 70,87 77,91 63,99" fill="#ffad20" stroke="#101a2c" stroke-width="1.3" />
            @break

        @case('tablet')
            {{-- Default Category: Isometric Tablet + Precision Stylus --}}
            <ellipse cx="130" cy="129" rx="86" ry="15" fill="#f1f5f9" />
            <path d="M36 90L132 35L220 86V95L124 150L36 99V90Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <path d="M124 141L220 86V95L124 150V141Z" fill="#94a3b8" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="36,90 132,35 220,86 124,141" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="46,90 132,41 210,86 124,135" fill="#edf2f7" stroke="#101a2c" stroke-width="1.6" stroke-linejoin="round" />
            <polygon points="46,90 132,41 168,62 82,111" fill="#f8fafc" />
            <polygon points="64,90 128,53 154,68 90,105" fill="#ffffff" stroke="#101a2c" stroke-width="1.4" />
            <polygon points="100,110 164,73 192,89 128,126" fill="#dce3ed" stroke="#101a2c" stroke-width="1.4" />
            <polygon points="116,80 132,71 145,79 129,88" fill="#ffad20" stroke="#101a2c" stroke-width="1.4" />
            {{-- Isometric Stylus --}}
            <path d="M156 132L224 93L229 96L161 135L151 137L156 132Z" fill="#ffffff" stroke="#101a2c" stroke-width="1.8" stroke-linejoin="round" />
            <polygon points="156,132 151,137 161,135" fill="#ffad20" stroke="#101a2c" stroke-width="1.4" />
            @break

        {{-- =========================================================
             LAPTOP & PC: CATEGORY & BRAND VARIANTS
             ========================================================= --}}
        @case('laptop-pc:asus')
            {{-- Isometric ROG/Zenbook Slash Laptop + Compact ROG Tower --}}
            <ellipse cx="132" cy="134" rx="92" ry="16" fill="#f1f5f9" />
            {{-- Compact ROG Desktop Tower (Right/Rear) --}}
            <polygon points="150,28 184,14 218,32 184,46" fill="#f8fafc" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="150,28 184,46 184,116 150,98" fill="#dce3ed" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="184,46 218,32 218,102 184,116" fill="#1e293b" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Diagonal amber slash LED on tower front --}}
            <line x1="190" y1="54" x2="212" y2="88" stroke="#ffad20" stroke-width="2.6" stroke-linecap="round" />
            {{-- Open Isometric Laptop (Left/Front) --}}
            <polygon points="38,38 118,14 126,76 46,100" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="44,43 113,22 120,72 51,93" fill="#edf2f7" stroke="#101a2c" stroke-width="1.5" />
            <line x1="56" y1="88" x2="108" y2="27" stroke="#ffad20" stroke-width="2.2" />
            {{-- Keyboard base --}}
            <path d="M46 100L126 76L176 105V112L96 136L46 107V100Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="46,100 126,76 176,105 96,129" fill="#f8fafc" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="60,101 124,82 148,96 84,115" fill="#334155" stroke="#101a2c" stroke-width="1.3" />
            <polygon points="104,116 126,109 138,116 116,123" fill="#dce3ed" stroke="#101a2c" stroke-width="1.2" />
            @break

        @case('laptop-pc:acer')
            {{-- Isometric Dual-Exhaust Gaming Laptop (Nitro/Predator Silhouette) --}}
            <ellipse cx="130" cy="132" rx="88" ry="16" fill="#f1f5f9" />
            {{-- Rear extended thermal exhaust bar --}}
            <polygon points="62,88 148,46 164,55 78,97" fill="#101a2c" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Angled open screen --}}
            <polygon points="46,34 134,10 146,72 58,96" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="53,39 129,18 139,67 63,88" fill="#1e293b" stroke="#101a2c" stroke-width="1.5" />
            {{-- Geometric gaming screen motif --}}
            <polygon points="78,76 104,34 126,58" fill="#334155" />
            <line x1="78" y1="76" x2="104" y2="34" stroke="#ffad20" stroke-width="2.4" />
            {{-- Chamfered gaming deck --}}
            <path d="M58 96L146 72L206 106V114L118 138L58 104V96Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <path d="M118 130L206 106V114L118 138V130Z" fill="#101a2c" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="58,96 146,72 206,106 118,130" fill="#f8fafc" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Backlit WASD accented keyboard --}}
            <polygon points="72,97 144,77 174,94 102,114" fill="#1e293b" stroke="#101a2c" stroke-width="1.4" />
            <polygon points="80,99 94,95 102,100 88,104" fill="#ffad20" />
            <polygon points="124,114 148,107 162,115 138,122" fill="#dce3ed" stroke="#101a2c" stroke-width="1.2" />
            @break

        @case('laptop-pc:lenovo')
            {{-- Isometric ThinkPad (Amber/Red TrackPoint Nub) + ThinkCentre Tiny Box --}}
            <ellipse cx="132" cy="133" rx="90" ry="16" fill="#f1f5f9" />
            {{-- ThinkCentre Tiny Vertical Mini-PC (Rear Right) --}}
            <polygon points="164,34 190,22 214,35 188,47" fill="#dce3ed" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="164,34 188,47 188,112 164,99" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="188,47 214,35 214,100 188,112" fill="#1e293b" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <circle cx="206" cy="48" r="2.2" fill="#ffad20" />
            <line x1="194" y1="62" x2="208" y2="55" stroke="#64748b" stroke-width="2" />
            <line x1="194" y1="68" x2="208" y2="61" stroke="#64748b" stroke-width="2" />
            {{-- Isometric ThinkPad Laptop (Front Left) --}}
            <polygon points="38,38 120,14 128,76 46,100" fill="#dce3ed" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="44,43 115,22 122,72 51,93" fill="#ffffff" stroke="#101a2c" stroke-width="1.5" />
            <path d="M46 100L128 76L180 106V113L98 137L46 107V100Z" fill="#94a3b8" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="46,100 128,76 180,106 98,130" fill="#e2e8f0" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="60,101 126,82 152,97 86,116" fill="#1e293b" stroke="#101a2c" stroke-width="1.4" />
            {{-- Signature center TrackPoint nub! --}}
            <circle cx="107" cy="99" r="3.2" fill="#ffad20" stroke="#101a2c" stroke-width="1.2" />
            <polygon points="106,115 128,108 142,116 120,123" fill="#ffffff" stroke="#101a2c" stroke-width="1.2" />
            @break

        @case('laptop-pc:msi')
            {{-- Isometric Windowed Gaming Desktop PC Tower + Laptop --}}
            <ellipse cx="132" cy="134" rx="92" ry="16" fill="#f1f5f9" />
            {{-- Windowed Mid-Tower Gaming PC (Prominent Left/Center) --}}
            <polygon points="46,30 90,12 142,38 98,56" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="46,30 98,56 98,128 46,102" fill="#f8fafc" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Tempered glass side panel showing CPU cooler & GPU --}}
            <polygon points="53,39 91,58 91,118 53,99" fill="#edf2f7" stroke="#101a2c" stroke-width="1.6" stroke-linejoin="round" />
            <ellipse cx="72" cy="67" rx="10" ry="12" fill="#1e293b" stroke="#101a2c" stroke-width="1.5" />
            <circle cx="72" cy="67" r="4" fill="#ffad20" />
            <polygon points="57,84 87,99 87,108 57,93" fill="#334155" stroke="#101a2c" stroke-width="1.4" />
            {{-- Angular mesh front bezel --}}
            <polygon points="98,56 142,38 142,110 98,128" fill="#1e293b" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <circle cx="120" cy="66" r="8" stroke="#ffad20" stroke-width="1.8" />
            <circle cx="120" cy="90" r="8" stroke="#94a3b8" stroke-width="1.6" />
            {{-- Compact Laptop on Right --}}
            <polygon points="146,56 202,38 208,82 152,100" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="151,60 198,45 203,78 156,93" fill="#dce3ed" stroke="#101a2c" stroke-width="1.3" />
            <polygon points="152,100 208,82 232,96 176,114" fill="#f8fafc" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="162,100 204,87 218,95 176,108" fill="#334155" />
            @break

        @case('laptop-pc')
            {{-- Default Category: Unified Isometric Laptop + Desktop PC Tower Duo --}}
            <ellipse cx="132" cy="134" rx="94" ry="16" fill="#f1f5f9" />
            {{-- Desktop PC Tower (Right/Rear) --}}
            <polygon points="138,24 176,10 218,32 180,46" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="138,24 180,46 180,118 138,96" fill="#edf2f7" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Side glass window with internal fan + GPU bar --}}
            <polygon points="145,34 174,49 174,106 145,91" fill="#ffffff" stroke="#101a2c" stroke-width="1.5" />
            <ellipse cx="160" cy="60" rx="8" ry="10" fill="#dce3ed" stroke="#101a2c" stroke-width="1.5" />
            <circle cx="160" cy="60" r="3.2" fill="#ffad20" />
            <polygon points="148,77 171,89 171,96 148,84" fill="#334155" />
            {{-- Front tower face --}}
            <polygon points="180,46 218,32 218,104 180,118" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <line x1="189" y1="54" x2="209" y2="46" stroke="#101a2c" stroke-width="2" stroke-linecap="round" />
            <circle cx="199" cy="76" r="8" fill="#ffffff" stroke="#101a2c" stroke-width="1.6" />
            <circle cx="199" cy="76" r="2.8" fill="#ffad20" />
            {{-- Open Isometric Laptop (Left/Front) --}}
            <polygon points="36,42 118,18 126,80 44,104" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="42,47 113,26 120,76 49,97" fill="#edf2f7" stroke="#101a2c" stroke-width="1.5" />
            <polygon points="42,47 113,26 88,62 49,97" fill="#f8fafc" />
            <polygon points="66,54 94,45 98,64 70,73" fill="#ffad20" stroke="#101a2c" stroke-width="1.4" />
            {{-- Laptop base & keyboard --}}
            <path d="M44 104L126 80L176 109V116L94 140L44 111V104Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <path d="M94 133L176 109V116L94 140V133Z" fill="#94a3b8" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="44,104 126,80 176,109 94,133" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="58,105 124,86 148,100 82,119" fill="#334155" stroke="#101a2c" stroke-width="1.3" />
            <polygon points="102,119 124,112 136,119 114,126" fill="#dce3ed" stroke="#101a2c" stroke-width="1.2" />
            @break

        {{-- =========================================================
             MAC: CATEGORY & APPLE BRAND
             ========================================================= --}}
        @case('mac:apple')
        @case('mac')
            {{-- Isometric Sleek All-in-One iMac + Unibody MacBook Duo --}}
            <ellipse cx="132" cy="136" rx="92" ry="15" fill="#f1f5f9" />
            {{-- iMac Stand --}}
            <polygon points="146,106 174,96 190,105 162,115" fill="#cbd5e1" stroke="#101a2c" stroke-width="1.8" stroke-linejoin="round" />
            <polygon points="158,76 172,71 176,101 162,106" fill="#dce3ed" stroke="#101a2c" stroke-width="1.8" stroke-linejoin="round" />
            {{-- Sleek iMac 24 Display --}}
            <polygon points="110,24 214,8 220,76 116,92" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="116,29 208,15 213,65 121,79" fill="#edf2f7" stroke="#101a2c" stroke-width="1.5" />
            <polygon points="116,29 178,20 154,74 121,79" fill="#f8fafc" />
            {{-- Signature iMac Chin --}}
            <polygon points="115,80 219,64 220,76 116,92" fill="#dce3ed" stroke="#101a2c" stroke-width="1.8" stroke-linejoin="round" />
            <circle cx="168" cy="78" r="2.6" fill="#ffad20" stroke="#101a2c" stroke-width="1.2" />
            {{-- Foreground Unibody MacBook --}}
            <polygon points="36,56 106,36 112,88 42,108" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="41,60 101,43 106,84 46,101" fill="#edf2f7" stroke="#101a2c" stroke-width="1.4" />
            <path d="M42 108L112 88L156 113V119L86 139L42 114V108Z" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="42,108 112,88 156,113 86,133" fill="#f8fafc" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="54,108 110,92 130,104 74,120" fill="#101a2c" />
            <polygon points="92,120 112,114 123,120 103,126" fill="#dce3ed" stroke="#101a2c" stroke-width="1.1" />
            @break

        {{-- =========================================================
             CONSOLE: CATEGORY & BRAND VARIANTS
             ========================================================= --}}
        @case('console:sony')
            {{-- Isometric Flared-Collar PS5 Vertical Tower + DualSense Controller --}}
            <ellipse cx="130" cy="136" rx="84" ry="15" fill="#f1f5f9" />
            {{-- Circular base stand --}}
            <ellipse cx="110" cy="124" rx="28" ry="11" fill="#94a3b8" stroke="#101a2c" stroke-width="1.8" />
            {{-- Left white sculpted plate --}}
            <path d="M84 22L108 32V126L86 116Q82 70 84 22Z" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Center glossy black core + amber accent LED --}}
            <polygon points="108,30 122,25 122,123 108,126" fill="#101a2c" stroke="#101a2c" stroke-width="1.8" stroke-linejoin="round" />
            <line x1="110" y1="36" x2="110" y2="74" stroke="#ffad20" stroke-width="2" stroke-linecap="round" />
            {{-- Right white sculpted plate --}}
            <path d="M122 25L144 16Q148 66 142 116L122 123V25Z" fill="#dce3ed" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Isometric Dual-Grip Controller in Foreground --}}
            <path d="M134 114Q144 98 160 100H184Q200 98 208 114Q212 128 200 132Q192 133 186 120H158Q152 133 144 132Q130 128 134 114Z" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <path d="M156 118H188L184 124H160L156 118Z" fill="#101a2c" />
            <circle cx="163" cy="115" r="3.4" fill="#334155" />
            <circle cx="181" cy="115" r="3.4" fill="#334155" />
            <circle cx="192" cy="108" r="2.2" fill="#ffad20" />
            <line x1="149" y1="108" x2="155" y2="108" stroke="#101a2c" stroke-width="2" />
            <line x1="152" y1="105" x2="152" y2="111" stroke="#101a2c" stroke-width="2" />
            @break

        @case('console:nintendo')
            {{-- Isometric Hybrid Switch Handheld with Detachable Joy-Con Rails --}}
            <ellipse cx="130" cy="128" rx="88" ry="15" fill="#f1f5f9" />
            {{-- Extruded handheld body --}}
            <path d="M36 90L142 29L222 75V84L116 145L36 99V90Z" fill="#94a3b8" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Left Joy-Con (Slate) --}}
            <polygon points="36,90 56,78 136,124 116,136" fill="#dce3ed" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Center Tablet Unit --}}
            <polygon points="56,78 122,40 202,86 136,124" fill="#1e293b" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="66,79 122,47 192,87 136,119" fill="#edf2f7" stroke="#101a2c" stroke-width="1.5" />
            <polygon points="66,79 122,47 152,64 96,96" fill="#ffffff" />
            {{-- Right Joy-Con (Fixlo Amber Accent) --}}
            <polygon points="122,40 142,29 222,75 202,86" fill="#ffad20" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Thumbsticks & 4-button clusters --}}
            <ellipse cx="74" cy="100" rx="6" ry="3.8" fill="#101a2c" />
            <circle cx="96" cy="113" r="1.8" fill="#101a2c" />
            <circle cx="103" cy="110" r="1.8" fill="#101a2c" />
            <circle cx="103" cy="116" r="1.8" fill="#101a2c" />
            <ellipse cx="184" cy="64" rx="6" ry="3.8" fill="#101a2c" />
            <circle cx="160" cy="50" r="1.8" fill="#101a2c" />
            <circle cx="167" cy="47" r="1.8" fill="#101a2c" />
            <circle cx="167" cy="53" r="1.8" fill="#101a2c" />
            @break

        @case('console:microsoft')
            {{-- Isometric Monolithic Xbox Series X Tower + Controller --}}
            <ellipse cx="132" cy="136" rx="84" ry="15" fill="#f1f5f9" />
            {{-- Monolithic square prism tower --}}
            <polygon points="68,28 106,12 144,28 106,44" fill="#dce3ed" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Top recessed circular exhaust vent --}}
            <ellipse cx="106" cy="28" rx="20" ry="9" fill="#101a2c" />
            <ellipse cx="106" cy="28" rx="11" ry="4.8" fill="#ffad20" />
            <polygon points="68,28 106,44 106,126 68,110" fill="#cbd5e1" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="106,44 144,28 144,110 106,126" fill="#1e293b" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Power button & disc slot --}}
            <circle cx="116" cy="52" r="2.6" fill="#ffffff" />
            <line x1="114" y1="84" x2="114" y2="114" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" />
            {{-- Foreground Controller --}}
            <path d="M128 114Q138 97 156 99H182Q200 97 208 114Q212 129 198 132Q190 132 184 120H154Q148 132 140 132Q124 129 128 114Z" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <circle cx="150" cy="108" r="3.6" fill="#101a2c" />
            <circle cx="178" cy="115" r="3.6" fill="#101a2c" />
            <circle cx="169" cy="104" r="2.2" fill="#ffad20" />
            <circle cx="190" cy="108" r="2" fill="#101a2c" />
            @break

        @case('console:valve')
            {{-- Isometric Steam Deck PC Handheld with Dual Square Trackpads & Grips --}}
            <ellipse cx="130" cy="128" rx="90" ry="15" fill="#f1f5f9" />
            {{-- Ergonomic wide handheld chassis --}}
            <path d="M28 92L144 25L228 73V83L112 150L28 102V92Z" fill="#334155" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="28,92 144,25 228,73 112,140" fill="#dce3ed" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            {{-- Center 16:10 display --}}
            <polygon points="64,84 138,41 194,73 120,116" fill="#101a2c" stroke="#101a2c" stroke-width="1.8" stroke-linejoin="round" />
            <polygon points="71,84 138,45 187,73 120,112" fill="#edf2f7" />
            <polygon points="71,84 138,45 162,59 95,98" fill="#ffffff" />
            {{-- Left thumbstick + square trackpad --}}
            <ellipse cx="64" cy="102" rx="5.8" ry="3.6" fill="#101a2c" stroke="#ffad20" stroke-width="1.5" />
            <polygon points="76,108 88,101 98,107 86,114" fill="#94a3b8" stroke="#101a2c" stroke-width="1.4" />
            {{-- Right thumbstick + square trackpad --}}
            <ellipse cx="170" cy="46" rx="5.8" ry="3.6" fill="#101a2c" stroke="#ffad20" stroke-width="1.5" />
            <polygon points="180,53 192,46 202,52 190,59" fill="#94a3b8" stroke="#101a2c" stroke-width="1.4" />
            @break

        @default
            {{-- Default Console Category: Isometric Home Console Tower + Handheld/Controller --}}
            <ellipse cx="130" cy="136" rx="86" ry="15" fill="#f1f5f9" />
            {{-- Vertical Console Chassis --}}
            <polygon points="66,24 102,10 134,26 98,40" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="66,24 98,40 98,124 66,108" fill="#dce3ed" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <polygon points="98,40 134,26 134,110 98,124" fill="#1e293b" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <line x1="106" y1="48" x2="106" y2="86" stroke="#ffad20" stroke-width="2.4" stroke-linecap="round" />
            {{-- Isometric Gamepad Controller --}}
            <path d="M124 112Q135 94 154 97H184Q203 94 212 112Q216 128 201 132Q192 132 186 119H152Q146 132 137 132Q120 128 124 112Z" fill="#ffffff" stroke="#101a2c" stroke-width="2" stroke-linejoin="round" />
            <circle cx="152" cy="112" r="4" fill="#101a2c" />
            <circle cx="182" cy="112" r="4" fill="#101a2c" />
            <circle cx="194" cy="105" r="2.6" fill="#ffad20" stroke="#101a2c" stroke-width="1.1" />
            <line x1="138" y1="105" x2="146" y2="105" stroke="#101a2c" stroke-width="2" />
            <line x1="142" y1="101" x2="142" y2="109" stroke="#101a2c" stroke-width="2" />
    @endswitch
</svg>
