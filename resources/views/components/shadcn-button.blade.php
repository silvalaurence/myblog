@props([
    'variant' => 'default',
    'size' => 'default',
])

@php
    $variants = [
        'default' => 'bg-[#007aff] text-white shadow-sm hover:bg-[#0069d9]',
        'secondary' => 'bg-[#e8e8ed] text-[#1d1d1f] hover:bg-[#dcdce1]',
        'outline' => 'bg-white text-[#1d1d1f] ring-1 ring-black/[0.08] hover:bg-[#f5f5f7]',
        'ghost' => 'text-[#6e6e73] hover:bg-black/[0.04] hover:text-[#1d1d1f]',
        'link' => 'text-[#007aff] hover:text-[#0056cc]',
        'glass' => 'bg-white/15 text-white hover:bg-white/25 hover:text-white',
        'hero' => 'bg-gradient-to-r from-[#7c3aed] to-[#a855f7] text-white shadow-[0_12px_28px_-10px_rgba(124,58,237,0.7)] hover:brightness-110',
    ];

    $sizes = [
        'default' => 'h-10 px-4 py-2 text-[14px]',
        'sm' => 'h-9 px-3 text-[13px]',
        'icon' => 'h-9 w-9',
        'lg-icon' => 'h-12 w-12',
        'wide' => 'h-auto w-full rounded-none px-4 py-3',
        'pill' => 'h-12 rounded-full px-5 text-[14px]',
    ];
@endphp

<button {{ $attributes->merge([
    'type' => 'button',
    'class' => 'spring inline-flex shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg font-medium transition duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#007aff]/40 focus-visible:ring-offset-2 active:scale-[0.97] disabled:pointer-events-none disabled:opacity-50 '
        . ($variants[$variant] ?? $variants['default'])
        . ' ' . ($sizes[$size] ?? $sizes['default']),
]) }}>
    {{ $slot }}
</button>
