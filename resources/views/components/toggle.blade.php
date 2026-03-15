@props([
    'label' => ''
])

<button wire:ignore class="flex items-center space-x-2"
    x-data="{
        active: @entangle($attributes->wire('model')).live,
    }"
    x-on:click="active = !active"
>
    <i class="fas text-2xl" :class="{
        'fa-toggle-on text-blue-600': active,
        'fa-toggle-off text-grey-600': !active
    }">
    </i>
    <span class="text-small">{{ $label }}</span>
</button>
