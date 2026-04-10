{{-- Table row --}}
@props([
    'selected' => false,
    'highlight' => false,
])

<tr {{ $attributes->merge([
    'class' => "group " . ($selected ? 'bg-indigo-50/60 dark:bg-indigo-600/10' : '') . ($highlight ? ' ring-1 ring-inset ring-indigo-300 dark:ring-indigo-600' : '')
]) }}>
    {{ $slot }}
</tr>
