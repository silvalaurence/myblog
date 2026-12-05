@props(['variant' => 'default'])

@php
    $variants = [
        'default' => 'bg-[#007aff] text-white',
        'secondary' => 'bg-[#e8e8ed] text-[#1d1d1f]',
        'outline' => 'bg-transparent text-[#6e6e73] ring-1 ring-black/[0.08]',
        'glass' => 'bg-white/15 text-white/90',
    ];
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.12em] '
        . ($variants[$variant] ?? $variants['default']),
]) }}>
    {{ $slot }}
</span>
