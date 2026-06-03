@props(['label' => ''])

<div class="mb-2">
    @if($label)
        <p class="px-3 mb-1 text-[10px] font-semibold uppercase tracking-widest text-indigo-400">
            {{ $label }}
        </p>
    @endif
    {{ $slot }}
</div>
