{{--
    Tooltip wrapper using Alpine.js.
    Usage:
    <x-ui.tooltip text="Hapus data ini permanen">
        <x-buttons.button variant="danger" icon="trash-2">Hapus</x-buttons.button>
    </x-ui.tooltip>
--}}
@props([
    'text'     => '',
    'position' => 'top',    // top, bottom, left, right
])

@php
    $posMap = [
        'top'    => 'bottom-full left-1/2 -translate-x-1/2 mb-2',
        'bottom' => 'top-full  left-1/2 -translate-x-1/2 mt-2',
        'left'   => 'right-full top-1/2 -translate-y-1/2 mr-2',
        'right'  => 'left-full  top-1/2 -translate-y-1/2 ml-2',
    ];
    $posClass = $posMap[$position ?? 'top'];
@endphp

<div class="relative inline-flex" x-data="{ show: false }" @mouseenter="show=true" @mouseleave="show=false">
    {{ $slot }}
    <div
        x-show="show"
        x-cloak
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute z-50 {{ $posClass }} px-2.5 py-1.5 text-xs font-medium text-white bg-gray-900/95 dark:bg-gray-700 rounded-lg shadow-lg whitespace-nowrap pointer-events-none"
    >
        {{ $text }}
    </div>
</div>
