{{--
    Toggle / Switch component.
    Usage:
    <x-forms.toggle label="Aktif" name="is_active" wire:model.live="is_active" />
--}}
@props([
    'label'    => null,
    'name'     => null,
    'hint'     => null,
    'error'    => null,
    'disabled' => false,
    'id'       => null,
    'color'    => 'primary',  // primary, success, danger
])

@php
    $toggleId = $id ?? $name ?? 'toggle-' . uniqid();
    $hasError = !empty($error);
    $colorMap = [
        'primary' => 'peer-checked:bg-indigo-600',
        'success' => 'peer-checked:bg-emerald-500',
        'danger'  => 'peer-checked:bg-red-500',
    ];
    $trackColor = $colorMap[$color ?? 'primary'];
@endphp

<div class="flex items-start gap-3">
    <label for="{{ $toggleId }}" class="relative inline-flex items-center {{ $disabled ? 'cursor-not-allowed opacity-60' : 'cursor-pointer' }} shrink-0 mt-0.5">
        <input
            id="{{ $toggleId }}"
            type="checkbox"
            name="{{ $name }}"
            class="sr-only peer"
            @if($disabled) disabled @endif
            {{ $attributes }}
        />
        <div class="w-9 h-5 rounded-full bg-gray-200 dark:bg-gray-700 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-indigo-400/30 {{ $trackColor }} transition-colors duration-200 after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-4"></div>
    </label>
    @if($label || $hint || $hasError)
        <div class="flex-1">
            @if($label)
                <label for="{{ $toggleId }}" class="text-sm font-semibold text-gray-800 dark:text-gray-200 {{ $disabled ? 'opacity-60' : 'cursor-pointer' }}">
                    {{ $label }}
                </label>
            @endif
            @if($hasError)
                <p class="mt-0.5 flex items-center gap-1 text-xs text-red-600 dark:text-red-400">
                    <x-lucide-circle-alert class="w-3 h-3 shrink-0" />{{ $error }}
                </p>
            @elseif($hint)
                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ $hint }}</p>
            @endif
        </div>
    @endif
</div>
