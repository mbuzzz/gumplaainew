{{--
    Dropdown menu using Alpine.js.
    Usage:
    <x-ui.dropdown>
        <x-slot name="trigger">
            <x-buttons.button variant="secondary" icon-trailing="chevron-down">Opsi</x-buttons.button>
        </x-slot>
        <x-ui.dropdown-item icon="pencil" href="/edit">Edit</x-ui.dropdown-item>
        <x-ui.dropdown-item icon="trash-2" color="danger" wire:click="delete">Hapus</x-ui.dropdown-item>
    </x-ui.dropdown>
--}}
@props([
    'align'  => 'right',   // left, right
    'width'  => '48',      // tailwind w-* value
])

@php
    $alignMap = [
        'left'  => 'left-0 origin-top-left',
        'right' => 'right-0 origin-top-right',
    ];
    $alignClass = $alignMap[$align ?? 'right'];
@endphp

<div class="relative inline-block text-left" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
    {{-- Trigger --}}
    <div @click="open = !open">
        {{ $trigger }}
    </div>

    {{-- Panel --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95 translate-y-1"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95 translate-y-1"
        class="absolute z-50 mt-2 w-{{ $width }} {{ $alignClass }} rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-lg shadow-gray-200/50 dark:shadow-black/30 overflow-hidden"
        @click="open = false"
    >
        <div class="py-1">{{ $slot }}</div>
    </div>
</div>
