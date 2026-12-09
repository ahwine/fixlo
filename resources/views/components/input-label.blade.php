@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-extrabold uppercase tracking-[0.8px] text-[#101a2c]']) }}>
    {{ $value ?? $slot }}
</label>
