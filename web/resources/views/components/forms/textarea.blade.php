{{-- 
    Usage: <x-forms.textarea label="Keterangan" name="notes" rows="4" wire:model="notes" />
--}}
@props([
    'label'       => null,
    'name'        => null,
    'rows'        => 4,
    'hint'        => null,
    'error'       => null,
    'placeholder' => '',
    'required'    => false,
    'disabled'    => false,
    'id'          => null,
    'maxlength'   => null,
])

@php
    $textareaId   = $id ?? $name ?? 'textarea-' . uniqid();
    $hasError     = !empty($error);
    $borderClass  = $hasError
        ? 'border-red-400 focus:border-red-400 focus:ring-2 focus:ring-red-400/30'
        : 'border-gray-300 dark:border-gray-600 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20';
@endphp

<div class="w-full">
    @if($label)
        <label for="{{ $textareaId }}" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
            {{ $label }}
            @if($required) <span class="text-red-500 ml-0.5">*</span> @endif
        </label>
    @endif

    <textarea
        id="{{ $textareaId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        @if($disabled) disabled @endif
        @if($maxlength) maxlength="{{ $maxlength }}" @endif
        {{ $attributes->merge([
            'class' => "block w-full text-sm rounded-xl border bg-white dark:bg-gray-800/80 text-gray-900 dark:text-gray-100 placeholder-gray-400 px-4 py-2.5 transition-all duration-150 focus:outline-none resize-y {$borderClass}" . ($disabled ? ' opacity-60 cursor-not-allowed' : '')
        ]) }}
    ></textarea>

    <div class="mt-1.5 flex items-start justify-between gap-2">
        <div>
            @if($hasError)
                <p class="flex items-center gap-1 text-xs text-red-600 dark:text-red-400">
                    <x-lucide-circle-alert class="w-3.5 h-3.5 shrink-0" />
                    {{ $error }}
                </p>
            @elseif($hint)
                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $hint }}</p>
            @endif
        </div>
        @if($maxlength)
            <p class="text-xs text-gray-400 shrink-0" x-data x-text="($el.previousElementSibling?.value?.length ?? 0) + '/{{ $maxlength }}'">0/{{ $maxlength }}</p>
        @endif
    </div>
</div>
