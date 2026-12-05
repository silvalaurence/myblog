<div {{ $attributes->merge([
    'class' => 'rounded-[1.25rem] bg-white shadow-[0_1px_2px_rgba(0,0,0,0.03)] ring-1 ring-black/[0.06]',
]) }}>
    {{ $slot }}
</div>
