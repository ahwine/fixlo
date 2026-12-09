<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center min-h-[42px] px-5 py-2.5 bg-rose-700 border border-transparent rounded-none font-extrabold text-xs text-white uppercase tracking-[0.8px] hover:bg-rose-800 active:bg-rose-900 transition-colors']) }}>
    {{ $slot }}
</button>
