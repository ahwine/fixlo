<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center min-h-[42px] px-5 py-2.5 bg-[#11161d] border border-transparent rounded-none font-extrabold text-xs text-white uppercase tracking-[0.8px] hover:bg-[#1f2937] active:bg-[#0b111e] transition-colors']) }}>
    {{ $slot }}
</button>
