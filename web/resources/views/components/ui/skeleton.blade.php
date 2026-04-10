{{--
    Loading skeleton placeholder.
    Usage:
    <x-ui.skeleton class="h-4 w-32" />           — single line
    <x-ui.skeleton class="h-24 w-full rounded-xl" /> — card placeholder
--}}
@props([
    'rounded' => 'rounded-lg',
])
<div {{ $attributes->merge(['class' => "animate-pulse bg-gray-200 dark:bg-gray-700 {$rounded}"]) }}></div>
