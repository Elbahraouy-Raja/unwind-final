@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border-[#E8DCCB] bg-[#FAF7F2] text-[#2d2d2d] shadow-sm placeholder:text-[#9a9187] focus:border-[#A8C3A0] focus:ring-[#A8C3A0]']) }}>
