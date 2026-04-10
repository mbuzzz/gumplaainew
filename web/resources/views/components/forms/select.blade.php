{{-- 
    Usage: <x-forms.select label="Kelas" name="classroom_id" :options="$classrooms" wire:model="classroom_id" />
--}}
@props([
    'label'       => null,
    'name'        => null,
    'options'     => [],        // [value => label] array
    'placeholder' => '-- Pilih --',
    'hint'        => null,
    'error'       => null,
    'required'    => false,
    'disabled'    => false,
    'id'          => null,
])

@php
    $selectId     = $id ?? $name ?? 'select-' . uniqid();
    $hasError     = !empty($error);
    $borderClass  = $hasError
        ? 'border-red-400 focus:border-red-400 focus:ring-2 focus:ring-red-400/30 dark:border-red-500'
        : 'border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 dark:focus:border-indigo-400';
    $disabledClass = $disabled ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer';
@endphp

<div class="w-full">
    @if($label)
        <label for="{{ $selectId }}" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
            {{ $label }}
            @if($required) <span class="text-red-500 ml-0.5">*</span> @endif
        </label>
    @endif

    <div class="relative">
        <select
            id="{{ $selectId }}"
            name="{{ $name }}"
            @if($required) required @endif
            @if($disabled) disabled @endif
            {{ $attributes->merge([
                'class' => "block w-full text-sm rounded-xl border bg-white dark:bg-gray-800/80 text-gray-900 dark:text-gray-100 px-4 py-2.5 pr-10 appearance-none transition-all duration-150 focus:outline-none {$borderClass} {$disabledClass}"
            ]) }}
        >
            @if($placeholder)
                <option value="">{{ $placeholder }}</option>
            @endif

            @foreach($options as $value => $optionLabel)
                <option value="{{ $value }}">{{ $optionLabel }}</option>
            @endforeach

            {{ $slot }}
        </select>
        {{-- Custom chevron icon --}}
        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
            <x-lucide-chevrons-up-down class="w-4 h-4 text-gray-400 dark:text-gray-500" />
        </div>
    </div>

    @if($hasError)
        <p class="mt-1.5 flex items-center gap-1 text-xs text-red-600 dark:text-red-400">
            <x-lucide-circle-alert class="w-3.5 h-3.5 shrink-0" />
            {{ $error }}
        </p>
    @elseif($hint)
        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">{{ $hint }}</p>
    @endif
</div>
