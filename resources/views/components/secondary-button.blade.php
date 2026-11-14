<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center gap-2 bg-white text-brand-dark text-sm font-semibold px-7 py-3.5 rounded-full border border-gray-100 hover:border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:ring-offset-2 transition-colors duration-200 disabled:opacity-25']) }}>
    {{ $slot }}
</button>