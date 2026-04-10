{{-- 
    Usage: <x-forms.search placeholder="Cari siswa..." wire:model.live.debounce.300ms="search" />
--}}
@props([
    'placeholder' => 'Cari...',
    'name'        => 'search',
    'id'          => null,
    'shortcut'    => null,   // e.g. '⌘K' to show shortcut hint
    'loading'     => false,  // livewire target name e.g. 'searchQuery'
])

@php
    $inputId = $id ?? $name ?? 'search-' . uniqid();
@endphp

<div class="relative w-full" wire:loading.class.remove="opacity-100" wire:loading.class="opacity-75">
    {{-- Search Icon --}}
    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 z-10">
        @if($loading)
            <div wire:loading wire:target="{{ $loading }}">
                <svg class="w-4 h-4 animate-spin text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
            </div>
            <div wire:loading.remove wire:target="{{ $loading }}">
                <x-lucide-search class="w-4 h-4 text-gray-400 dark:text-gray-500" />
            </div>
        @else
            <x-lucide-search class="w-4 h-4 text-gray-400 dark:text-gray-500" />
        @endif
    </div>

    <input
        id="{{ $inputId }}"
        type="search"
        name="{{ $name }}"
        placeholder="{{ $placeholder }}"
        autocomplete="off"
        {{ $attributes->merge([
            'class' => 'block w-full pl-10 pr-10 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800/80 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:focus:border-indigo-400 transition-all duration-150'
        ]) }}
    />

    {{-- Keyboard Shortcut Hint --}}
    @if($shortcut)
        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
            <kbd class="inline-flex items-center gap-0.5 px-1.5 py-0.5 text-[10px] font-medium text-gray-400 bg-gray-100 dark:bg-gray-700 dark:text-gray-500 border border-gray-200 dark:border-gray-600 rounded">
                {{ $shortcut }}
            </kbd>
        </div>
    @endif
</div>
