@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'flex h-10 w-full rounded-xl border border-gray-200 bg-white px-3.5 py-2 text-[15px] text-[#1d1d1f] shadow-none outline-none transition placeholder:text-[#8e8e93] focus:border-violet-400 focus:ring-2 focus:ring-violet-500/20 disabled:opacity-50']) }}>
