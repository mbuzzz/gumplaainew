@props([
    'label'   => 'Label',
    'value'   => '0',
    'icon'    => 'bar-chart-2',   // lucide icon name
    'color'   => 'primary',       // primary, blue, green, yellow, red, purple
    'trend'   => null,            // '+12%', '-5%' — optional
    'trendUp' => true,            // is trend positive?
    'desc'    => null,            // subtitle description
])

@php
    $palette = [
        'primary' => ['bg' => 'bg-indigo-50 dark:bg-indigo-500/10', 'icon' => 'text-indigo-600 dark:text-indigo-400', 'ring' => 'ring-indigo-200 dark:ring-indigo-500/30'],
        'blue'    => ['bg' => 'bg-blue-50 dark:bg-blue-500/10',     'icon' => 'text-blue-600 dark:text-blue-400',     'ring' => 'ring-blue-200 dark:ring-blue-500/30'],
        'green'   => ['bg' => 'bg-green-50 dark:bg-green-500/10',   'icon' => 'text-green-600 dark:text-green-400',   'ring' => 'ring-green-200 dark:ring-green-500/30'],
        'yellow'  => ['bg' => 'bg-yellow-50 dark:bg-yellow-500/10', 'icon' => 'text-yellow-600 dark:text-yellow-500', 'ring' => 'ring-yellow-200 dark:ring-yellow-500/30'],
        'red'     => ['bg' => 'bg-red-50 dark:bg-red-500/10',       'icon' => 'text-red-600 dark:text-red-400',       'ring' => 'ring-red-200 dark:ring-red-500/30'],
        'purple'  => ['bg' => 'bg-purple-50 dark:bg-purple-500/10', 'icon' => 'text-purple-600 dark:text-purple-400', 'ring' => 'ring-purple-200 dark:ring-purple-500/30'],
    ];
    $c = $palette[$color ?? 'primary'] ?? $palette['primary'];
@endphp

<x-cards.card shadow="sm" :rounded="'2xl'" class="relative">
    <div class="flex items-start justify-between gap-4">
        <div class="flex-1 min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ $label }}</p>
            <p class="mt-1.5 text-3xl font-bold text-gray-900 dark:text-white tracking-tight">{{ $value }}</p>
            @if($trend)
                <div class="mt-2 flex items-center gap-1">
                    @if($trendUp)
                        <x-lucide-trending-up class="w-3.5 h-3.5 text-emerald-500 shrink-0" />
                        <span class="text-xs font-medium text-emerald-600 dark:text-emerald-400">{{ $trend }}</span>
                    @else
                        <x-lucide-trending-down class="w-3.5 h-3.5 text-red-500 shrink-0" />
                        <span class="text-xs font-medium text-red-600 dark:text-red-400">{{ $trend }}</span>
                    @endif
                    @if($desc)
                        <span class="text-xs text-gray-400 dark:text-gray-500">{{ $desc }}</span>
                    @endif
                </div>
            @elseif($desc)
                <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">{{ $desc }}</p>
            @endif
        </div>
        <div class="p-3 {{ $c['bg'] }} rounded-xl ring-1 {{ $c['ring'] }} shrink-0">
            <x-dynamic-component :component="'lucide-' . $icon" class="w-5 h-5 {{ $c['icon'] }}" />
        </div>
    </div>
</x-cards.card>
