<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center min-h-[42px] px-5 py-2.5 bg-white border border-[#cfd6e0] hover:border-[#11161d] rounded-none font-extrabold text-xs text-[#101a2c] uppercase tracking-[0.8px] hover:bg-[#f2f4f8] disabled:opacity-25 transition-colors']) }}>
    {{ $slot }}
</button>
