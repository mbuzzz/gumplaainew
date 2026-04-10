{{-- Table header cell --}}
@props([
    'sortable' => false,
    'sorted'   => null,   // 'asc' | 'desc' | null
    'align'    => 'left', // left, center, right
])

@php
    $alignMap = ['left' => 'text-left', 'center' => 'text-center', 'right' => 'text-right'];
    $alignClass = $alignMap[$align ?? 'left'];
@endphp

<th {{ $attributes->merge([
    'class' => "px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 whitespace-nowrap {$alignClass} " . ($sortable ? 'cursor-pointer select-none hover:text-gray-900 dark:hover:text-gray-100 transition-colors' : '')
]) }}>
    @if($sortable)
        <div class="inline-flex items-center gap-1.5">
            {{ $slot }}
            <span class="inline-flex flex-col">
                @if($sorted === 'asc')
                    <x-lucide-chevrons-up-down class="w-3 h-3 text-indigo-500" />
                @elseif($sorted === 'desc')
                    <x-lucide-chevrons-up-down class="w-3 h-3 text-indigo-500 rotate-180" />
                @else
                    <x-lucide-chevrons-up-down class="w-3 h-3 text-gray-300 dark:text-gray-600" />
                @endif
            </span>
        </div>
    @else
        {{ $slot }}
    @endif
</th>
