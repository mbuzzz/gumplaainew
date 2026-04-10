{{--
    Radio group component.
    Usage:
    <x-forms.radio-group label="Status" name="status" :options="['active'=>'Aktif','inactive'=>'Nonaktif']" wire:model="status" />
--}}
@props([
    'label'   => null,
    'name'    => null,
    'options' => [],    // [value => label]
    'hint'    => null,
    'error'   => null,
    'inline'  => false, // display horizontally
])

@php $hasError = !empty($error); @endphp

<fieldset class="w-full">
    @if($label)
        <legend class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ $label }}</legend>
    @endif

    <div class="{{ $inline ? 'flex flex-wrap gap-x-6 gap-y-2' : 'space-y-2' }}">
        @foreach($options as $value => $optLabel)
            @php $radioId = $name . '-' . $value; @endphp
            <div class="flex items-center gap-2.5">
                <input
                    id="{{ $radioId }}"
                    type="radio"
                    name="{{ $name }}"
                    value="{{ $value }}"
                    {{ $attributes->merge([
                        'class' => "h-4 w-4 border-gray-300 dark:border-gray-600 text-indigo-600 bg-white dark:bg-gray-800 focus:ring-2 focus:ring-indigo-500/30 focus:ring-offset-0 transition-colors cursor-pointer"
                            . ($hasError ? ' border-red-400' : '')
                    ]) }}
                />
                <label for="{{ $radioId }}" class="text-sm font-medium text-gray-700 dark:text-gray-300 cursor-pointer">
                    {{ $optLabel }}
                </label>
            </div>
        @endforeach
    </div>

    @if($hasError)
        <p class="mt-1.5 flex items-center gap-1 text-xs text-red-600 dark:text-red-400">
            <x-lucide-circle-alert class="w-3 h-3 shrink-0" />{{ $error }}
        </p>
    @elseif($hint)
        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">{{ $hint }}</p>
    @endif
</fieldset>
