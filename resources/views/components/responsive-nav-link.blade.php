@props(['active'])

@php
$classes = ($active ?? false)
    ? 'block rounded-2xl bg-[#A8C3A0]/30 px-4 py-3 text-base font-semibold text-[#2d2d2d] ring-1 ring-[#A8C3A0]/50 transition'
    : 'block rounded-2xl px-4 py-3 text-base font-medium text-[#6b6b6b] transition hover:bg-[#FAF7F2] hover:text-[#2d2d2d]';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
