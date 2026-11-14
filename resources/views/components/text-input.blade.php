@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-white border-gray-200 rounded-2xl px-5 py-3.5 text-sm text-brand-dark placeholder:text-gray-400 focus:border-gray-200 focus:ring-2 focus:ring-brand-green/30']) }}>