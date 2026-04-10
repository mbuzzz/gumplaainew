{{--
    Standalone empty-state (full-page or section level).
    Usage:
    <x-ui.empty-state icon="inbox" title="Belum ada data" description="Belum ada siswa yang terdaftar.">
        <x-slot name="action">
            <x-buttons.button icon="plus">Tambah Siswa</x-buttons.button>
        </x-slot>
    </x-ui.empty-state>
--}}
@props([
    'icon'        => 'inbox',
    'title'       => 'Tidak ada data',
    'description' => null,
    'size'        => 'md',  // sm, md, lg
])

@php
    $iconSizeMap = ['sm' => 'w-7 h-7', 'md' => 'w-9 h-9', 'lg' => 'w-12 h-12'];
    $wrapSizeMap = ['sm' => 'p-3', 'md' => 'p-4', 'lg' => 'p-5'];
    $iconSize    = $iconSizeMap[$size ?? 'md'];
    $wrapSize    = $wrapSizeMap[$size ?? 'md'];
@endphp

<div {{ $attributes->merge([
    'class' => 'flex flex-col items-center justify-center text-center py-12 px-8 rounded-2xl border-2 border-dashed border-gray-200 dark:border-gray-700 bg-gray-50/60 dark:bg-gray-800/30'
]) }}>
    <div class="{{ $wrapSize }} bg-white dark:bg-gray-800 rounded-2xl shadow-sm ring-1 ring-gray-200 dark:ring-gray-700 mb-4">
        <x-dynamic-component :component="'lucide-' . $icon" class="{{ $iconSize }} text-gray-400 dark:text-gray-500" />
    </div>
    <h3 class="text-sm font-bold text-gray-800 dark:text-gray-200 mb-1">{{ $title }}</h3>
    @if($description)
        <p class="text-xs text-gray-500 dark:text-gray-400 max-w-xs leading-relaxed">{{ $description }}</p>
    @endif
    @if(isset($action))
        <div class="mt-5">{{ $action }}</div>
    @endif
</div>
