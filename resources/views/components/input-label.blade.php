@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-[13px] font-semibold text-[#1d1d1f]']) }}>
    {{ $value ?? $slot }}
</label>
