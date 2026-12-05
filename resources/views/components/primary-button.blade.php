<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex h-10 items-center justify-center rounded-[14px] bg-[#7c3aed] px-5 text-[14px] font-semibold text-white transition hover:bg-[#6d28d9] active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-violet-500/40 focus:ring-offset-2 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
