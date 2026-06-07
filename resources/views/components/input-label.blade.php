@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-[#2d2d2d]']) }}>
    {{ $value ?? $slot }}
</label>
