@props([
    'name',
    'id' => null,
    'value' => '',
    'placeholder' => null,
    'options' => [],
    'required' => false,
    'label' => null,
    'searchable' => null,
    'size' => 'md',
])

@php
    $resolvedId = $id ?: 'fixlo-select-' . \Illuminate\Support\Str::slug($name . '-' . uniqid());
    $initialValue = $value === null ? '' : (string) $value;
    $hasPlaceholder = $placeholder !== null && $placeholder !== '';

    $resolveCategoryIcon = static function (?string $rawSlug): ?string {
        if (! $rawSlug) {
            return null;
        }
        $slug = strtolower(trim($rawSlug));
        if (str_contains($slug, 'tablet')) {
            return 'tablet';
        }
        if (str_contains($slug, 'laptop')) {
            return 'laptop';
        }
        if ($slug === 'pc' || str_contains($slug, 'desktop')) {
            return 'pc';
        }
        if ($slug === 'mac' || str_contains($slug, 'macbook')) {
            return 'mac';
        }
        if (str_contains($slug, 'console') || str_contains($slug, 'konsol')) {
            return 'console';
        }
        if (str_contains($slug, 'handphone') || str_contains($slug, 'phone') || str_contains($slug, 'hp')) {
            return 'handphone';
        }

        return null;
    };

    $normalizedOptions = [];
    $isAssoc = is_array($options) && array_keys($options) !== range(0, count($options) - 1);

    foreach ($options as $optKey => $optItem) {
        $optIcon = null;
        $optKeywords = '';

        if ($optItem instanceof \Illuminate\Database\Eloquent\Model || (is_object($optItem) && isset($optItem->id))) {
            $optVal = (string) $optItem->id;
            $optLabel = trim((string) ($optItem->label ?? $optItem->name ?? $optItem->title ?? $optVal));

            if ($optItem instanceof \App\Models\DeviceCategory) {
                $optIcon = $resolveCategoryIcon($optItem->slug ?? $optItem->name);
                $optKeywords = (string) ($optItem->name ?? '');
            } elseif ($optItem instanceof \App\Models\Device && $optItem->relationLoaded('category') && $optItem->category) {
                $optIcon = $resolveCategoryIcon($optItem->category->slug ?? $optItem->category->name);
                $optKeywords = (string) $optItem->category->name;
            }
        } elseif (is_array($optItem)) {
            $optVal = isset($optItem['value']) ? (string) $optItem['value'] : '';
            $optLabel = isset($optItem['label']) ? trim((string) $optItem['label']) : $optVal;
            $optIcon = isset($optItem['icon']) ? $resolveCategoryIcon((string) $optItem['icon']) : null;
            $optKeywords = isset($optItem['keywords']) ? trim((string) $optItem['keywords']) : '';
        } elseif ($isAssoc) {
            $optVal = (string) $optKey;
            $optLabel = trim((string) $optItem);
        } else {
            $optVal = (string) $optItem;
            $optLabel = trim((string) $optItem);
        }

        // Jangan pernah masukkan opsi kosong atau teks placeholder ke dalam isi dropdown
        if ($optVal === '') {
            continue;
        }
        if ($hasPlaceholder && strcasecmp($optLabel, trim((string) $placeholder)) === 0) {
            continue;
        }

        $normalizedOptions[] = [
            'value' => $optVal,
            'label' => $optLabel,
            'icon' => $optIcon,
            'keywords' => $optKeywords,
        ];
    }

    // Jika tidak ada placeholder namun field wajib dan belum punya nilai awal, pakai opsi pertama jika memang standar enum
    if (! $hasPlaceholder && $initialValue === '' && count($normalizedOptions) > 0 && $required) {
        $initialValue = $normalizedOptions[0]['value'];
    }

    $hasAnyIcon = collect($normalizedOptions)->contains(fn ($o) => ! empty($o['icon']));
    $isSearchable = $searchable !== null ? (bool) $searchable : count($normalizedOptions) >= 8;
    $resolvedLabel = $label ?: ($hasPlaceholder ? $placeholder : ucfirst(str_replace(['_id', '_'], ['', ' '], $name)));

    $sizeClasses = match ($size) {
        'sm' => 'min-h-[38px] text-xs px-3 py-1.5',
        'lg' => 'min-h-[44px] text-sm px-3.5 py-2.5',
        default => 'min-h-[42px] text-sm px-3.5 py-2',
    };
@endphp

<div
    x-data="fixloSelect({
        initialValue: @js($initialValue),
        placeholder: @js($placeholder ?? ''),
        hasPlaceholder: @js($hasPlaceholder),
        required: @js((bool) $required),
        searchable: @js($isSearchable),
        options: @js($normalizedOptions),
    })"
    @click.outside="closeDropdown()"
    @keydown.escape.stop="if (open) { closeDropdown(true); }"
    {{ $attributes->merge(['class' => 'relative w-full']) }}
>
    <input
        type="hidden"
        name="{{ $name }}"
        :value="selected"
        data-fixlo-select-input="1"
        data-fixlo-required="{{ $required ? '1' : '0' }}"
        data-fixlo-label="{{ $resolvedLabel }}"
        data-fixlo-trigger="{{ $resolvedId }}"
        @fixlo-invalid.window="if ($event.detail?.triggerId === '{{ $resolvedId }}') { invalid = true; }"
    >

    <div
        class="flex items-stretch w-full bg-white border rounded-none transition-colors"
        :class="invalid
            ? 'border-rose-600 ring-1 ring-rose-600'
            : (open ? 'border-[#11161d] ring-1 ring-[#11161d]' : 'border-[#cfd6e0] hover:border-[#11161d]')"
    >
        <button
            type="button"
            id="{{ $resolvedId }}"
            x-ref="triggerBtn"
            @click="toggleDropdown()"
            @keydown.arrow-down.prevent="openAndMove(1)"
            @keydown.arrow-up.prevent="openAndMove(-1)"
            aria-haspopup="listbox"
            :aria-expanded="open.toString()"
            class="flex-1 min-w-0 flex items-center justify-between gap-2.5 text-left rounded-none {{ $sizeClasses }}"
        >
            <span class="flex items-center gap-2 min-w-0">
                @if($hasAnyIcon)
                    <span
                        x-show="selectedIcon() !== ''"
                        style="display: none;"
                        class="w-4 h-4 flex-shrink-0 text-[#11161d] inline-flex items-center justify-center"
                        aria-hidden="true"
                    >
                        <svg x-show="selectedIcon() === 'handphone'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="7" y="2.5" width="10" height="19" stroke-width="1.8" /><path stroke-linecap="square" stroke-width="2" d="M11 18h2" /></svg>
                        <svg x-show="selectedIcon() === 'tablet'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="4" y="3" width="16" height="18" stroke-width="1.8" /><path stroke-linecap="square" stroke-width="2" d="M11 18h2" /></svg>
                        <svg x-show="selectedIcon() === 'laptop'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="4" y="5" width="16" height="11" stroke-width="1.8" /><path stroke-linecap="square" stroke-width="1.8" d="M2 18h20" /></svg>
                        <svg x-show="selectedIcon() === 'pc'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="3" y="4" width="11" height="10" stroke-width="1.8" /><path stroke-linecap="square" stroke-width="1.8" d="M6 18h5M8.5 14v4" /><rect x="16" y="4" width="5" height="15" stroke-width="1.8" /><path stroke-linecap="square" stroke-width="2" d="M18.5 8h.01M18.5 15h.01" /></svg>
                        <svg x-show="selectedIcon() === 'mac'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="3" y="4" width="18" height="12" stroke-width="1.8" /><path stroke-linecap="square" stroke-width="1.8" d="M9 20h6M12 16v4M3 13.5h18" /></svg>
                        <svg x-show="selectedIcon() === 'console'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.8" d="M5 9h14l1.5 6.5-2.5 2-3.5-2.5h-5L6 17.5l-2.5-2L5 9z" /><path stroke-linecap="square" stroke-width="1.8" d="M8 12.5h2M9 11.5v2M15.5 12h.01M17 13.5h.01" /></svg>
                    </span>
                @endif
                <span
                    class="truncate"
                    :class="hasSelection()
                        ? 'text-[#101a2c] font-semibold'
                        : (required ? 'text-[#526075] font-medium' : 'text-[#101a2c] font-medium')"
                    x-text="displayLabel()"
                ></span>
            </span>

            <svg
                class="w-4 h-4 text-[#3e4a5c] flex-shrink-0 transition-transform duration-150"
                :class="open ? 'rotate-180 text-[#11161d]' : ''"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                aria-hidden="true"
            >
                <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M6 9l6 6 6-6" />
            </svg>
        </button>

        <button
            type="button"
            x-show="canClear()"
            style="display: none;"
            @click="clearSelection()"
            aria-label="Reset {{ $resolvedLabel }}"
            title="Reset ke {{ $placeholder }}"
            class="w-9 flex-shrink-0 inline-flex items-center justify-center border-l border-[#e5e9f0] text-[#526075] hover:text-[#11161d] hover:bg-[#f2f4f8] rounded-none transition-colors"
        >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2.2" d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
    </div>

    <!-- Panel Opsi Dropdown Siku 0px Fixlo (Tanpa Teks Placeholder di Dalam List) -->
    <div
        x-ref="panel"
        x-show="open"
        x-transition:enter="transition ease-out duration-120"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-90"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        style="display: none;"
        :class="dropUp ? 'bottom-full mb-1' : 'top-full mt-1'"
        class="absolute left-0 right-0 min-w-[200px] z-[65] bg-white border border-[#11161d] shadow-xl rounded-none overflow-hidden"
    >
        @if($isSearchable)
            <div class="p-2 bg-[#f8fafc] border-b border-[#e5e9f0]">
                <input
                    x-ref="searchInput"
                    type="text"
                    x-model="query"
                    @keydown.arrow-down.prevent="moveHighlight(1)"
                    @keydown.arrow-up.prevent="moveHighlight(-1)"
                    @keydown.enter.prevent="selectHighlighted()"
                    placeholder="Ketik untuk menyaring..."
                    aria-label="Saring pilihan {{ $resolvedLabel }}"
                    class="w-full px-2.5 py-1.5 min-h-[34px] text-xs bg-white text-[#101a2c] placeholder-[#526075] border border-[#cfd6e0] focus:border-[#11161d] focus:ring-0 rounded-none"
                >
            </div>
        @endif

        <ul
            x-ref="listbox"
            role="listbox"
            tabindex="-1"
            @keydown.arrow-down.prevent="moveHighlight(1)"
            @keydown.arrow-up.prevent="moveHighlight(-1)"
            @keydown.home.prevent="highlightedIndex = 0; scrollHighlightedIntoView()"
            @keydown.end.prevent="highlightedIndex = Math.max(0, filteredOptions().length - 1); scrollHighlightedIntoView()"
            @keydown.enter.prevent="selectHighlighted()"
            @keydown.space.prevent="selectHighlighted()"
            aria-label="{{ $resolvedLabel }}"
            class="max-h-60 overflow-y-auto divide-y divide-[#f1f4f9] py-0.5 focus:outline-none"
        >
            <template x-for="(opt, idx) in filteredOptions()" :key="opt.value">
                <li
                    role="option"
                    :aria-selected="(selected === opt.value).toString()"
                    @mouseenter="highlightedIndex = idx"
                    @click="choose(opt)"
                    class="px-3.5 py-2.5 text-xs sm:text-[13.5px] flex items-center justify-between gap-2.5 cursor-pointer select-none rounded-none border-l-[3px] transition-colors"
                    :class="selected === opt.value
                        ? 'bg-[#11161d] text-white font-bold border-l-[#ffad20]'
                        : (highlightedIndex === idx
                            ? 'bg-[#f2f4f8] text-[#101a2c] font-semibold border-l-[#11161d]'
                            : 'bg-white text-[#101a2c] font-medium border-l-transparent hover:bg-[#f2f4f8]')"
                >
                    <span class="flex items-center gap-2.5 min-w-0">
                        @if($hasAnyIcon)
                            <span
                                x-show="opt.icon"
                                class="w-4 h-4 flex-shrink-0 inline-flex items-center justify-center"
                                :class="selected === opt.value ? 'text-[#ffad20]' : 'text-[#526075]'"
                                aria-hidden="true"
                            >
                                <svg x-show="opt.icon === 'handphone'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="7" y="2.5" width="10" height="19" stroke-width="1.8" /><path stroke-linecap="square" stroke-width="2" d="M11 18h2" /></svg>
                                <svg x-show="opt.icon === 'tablet'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="4" y="3" width="16" height="18" stroke-width="1.8" /><path stroke-linecap="square" stroke-width="2" d="M11 18h2" /></svg>
                                <svg x-show="opt.icon === 'laptop'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="4" y="5" width="16" height="11" stroke-width="1.8" /><path stroke-linecap="square" stroke-width="1.8" d="M2 18h20" /></svg>
                                <svg x-show="opt.icon === 'pc'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="3" y="4" width="11" height="10" stroke-width="1.8" /><path stroke-linecap="square" stroke-width="1.8" d="M6 18h5M8.5 14v4" /><rect x="16" y="4" width="5" height="15" stroke-width="1.8" /><path stroke-linecap="square" stroke-width="2" d="M18.5 8h.01M18.5 15h.01" /></svg>
                                <svg x-show="opt.icon === 'mac'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="3" y="4" width="18" height="12" stroke-width="1.8" /><path stroke-linecap="square" stroke-width="1.8" d="M9 20h6M12 16v4M3 13.5h18" /></svg>
                                <svg x-show="opt.icon === 'console'" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.8" d="M5 9h14l1.5 6.5-2.5 2-3.5-2.5h-5L6 17.5l-2.5-2L5 9z" /><path stroke-linecap="square" stroke-width="1.8" d="M8 12.5h2M9 11.5v2M15.5 12h.01M17 13.5h.01" /></svg>
                            </span>
                        @endif
                        <span class="truncate" x-text="opt.label"></span>
                    </span>
                    <svg
                        x-show="selected === opt.value"
                        class="w-4 h-4 text-[#ffad20] flex-shrink-0"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        aria-hidden="true"
                    >
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2.4" d="M5 13l4 4L19 7" />
                    </svg>
                </li>
            </template>

            <li
                x-show="filteredOptions().length === 0"
                class="px-3.5 py-4 text-center text-xs text-[#526075]"
            >
                Tidak ada pilihan yang cocok.
            </li>
        </ul>
    </div>
</div>
