@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-xl border border-[#A8C3A0]/50 bg-[#A8C3A0]/20 px-4 py-3 text-sm font-medium text-[#2d2d2d]']) }}>
        {{ $status }}
    </div>
@endif
