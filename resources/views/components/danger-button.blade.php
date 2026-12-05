<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex h-10 items-center justify-center rounded-[14px] bg-red-50 px-5 text-[14px] font-semibold text-red-600 transition hover:bg-red-100 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-red-500/40 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
