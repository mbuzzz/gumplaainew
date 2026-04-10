{{-- 
    Usage: <x-forms.checkbox label="Saya setuju dengan ketentuan" name="agree" wire:model="agree" />
--}}
@props([
    'label'    => null,
    'name'     => null,
    'hint'     => null,
    'error'    => null,
    'disabled' => false,
    'id'       => null,
])

@php
    $checkId  = $id ?? $name ?? 'check-' . uniqid();
    $hasError = !empty($error);
@endphp

<div class="flex items-start gap-3">
    <div class="flex h-5 items-center mt-0.5">
        <input
            id="{{ $checkId }}"
            type="checkbox"
            name="{{ $name }}"
            @if($disabled) disabled @endif
            {{ $attributes->merge([
                'class' => "h-4 w-4 rounded border-gray-300 dark:border-gray-600 text-indigo-600 dark:text-indigo-400 bg-white dark:bg-gray-800 focus:ring-2 focus:ring-indigo-500/30 focus:ring-offset-0 transition-colors cursor-pointer"
                    . ($disabled ? ' opacity-60 cursor-not-allowed' : '')
                    . ($hasError ? ' border-red-400' : '')
            ]) }}
        />
    </div>
    @if($label || $hint || $hasError)
        <div class="flex-1">
            @if($label)
                <label for="{{ $checkId }}" class="text-sm font-semibold text-gray-800 dark:text-gray-200 cursor-pointer {{ $disabled ? 'opacity-60' : '' }}">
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
