@props(['orientation' => 'horizontal'])

<div {{ $attributes->merge([
    'role' => 'separator',
    'class' => $orientation === 'vertical' ? 'h-full w-px bg-[#ececf0]' : 'h-px w-full bg-[#ececf0]',
]) }}></div>
