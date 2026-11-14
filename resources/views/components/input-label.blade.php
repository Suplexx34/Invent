@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-semibold tracking-tight text-brand-dark']) }}>
    {{ $value ?? $slot }}
</label>