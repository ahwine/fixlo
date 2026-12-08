@php
    $imgUrl = \App\Support\MediaStorage::url($device->image);
    $catSlug = $category?->slug ?? 'handphone';
    $firstFlow = $flows->first();
    $diagUrl = $firstFlow
        ? route('troubleshoot.flow', ['flow_slug' => $firstFlow->slug, 'device' => $device->id, 'restart' => 1])
        : route('troubleshoot.index');
@endphp

<div class="max-w-[1230px] mx-auto px-4 sm:px-6 pb-6">

    <!-- Page Intro -->
    <div class="pt-10 sm:pt-12 pb-7">
        <nav aria-label="Breadcrumb" class="text-[13px] text-[#556070] mb-5 flex flex-wrap items-center gap-1.5">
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
            <span aria-hidden="true">/</span>
            <span>{{ $device->name }}</span>
        </nav>

        <h1 class="text-3xl sm:text-[42px] font-extrabold text-[#101a2c] tracking-tight leading-tight">
            {{ $device->name }}
        </h1>
        <p class="mt-2 text-sm sm:text-[15px] text-[#556070]">
            Panduan dan bantuan khusus untuk perangkat ini.
        </p>

        <div class="mt-3 flex flex-wrap items-center gap-2">
            @if($brand)
                <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2.5 py-1 rounded-[5px]">
                    {{ $brand->name }}
                </span>
            @endif
            @if($device->model_number)
                <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2.5 py-1 rounded-[5px]">
                    Model {{ $device->model_number }}
                </span>
            @endif
            @if($device->release_year)
                <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2.5 py-1 rounded-[5px]">
                    Rilis {{ $device->release_year }}
                </span>
            @endif
            @if($overallScore !== null)
                <span class="inline-block bg-[#fff0d4] text-[#885300] text-[11px] font-bold px-2.5 py-1 rounded-[5px]">
                    Skor Kemudahan Perbaikan: {{ number_format($overallScore, 1) }}/10
                </span>
            @endif
        </div>
    </div>

    <!-- Hero Panel Model (Sesuai Fixlo_Redesign.html) -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="h-[210px] sm:h-[255px] bg-[#f5f7fa] rounded-xl flex items-center justify-center overflow-hidden">
            @if($imgUrl)
                <img src="{{ $imgUrl }}" alt="{{ $device->name }}" width="420" height="255" fetchpriority="high" class="w-full h-full object-contain p-4">
            @else
                <x-device-art :slug="$catSlug" class="w-[82%] h-[86%]" />
            @endif
        </div>

        <div class="p-6 sm:p-7 bg-[#f7f8fa] border border-[#e4e8ee] rounded-xl flex flex-col items-start justify-center">
            <h2 class="text-xl sm:text-[23px] font-extrabold text-[#101a2c] tracking-tight">
                Bantuan perbaikan {{ $device->name }}
            </h2>
            <p class="mt-2 text-sm sm:text-[15px] text-[#556070] leading-relaxed">
                {{ $device->description ?? 'Pilih panduan perbaikan yang tersedia di bawah atau jalankan pemeriksaan gejala awal untuk perangkat ini.' }}
            </p>

            <div class="mt-4 flex flex-wrap items-center gap-2.5">
                <a href="{{ $diagUrl }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-[#ffad20] hover:bg-[#f3a112] text-[#142033] font-bold text-sm transition-colors">
                    Cek gejala
                </a>
                <a href="{{ route('community.index') }}" class="px-5 py-3 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-white hover:bg-[#eef1f5] border border-[#cdd5df] text-[#101a2c] font-bold text-sm transition-colors">
                    Diskusi perangkat
                </a>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm">
                <a href="{{ route('community.guides.create', ['device' => $device->id]) }}" class="font-bold text-[#245cd7] hover:underline py-1">
                    + Tulis Panduan untuk Model Ini
                </a>
                <a href="{{ route('service-centers.index', ['brand' => $device->brand_id]) }}" class="font-bold text-[#245cd7] hover:underline py-1">
                    Service center resmi {{ $brand?->name ?? '' }}
                </a>
            </div>
        </div>
    </section>

    <!-- Daftar Panduan Tersedia -->
    <section class="pt-12 sm:pt-[52px]">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-5">
            <div>
                <h2 class="text-2xl sm:text-[28px] font-extrabold text-[#101a2c] tracking-tight">
                    Panduan tersedia
                </h2>
            </div>
            <span class="text-xs sm:text-sm font-semibold text-[#556070]">
                {{ $guides->count() }} panduan
            </span>
        </div>

        @if($guides->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($guides as $guide)
                    @include('partials.guide-card', ['guide' => $guide, 'variant' => $loop->index, 'showSummary' => true])
                @endforeach
            </div>
        @else
            <div class="border border-[#e4e8ee] rounded-xl p-8 text-center space-y-3">
                <p class="text-sm sm:text-[15px] font-bold text-[#101a2c]">
                    Belum ada panduan untuk model ini.
                </p>
                <p class="text-xs sm:text-sm text-[#556070] max-w-md mx-auto">
                    Pernah memperbaiki {{ $device->name }}? Bagikan panduan langkah demi langkahmu agar dapat membantu pengguna lain setelah ditinjau Admin.
                </p>
                <div>
                    <a href="{{ route('community.guides.create', ['device' => $device->id]) }}" class="px-5 py-2.5 min-h-[44px] inline-flex items-center justify-center rounded-lg bg-[#ffad20] hover:bg-[#f3a112] text-[#142033] font-bold text-sm transition-colors">
                        Tulis panduan pertama
                    </a>
                </div>
            </div>
        @endif
    </section>

    <!-- Rincian Teknis, Gejala Spesifik & Spesifikasi (Ringkas di bawah agar tidak memecah fokus utama) -->
    @if($problems->isNotEmpty() || $device->repairabilityScores->isNotEmpty() || (is_array($device->specifications) && !empty($device->specifications)))
        <section class="pt-10 space-y-4">
            @if($problems->isNotEmpty())
                <details class="border border-[#e4e8ee] rounded-xl bg-white group">
                    <summary class="list-none [&::-webkit-details-marker]:hidden flex items-center justify-between gap-4 px-5 py-4 min-h-[44px] text-sm sm:text-base font-bold text-[#101a2c] hover:bg-[#f5f7fa] rounded-xl transition-colors">
                        <span>Gejala umum pada {{ $device->name }} ({{ $problems->count() }})</span>
                        <svg class="w-5 h-5 text-[#556070] transition-transform group-open:rotate-180 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <div class="px-5 pb-4 border-t border-[#e4e8ee] divide-y divide-[#e4e8ee]">
                        @foreach($problems as $prob)
                            @php
                                $matchingFlow = $flows->get($prob->id);
                                $href = $matchingFlow
                                    ? route('troubleshoot.flow', ['flow_slug' => $matchingFlow->slug, 'device' => $device->id, 'restart' => 1])
                                    : route('troubleshoot.index');
                            @endphp
                            <a href="{{ $href }}" class="py-3.5 min-h-[44px] flex flex-col sm:flex-row sm:items-center justify-between gap-2 group/item">
                                <div>
                                    <h3 class="text-sm font-bold text-[#101a2c] group-hover/item:text-[#245cd7]">{{ $prob->name }}</h3>
                                    @if($prob->short_description)
                                        <p class="text-xs text-[#556070] mt-0.5">{{ $prob->short_description }}</p>
                                    @endif
                                </div>
                                <span class="text-xs font-bold text-[#245cd7] group-hover/item:underline flex-shrink-0">
                                    {{ $matchingFlow ? 'Mulai cek gejala (' . $matchingFlow->questions_count . ' pertanyaan)' : 'Buka cek gejala' }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </details>
            @endif

            @if($device->repairabilityScores->isNotEmpty() || (is_array($device->specifications) && !empty($device->specifications)))
                <details class="border border-[#e4e8ee] rounded-xl bg-white group">
                    <summary class="list-none [&::-webkit-details-marker]:hidden flex items-center justify-between gap-4 px-5 py-4 min-h-[44px] text-sm sm:text-base font-bold text-[#101a2c] hover:bg-[#f5f7fa] rounded-xl transition-colors">
                        <span>Rincian skor perbaikan & spesifikasi teknis</span>
                        <svg class="w-5 h-5 text-[#556070] transition-transform group-open:rotate-180 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <div class="px-5 py-5 border-t border-[#e4e8ee] space-y-6">
                        @if($device->repairabilityScores->isNotEmpty())
                            <div class="space-y-3">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#556070]">Kemudahan Perbaikan per Komponen</h3>
                                <div class="divide-y divide-[#e4e8ee] border-y border-[#e4e8ee]">
                                    @foreach($device->repairabilityScores as $item)
                                        <div class="py-3 flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 text-sm">
                                            <div>
                                                <span class="font-bold text-[#101a2c]">{{ $item->component_name }}</span>
                                                @if($item->reason)
                                                    <p class="text-xs text-[#556070] mt-0.5">{{ $item->reason }}</p>
                                                @endif
                                            </div>
                                            <span class="font-bold text-[#101a2c] flex-shrink-0">{{ number_format((float) $item->score, 1) }} / 10</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if(is_array($device->specifications) && !empty($device->specifications))
                            <div class="space-y-2">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#556070]">Spesifikasi</h3>
                                <dl class="divide-y divide-[#e4e8ee] border-y border-[#e4e8ee] text-sm">
                                    @foreach($device->specifications as $key => $val)
                                        <div class="py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-1 sm:gap-4">
                                            <dt class="text-[#556070] font-medium">{{ $key }}</dt>
                                            <dd class="sm:col-span-2 text-[#101a2c] font-semibold">{{ $val }}</dd>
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
