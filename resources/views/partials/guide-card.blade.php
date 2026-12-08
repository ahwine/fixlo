@php
    $device = $guide->device;
    $catSlug = $device?->category?->slug ?? 'handphone';
    $guideImg = \App\Support\MediaStorage::url($device?->image);
    $diffLabel = match ($guide->difficulty) {
        'easy' => 'Mudah',
        'moderate' => 'Sedang',
        default => 'Sulit',
    };
@endphp

<a
    href="{{ route('repair-guides.show', $guide->slug) }}"
    class="group flex flex-col justify-between border border-[#e4e8ee] hover:border-[#cdd5df] rounded-xl overflow-hidden bg-white transition-transform hover:-translate-y-0.5"
>
    <div>
        <div class="h-[135px] sm:h-[175px] bg-[#f5f7fa] flex items-center justify-center overflow-hidden">
            @if($guideImg)
                <img src="{{ $guideImg }}" alt="{{ $guide->title }}" width="360" height="180" loading="lazy" class="w-full h-full object-cover">
            @else
                <x-device-art :slug="$catSlug" :variant="($variant ?? 0)" />
            @endif
        </div>

        <div class="p-4 sm:p-[18px]">
            <div class="flex flex-wrap items-center gap-1.5">
                @if($device)
                    <span class="inline-block bg-[#f1f3f6] text-[#465366] text-[11px] font-bold px-2 py-1 rounded-[5px]">
                        {{ $device->name }}
                    </span>
                @endif
                @if($guide->is_community)
                    <span class="inline-block bg-[#fff0d4] text-[#885300] text-[11px] font-bold px-2 py-1 rounded-[5px]">
                        Kontribusi Komunitas
                    </span>
                @endif
            </div>

            <h3 class="mt-2.5 text-base sm:text-[17px] font-bold text-[#101a2c] group-hover:text-[#245cd7] tracking-tight leading-snug">
                {{ $guide->title }}
            </h3>

            @if(!empty($showSummary) && $guide->summary)
                <p class="mt-1.5 text-xs sm:text-[13px] text-[#556070] line-clamp-2 leading-relaxed">
                    {{ $guide->summary }}
                </p>
            @endif
        </div>
    </div>

    <div class="px-4 sm:px-[18px] pb-4">
        <div class="pt-3 border-t border-[#e4e8ee] flex flex-wrap items-center justify-between gap-2 text-xs text-[#556070] font-medium">
            <span>{{ $diffLabel }}{{ isset($guide->steps_count) ? ' · ' . $guide->steps_count . ' langkah' : '' }}</span>
            <span>{{ $guide->estimated_minutes ?? 30 }} menit</span>
        </div>
    </div>
</a>
