{{--
    Divider / separator with optional label.
    Usage:
    <x-ui.divider label="atau" />
    <x-ui.divider />
--}}
@props([
    'label'  => null,
    'align'  => 'center',   // left, center, right
])

@if($label)
    <div {{ $attributes->merge(['class' => 'relative flex items-center my-4']) }}>
        <div class="flex-grow border-t border-gray-200 dark:border-gray-700"></div>
        <span class="mx-3 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider whitespace-nowrap">{{ $label }}</span>
        <div class="flex-grow border-t border-gray-200 dark:border-gray-700"></div>
    </div>
@else
    <hr {{ $attributes->merge(['class' => 'border-t border-gray-200 dark:border-gray-700 my-4']) }} />
@endif
