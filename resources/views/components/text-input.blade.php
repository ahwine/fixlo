@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'min-h-[42px] px-3.5 py-2.5 border border-[#cfd6e0] bg-white text-sm text-[#101a2c] focus:border-[#11161d] focus:ring-0 rounded-none']) }}>
