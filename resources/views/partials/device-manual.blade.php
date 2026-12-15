@php
    $imgUrl = \App\Support\MediaStorage::url($device->image);
    $catSlug = $category?->slug ?? 'handphone';
    $firstFlow = $flows->first();
    $diagUrl = $firstFlow
        ? route('troubleshoot.flow', ['flow_slug' => $firstFlow->slug, 'device' => $device->id, 'restart' => 1])
        : route('troubleshoot.index');
@endphp

<!-- Pita Header Identitas Model Full-Width (0px Sharp) -->
<div class="w-full bg-[#f4f6f9] border-b border-[#dfe4ec]">
    <div class="w-full max-w-[1320px] mx-auto px-4 sm:px-8 py-7 sm:py-9">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-[13px] text-[#4b5668] mb-3.5 flex flex-wrap items-center gap-1.5 font-semibold">
            <a href="{{ route('home') }}" class="font-bold text-[#245cd7] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('guides.index') }}" class="font-bold text-[#245cd7] hover:underline">Panduan</a>
            @if($category)
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.category', $category->slug) }}" class="font-bold text-[#245cd7] hover:underline">{{ $category->name }}</a>
            @endif
            @if($category && $brand)
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.brand', [$category->slug, $brand->slug]) }}" class="font-bold text-[#245cd7] hover:underline">{{ $brand->name }}</a>
            @endif
            @if($category && $brand && $device->series && $device->series_slug)
                <span aria-hidden="true">/</span>
                <a href="{{ route('guides.series', [$category->slug, $brand->slug, $device->series_slug]) }}" class="font-bold text-[#245cd7] hover:underline">{{ $device->series }}</a>
            @endif
            <span aria-hidden="true">/</span>
            <span>{{ $device->name }}</span>
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-[#101a2c] tracking-tight leading-tight">
                    {{ $device->name }}
                </h1>
                <p class="mt-1.5 text-sm sm:text-[15px] text-[#4b5668]">
                    Dokumentasi perbaikan dan pemeriksaan gejala khusus untuk model perangkat ini.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if($brand)
                    <span class="inline-block bg-white border border-[#cfd6e0] text-[#101a2c] text-xs font-extrabold px-2.5 py-1 rounded-none">
                        {{ $brand->name }}
                    </span>
                @endif
                @if($device->model_number)
                    <span class="inline-block bg-white border border-[#cfd6e0] text-[#3e4a5c] text-xs font-bold px-2.5 py-1 rounded-none">
                        Model {{ $device->model_number }}
                    </span>
                @endif
                @if($device->release_year)
                    <span class="inline-block bg-white border border-[#cfd6e0] text-[#3e4a5c] text-xs font-bold px-2.5 py-1 rounded-none">
                        Rilis {{ $device->release_year }}
                    </span>
                @endif
                @if($overallScore !== null)
                    <span class="inline-block bg-[#fff3db] border border-[#f2d291] text-[#7c4a00] text-xs font-extrabold px-2.5 py-1 rounded-none">
                        Skor Kemudahan Perbaikan: {{ number_format($overallScore, 1) }}/10
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="w-full max-w-[1320px] mx-auto px-4 sm:px-8 py-10 space-y-12">

    <!-- Panel Atas Model Asimetris 5:7 (Sudut Tegas Mikro 3px) -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <div class="lg:col-span-5 min-h-[240px] sm:min-h-[280px] border border-[#dfe4ec] rounded-none bg-white flex items-center justify-center overflow-hidden">
            @if($imgUrl)
                <img src="{{ $imgUrl }}" alt="{{ $device->name }}" width="480" height="360" fetchpriority="high" class="w-full h-full max-h-[285px] object-contain p-2.5 bg-white">
            @else
                <x-device-svg-illustration :category="$catSlug" :brand="$brand?->slug" class="w-full h-52" />
            @endif
        </div>

        <div class="lg:col-span-7 p-6 sm:p-7 bg-white border border-[#dfe4ec] rounded-none flex flex-col items-start justify-between">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#101a2c] tracking-tight">
                    Bantuan perbaikan {{ $device->name }}
                </h2>
                <p class="mt-2 text-sm sm:text-[15px] text-[#4b5668] leading-relaxed">
                    {{ $device->description ?? 'Pilih panduan perbaikan langkah demi langkah di bawah ini, atau jalankan pemeriksaan gejala awal jika belum yakin bagian mana yang rusak.' }}
                </p>
            </div>

            <div class="w-full pt-5 mt-5 border-t border-[#e8ecf2] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ $diagUrl }}" class="px-5 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-none bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
                        Cek gejala
                    </a>
                    <a href="{{ route('community.index') }}" class="px-5 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-none bg-white hover:bg-[#f4f6f9] border border-[#cfd6e0] text-[#101a2c] font-extrabold text-sm transition-colors">
                        Diskusi perangkat
                    </a>
                </div>

                <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-xs sm:text-[13px]">
                    <a href="{{ route('community.guides.create', ['device' => $device->id]) }}" class="font-extrabold text-[#245cd7] hover:underline py-1">
                        Tulis Panduan untuk Model Ini
                    </a>
                    <a href="{{ route('service-centers.index', ['brand' => $device->brand_id]) }}" class="font-extrabold text-[#245cd7] hover:underline py-1">
                        Service center resmi {{ $brand?->name ?? '' }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Panduan Tersedia -->
    <section>
        <div class="flex flex-wrap items-end justify-between gap-4 mb-5 pb-3 border-b border-[#dfe4ec]">
            <h2 class="text-2xl sm:text-[26px] font-extrabold text-[#101a2c] tracking-tight">
                Panduan tersedia
            </h2>
            <span class="text-xs sm:text-sm font-bold text-[#4b5668]">
                {{ $guides->count() }} prosedur terbit
            </span>
        </div>

        @if($guides->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($guides as $guide)
                    @include('partials.guide-card', ['guide' => $guide, 'variant' => $loop->index, 'showSummary' => true])
                @endforeach
            </div>
        @else
            <div class="border border-[#dfe4ec] rounded-none p-8 text-center space-y-3 bg-[#fafbfc]">
                <p class="text-sm sm:text-[15px] font-extrabold text-[#101a2c]">
                    Belum ada panduan untuk model ini.
                </p>
                <p class="text-xs sm:text-sm text-[#4b5668] max-w-md mx-auto">
                    Pernah memperbaiki {{ $device->name }}? Bagikan panduan langkah demi langkahmu agar dapat membantu pengguna lain setelah ditinjau Admin.
                </p>
                <div>
                    <a href="{{ route('community.guides.create', ['device' => $device->id]) }}" class="px-5 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-none bg-[#ffad20] hover:bg-[#f2a012] text-[#101a2c] font-extrabold text-sm transition-colors">
                        Tulis panduan pertama
                    </a>
                </div>
            </div>
        @endif
    </section>

    <!-- Rincian Teknis & Gejala Spesifik (Panel Lipat Sudut Tegas 3px) -->
    @if($problems->isNotEmpty() || $device->repairabilityScores->isNotEmpty() || (is_array($device->specifications) && !empty($device->specifications)))
        <section class="space-y-3">
            @if($problems->isNotEmpty())
                <details class="border border-[#dfe4ec] rounded-none bg-white group">
                    <summary class="list-none [&::-webkit-details-marker]:hidden flex items-center justify-between gap-4 px-5 py-4 min-h-[44px] text-sm sm:text-[15px] font-extrabold text-[#101a2c] hover:bg-[#f4f6f9] transition-colors">
                        <span>Daftar gejala umum pada {{ $device->name }} ({{ $problems->count() }})</span>
                        <svg class="w-4 h-4 text-[#4b5668] transition-transform group-open:rotate-180 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <div class="px-5 pb-4 border-t border-[#dfe4ec] divide-y divide-[#e8ecf2]">
                        @foreach($problems as $prob)
                            @php
                                $matchingFlow = $flows->get($prob->id);
                                $href = $matchingFlow
                                    ? route('troubleshoot.flow', ['flow_slug' => $matchingFlow->slug, 'device' => $device->id, 'restart' => 1])
                                    : route('troubleshoot.index');
                            @endphp
                            <a href="{{ $href }}" class="py-3.5 min-h-[44px] flex flex-col sm:flex-row sm:items-center justify-between gap-2 group/item">
                                <div>
                                    <h3 class="text-sm font-extrabold text-[#101a2c] group-hover/item:text-[#245cd7]">{{ $prob->name }}</h3>
                                    @if($prob->short_description)
                                        <p class="text-xs text-[#4b5668] mt-0.5">{{ $prob->short_description }}</p>
                                    @endif
                                </div>
                                <span class="text-xs font-extrabold text-[#245cd7] group-hover/item:underline flex-shrink-0">
                                    {{ $matchingFlow ? 'Mulai cek gejala (' . $matchingFlow->questions_count . ' pertanyaan)' : 'Buka cek gejala' }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </details>
            @endif

            @if($device->repairabilityScores->isNotEmpty() || (is_array($device->specifications) && !empty($device->specifications)))
                <details class="border border-[#dfe4ec] rounded-none bg-white group">
                    <summary class="list-none [&::-webkit-details-marker]:hidden flex items-center justify-between gap-4 px-5 py-4 min-h-[44px] text-sm sm:text-[15px] font-extrabold text-[#101a2c] hover:bg-[#f4f6f9] transition-colors">
                        <span>Rincian skor perbaikan per komponen & spesifikasi teknis</span>
                        <svg class="w-4 h-4 text-[#4b5668] transition-transform group-open:rotate-180 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <div class="px-5 py-5 border-t border-[#dfe4ec] space-y-6">
                        @if($device->repairabilityScores->isNotEmpty())
                            <div class="space-y-3">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#4b5668]">Kemudahan Perbaikan per Komponen</h3>
                                <div class="divide-y divide-[#e8ecf2] border-y border-[#e8ecf2]">
                                    @foreach($device->repairabilityScores as $item)
                                        <div class="py-3 flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 text-sm">
                                            <div>
                                                <span class="font-bold text-[#101a2c]">{{ $item->component_name }}</span>
                                                @if($item->reason)
                                                    <p class="text-xs text-[#4b5668] mt-0.5">{{ $item->reason }}</p>
                                                @endif
                                            </div>
                                            <span class="font-extrabold text-[#101a2c] flex-shrink-0">{{ number_format((float) $item->score, 1) }} / 10</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if(is_array($device->specifications) && !empty($device->specifications))
                            <div class="space-y-2">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#4b5668]">Spesifikasi Teknis</h3>
                                <dl class="divide-y divide-[#e8ecf2] border-y border-[#e8ecf2] text-sm">
                                    @foreach($device->specifications as $key => $val)
                                        <div class="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                                            <dt class="text-[#4b5668] font-medium">{{ $key }}</dt>
                                            <dd class="sm:col-span-2 text-[#101a2c] font-bold">{{ $val }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        @endif
                    </div>
                </details>
            @endif
        </section>
    @endif

</div>
