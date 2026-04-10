{{--
    Custom modal wrapper using Alpine.js.
    Usage:
    <x-modals.modal wire:model="showModal" title="Edit Guru" icon="user-pen">
        <p>Content here</p>
        <x-slot name="footer">
            <x-buttons.button variant="ghost" @click="show = false">Batal</x-buttons.button>
            <x-buttons.button type="submit">Simpan</x-buttons.button>
        </x-slot>
    </x-modals.modal>
--}}
@props([
    'title'  => 'Detail',
    'desc'   => null,
    'icon'   => null,       // lucide icon name
    'width'  => 'md',       // sm, md, lg, xl, 2xl, full
    'id'     => null,
])

@php
    $widthMap = [
        'sm'   => 'max-w-sm',
        'md'   => 'max-w-md',
        'lg'   => 'max-w-lg',
        'xl'   => 'max-w-xl',
        '2xl'  => 'max-w-2xl',
        'full' => 'max-w-full',
    ];
    $widthClass = $widthMap[$width ?? 'md'];
    $modalId = $id ?? 'modal-' . uniqid();
@endphp

<div
    x-data="{ show: @entangle($attributes->wire('model')) }"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-50 overflow-y-auto"
    aria-labelledby="{{ $modalId }}-title"
    role="dialog"
    aria-modal="true"
>
    {{-- Backdrop --}}
    <div
        class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"
        x-show="show"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="show = false"
    ></div>

    {{-- Panel --}}
    <div class="flex min-h-full items-center justify-center p-4">
        <div
            class="relative w-full {{ $widthClass }} bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700/80 overflow-hidden"
            x-show="show"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
            @click.stop
        >
            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 p-5 border-b border-gray-100 dark:border-gray-700/80">
                <div class="flex items-center gap-3">
                    @if($icon)
                        <div class="p-2 bg-indigo-50 dark:bg-indigo-500/10 rounded-xl ring-1 ring-indigo-100 dark:ring-indigo-500/20 shrink-0">
                            <x-dynamic-component :component="'lucide-' . $icon" class="w-5 h-5 text-indigo-600 dark:text-indigo-400" />
                        </div>
                    @endif
                    <div>
                        <h3 id="{{ $modalId }}-title" class="text-base font-bold text-gray-900 dark:text-white">{{ $title }}</h3>
                        @if($desc)
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ $desc }}</p>
                        @endif
                    </div>
                </div>
                <button @click="show = false" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors shrink-0">
                    <x-lucide-x class="w-4 h-4" />
                </button>
            </div>

            {{-- Body --}}
            <div class="p-5">
                {{ $slot }}
            </div>

            {{-- Footer --}}
            @if(isset($footer))
                <div class="flex items-center justify-end gap-3 px-5 py-4 border-t border-gray-100 dark:border-gray-700/80 bg-gray-50/50 dark:bg-gray-900/30">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>
