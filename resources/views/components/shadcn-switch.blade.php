@props([
    'state' => 'switchState',
    'disabled' => false,
])

<button
    type="button"
    role="switch"
    {{ $attributes->merge([
        'aria-label' => 'Toggle',
        'class' => 'spring relative h-[31px] w-[51px] shrink-0 rounded-full transition-colors duration-300 active:scale-95 disabled:pointer-events-none disabled:opacity-50',
    ]) }}
    @if ($disabled) disabled @endif
    x-on:click="{{ $state }} = !{{ $state }}"
    x-bind:aria-checked="{{ $state }}"
    x-bind:class="{{ $state }} ? 'bg-[#34c759]' : 'bg-[#d1d1d6]'"
>
    <span
        class="spring absolute left-[2px] top-[2px] h-[27px] w-[27px] rounded-full bg-white shadow-[0_2px_4px_rgba(0,0,0,0.18)] transition-transform duration-300"
        x-bind:class="{{ $state }} ? 'translate-x-[20px]' : 'translate-x-0'"
    ></span>
</button>
