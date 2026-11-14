<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 bg-brand-green text-white text-sm font-semibold px-7 py-3.5 rounded-full shadow-sm hover:bg-brand-green-dark focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:ring-offset-2 transition-colors duration-200 disabled:opacity-25']) }}>
    {{ $slot }}
</button>