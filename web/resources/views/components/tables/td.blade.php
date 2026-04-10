{{-- Table data cell --}}
@props([
    'align' => 'left',
    'muted' => false,   // lighter text style
    'mono'  => false,   // monospace (for IDs, numbers)
])

@php
    $alignMap = ['left' => 'text-left', 'center' => 'text-center', 'right' => 'text-right'];
    $alignClass = $alignMap[$align ?? 'left'];
    $textClass  = $muted ? 'text-gray-500 dark:text-gray-400' : 'text-gray-800 dark:text-gray-200';
    $fontClass  = $mono ? 'font-mono text-xs' : '';
@endphp

<td {{ $attributes->merge([
    'class' => "px-4 py-3.5 text-sm {$alignClass} {$textClass} {$fontClass}"
]) }}>
    {{ $slot }}
</td>
