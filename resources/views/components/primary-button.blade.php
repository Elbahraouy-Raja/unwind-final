<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-2xl border border-[#95B38D] bg-[#A8C3A0] px-5 py-3 text-sm font-semibold text-[#2d2d2d] shadow-sm transition hover:bg-[#95B38D] focus:outline-none focus:ring-2 focus:ring-[#A8C3A0] focus:ring-offset-2 focus:ring-offset-[#FAF7F2] disabled:opacity-50']) }}>
    {{ $slot }}
</button>
