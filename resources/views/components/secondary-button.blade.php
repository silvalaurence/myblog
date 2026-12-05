<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex h-10 items-center justify-center rounded-[14px] border border-gray-200 bg-white px-5 text-[14px] font-semibold text-[#1d1d1f] transition hover:bg-[#f2f2f7] active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-violet-500/30 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
