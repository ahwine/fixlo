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

    $normalizedOptions = [];
    $isAssoc = is_array($options) && array_keys($options) !== range(0, count($options) - 1);

    foreach ($options as $optKey => $optItem) {
        if (is_array($optItem) || $optItem instanceof \ArrayAccess) {
            $optVal = isset($optItem['value']) ? (string) $optItem['value'] : '';
            $optLabel = isset($optItem['label']) ? trim((string) $optItem['label']) : $optVal;
        } elseif (is_object($optItem) && isset($optItem->id)) {
            $optVal = (string) $optItem->id;
            $optLabel = trim((string) ($optItem->label ?? $optItem->name ?? $optItem->title ?? $optVal));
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
        ];
    }

    // Jika tidak ada placeholder namun field wajib dan belum punya nilai awal, pakai opsi pertama jika memang standar enum
    if (! $hasPlaceholder && $initialValue === '' && count($normalizedOptions) > 0 && $required) {
        $initialValue = $normalizedOptions[0]['value'];
    }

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
            <span
                class="truncate"
                :class="hasSelection()
                    ? 'text-[#101a2c] font-semibold'
                    : (required ? 'text-[#526075] font-medium' : 'text-[#101a2c] font-medium')"
                x-text="displayLabel()"
            ></span>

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
                    <span class="truncate" x-text="opt.label"></span>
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
