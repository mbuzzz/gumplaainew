{{--
    A single item inside a dropdown.
    Usage:
    <x-ui.dropdown-item icon="pencil" href="/edit/1">Edit Data</x-ui.dropdown-item>
    <x-ui.dropdown-item icon="trash-2" color="danger" wire:click="delete">Hapus</x-ui.dropdown-item>
--}}
@props([
    'icon'     => null,
    'color'    => 'default',   // default, danger, success, warning
    'href'     => null,
    'disabled' => false,
])

@php
    $colorMap = [
        'default' => 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white',
        'danger'  => 'text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10',
        'success' => 'text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-500/10',
        'warning' => 'text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-500/10',
    ];
    $colorClass = $colorMap[$color ?? 'default'];
    $tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @endif
    @if(!$href) type="button" @endif
    @if($disabled) disabled @endif
    {{ $attributes->merge([
        'class' => "flex w-full items-center gap-2.5 px-4 py-2 text-sm font-medium transition-colors duration-100 {$colorClass}"
            . ($disabled ? ' opacity-50 cursor-not-allowed pointer-events-none' : ' cursor-pointer')
    ]) }}
>
    @if($icon)
        <x-dynamic-component :component="'lucide-' . $icon" class="w-4 h-4 shrink-0" />
    @endif
    {{ $slot }}
</{{ $tag }}>
