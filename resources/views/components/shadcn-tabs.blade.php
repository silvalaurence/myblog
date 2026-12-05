@props([
    'options' => [],
    'model' => 'tab',
])

<div role="tablist" {{ $attributes->merge([
    'class' => 'grid grid-cols-3 gap-0.5 rounded-[0.7rem] bg-[#e8e8ed] p-0.5',
]) }}>
    @foreach ($options as $option)
        <button
            type="button"
            role="tab"
            x-on:click="{{ $model }} = '{{ $option }}'"
            x-bind:aria-selected="{{ $model }} === '{{ $option }}'"
            x-bind:class="{{ $model }} === '{{ $option }}' ? 'bg-white text-[#1d1d1f] shadow-sm' : 'text-[#86868b]'"
            class="spring rounded-[0.55rem] px-4 py-1.5 text-[13px] font-semibold transition-all duration-200 active:scale-95"
        >
            {{ $option }}
        </button>
    @endforeach
</div>
