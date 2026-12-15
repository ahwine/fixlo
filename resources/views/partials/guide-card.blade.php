@php
    $device = $guide->device;
    $catSlug = $device?->category?->slug ?? 'handphone';
    $stepPhotoPath = null;
    if ($guide->relationLoaded('steps') && $guide->steps->isNotEmpty()) {
        $stepIdx = isset($variant) ? (((int) $variant) % $guide->steps->count()) : 0;
        $stepPhotoPath = $guide->steps->values()->get($stepIdx)?->image ?? $guide->steps->first()?->image;
    } elseif ($guide->relationLoaded('firstStep')) {
        $stepPhotoPath = $guide->firstStep?->image;
    } else {
        $stepPhotoPath = $guide->firstStep()->value('image');
    }
    $stepPhotoUrl = \App\Support\MediaStorage::url($stepPhotoPath);
    $devicePhotoUrl = \App\Support\MediaStorage::url($device?->image);
    $guideImg = $stepPhotoUrl ?? $devicePhotoUrl;
    $isProductCutout = ! $stepPhotoUrl && (bool) $devicePhotoUrl;
    $diffLabel = match ($guide->difficulty) {
        'easy' => 'Mudah',
        'moderate' => 'Sedang',
        default => 'Sulit',
    };
@endphp

<a
    href="{{ route('repair-guides.show', $guide->slug) }}"
    class="group fixlo-card-interactive flex flex-col justify-between overflow-hidden"
>
    <div>
        <div class="p-2.5 pb-0">
            <div class="fixlo-card-media h-[150px] sm:h-[175px] {{ $isProductCutout ? 'bg-white' : '' }} border border-[#e8ecf2] flex items-center justify-center">
                @if($guideImg)
                    <img src="{{ $guideImg }}" alt="{{ $guide->title }}" width="360" height="175" loading="lazy" class="w-full h-full {{ $isProductCutout ? 'object-contain p-2.5 bg-white' : 'object-cover' }}">
                @else
                    <x-device-svg-illustration :category="$catSlug" :brand="$device?->brand?->slug" />
                @endif
            </div>
        </div>

        <div class="p-4 sm:p-5">
            <div class="flex flex-wrap items-center gap-1.5">
                @if($device)
                    <span class="inline-block bg-white/90 border border-[#dfe4ec] text-[#3e4a5c] text-[11px] font-extrabold px-2 py-0.5 rounded-none">
                        {{ $device->name }}
                    </span>
                @endif
                @if($guide->is_community)
                    <span class="inline-block bg-[#fff3db] border border-[#f2d291] text-[#7c4a00] text-[11px] font-extrabold px-2 py-0.5 rounded-none">
                        Kontribusi Komunitas
                    </span>
                @endif
            </div>

            <h3 class="mt-2.5 text-base sm:text-[17px] font-extrabold text-[#101a2c] group-hover:text-[#245cd7] tracking-tight leading-snug">
                {{ $guide->title }}
            </h3>

            @if(!empty($showSummary) && $guide->summary)
                <p class="mt-1.5 text-xs sm:text-[13px] text-[#4b5668] line-clamp-2 leading-relaxed">
                    {{ $guide->summary }}
                </p>
            @endif
        </div>
    </div>

    <div class="px-4 sm:px-5 pb-4">
        <div class="pt-3 border-t border-[#e8ecf2] flex flex-wrap items-center justify-between gap-2 text-xs text-[#4b5668] font-semibold">
            <span>{{ $diffLabel }}{{ isset($guide->steps_count) ? ' · ' . $guide->steps_count . ' langkah' : '' }}</span>
            <span>{{ $guide->estimated_minutes ?? 30 }} menit</span>
        </div>
    </div>
</a>
