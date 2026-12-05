@props([
    'fallback' => 'G',
    'src' => null,
    'alt' => '',
    'size' => 'default',
])

@php
    $sizes = [
        'default' => 'h-9 w-9 text-[13px]',
        'sm' => 'h-8 w-8 text-[12px]',
        'lg' => 'h-11 w-11 text-[15px]',
    ];
@endphp

<span {{ $attributes->merge([
    'class' => 'relative inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-[#e8e8ed] font-semibold text-[#6e6e73] '
        . ($sizes[$size] ?? $sizes['default']),
]) }}>
    @if ($src)
        <img src="{{ $src }}" alt="{{ $alt }}" class="h-full w-full object-cover">
    @else
        <span aria-hidden="true">{{ $fallback }}</span>
    @endif
</span>
