{{--
    Confirmation / Alert dialog.
    Usage:
    <x-modals.confirm wire:model="confirmDelete" title="Hapus Data?" type="danger"
        message="Apakah Anda yakin? Tindakan ini tidak bisa dibatalkan."
        confirm-label="Ya, Hapus" wire:confirm-action="deleteRecord" />
--}}
@props([
    'title'          => 'Konfirmasi',
    'message'        => 'Apakah Anda yakin ingin melanjutkan?',
    'type'           => 'danger',   // danger, warning, info, success
    'confirmLabel'   => 'Ya, Lanjutkan',
    'cancelLabel'    => 'Batal',
    'confirmAction'  => null,   // livewire method name
])

@php
    $palette = [
        'danger'  => ['icon' => 'triangle-alert', 'iconBg' => 'bg-red-50 dark:bg-red-500/10 ring-red-100 dark:ring-red-500/20', 'iconColor' => 'text-red-600 dark:text-red-400', 'btn' => 'danger'],
        'warning' => ['icon' => 'circle-alert',   'iconBg' => 'bg-yellow-50 dark:bg-yellow-500/10 ring-yellow-100 dark:ring-yellow-500/20', 'iconColor' => 'text-yellow-600 dark:text-yellow-500', 'btn' => 'warning'],
        'info'    => ['icon' => 'info',            'iconBg' => 'bg-blue-50 dark:bg-blue-500/10 ring-blue-100 dark:ring-blue-500/20', 'iconColor' => 'text-blue-600 dark:text-blue-400', 'btn' => 'primary'],
        'success' => ['icon' => 'circle-check',   'iconBg' => 'bg-emerald-50 dark:bg-emerald-500/10 ring-emerald-100 dark:ring-emerald-500/20', 'iconColor' => 'text-emerald-600 dark:text-emerald-400', 'btn' => 'success'],
    ];
    $p = $palette[$type ?? 'danger'] ?? $palette['danger'];
@endphp

<x-modals.modal {{ $attributes }} :title="$title" width="sm">
    <div class="flex flex-col items-center text-center gap-4">
        <div class="p-3 {{ $p['iconBg'] }} rounded-2xl ring-1">
            <x-dynamic-component :component="'lucide-' . $p['icon']" class="w-7 h-7 {{ $p['iconColor'] }}" />
        </div>
        <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">{{ $message }}</p>
    </div>

    <x-slot name="footer">
        <x-buttons.button variant="secondary" @click="show = false">{{ $cancelLabel }}</x-buttons.button>
        @if($confirmAction)
            <x-buttons.button :variant="$p['btn']" wire:click="{{ $confirmAction }}" @click="show = false">
                {{ $confirmLabel }}
            </x-buttons.button>
        @else
            <x-buttons.button :variant="$p['btn']">{{ $confirmLabel }}</x-buttons.button>
        @endif
    </x-slot>
</x-modals.modal>
