{{--
    Alert / callout component.
    Usage:
    <x-ui.alert type="warning" title="Belum ada konfigurasi" icon="triangle-alert">
        Silakan buat konfigurasi jadwal terlebih dahulu sebelum menggunakan Builder.
    </x-ui.alert>
--}}
@props([
    'type'        => 'info',     // info, success, warning, danger
    'title'       => null,
    'icon'        => null,       // override auto icon
    'dismissible' => false,
])

@php
    $map = [
        'info'    => ['icon' => 'info',            'bg' => 'bg-blue-50   dark:bg-blue-950/30',   'border' => 'border-blue-200   dark:border-blue-700/50',   'title' => 'text-blue-800   dark:text-blue-300',  'body' => 'text-blue-700   dark:text-blue-400',  'icon_c' => 'text-blue-500'],
        'success' => ['icon' => 'circle-check',    'bg' => 'bg-emerald-50 dark:bg-emerald-950/30','border' => 'border-emerald-200 dark:border-emerald-700/50','title' => 'text-emerald-800 dark:text-emerald-300','body' => 'text-emerald-700 dark:text-emerald-400','icon_c' => 'text-emerald-500'],
        'warning' => ['icon' => 'triangle-alert',  'bg' => 'bg-amber-50  dark:bg-amber-950/30',  'border' => 'border-amber-200  dark:border-amber-700/50',  'title' => 'text-amber-800  dark:text-amber-300', 'body' => 'text-amber-700  dark:text-amber-400', 'icon_c' => 'text-amber-500'],
        'danger'  => ['icon' => 'circle-x',        'bg' => 'bg-red-50    dark:bg-red-950/30',    'border' => 'border-red-200    dark:border-red-700/50',    'title' => 'text-red-800    dark:text-red-300',   'body' => 'text-red-700    dark:text-red-400',   'icon_c' => 'text-red-500'],
    ];
    $c    = $map[$type ?? 'info'] ?? $map['info'];
    $icon = $icon ?? $c['icon'];
@endphp

<div
    {{ $attributes->merge(['class' => "flex gap-3 rounded-xl border p-4 {$c['bg']} {$c['border']}"]) }}
    @if($dismissible) x-data="{ show: true }" x-show="show" @endif
>
    <x-dynamic-component :component="'lucide-' . $icon" class="w-5 h-5 {{ $c['icon_c'] }} shrink-0 mt-0.5" />
    <div class="flex-1 min-w-0">
        @if($title)
            <p class="text-sm font-semibold {{ $c['title'] }} mb-0.5">{{ $title }}</p>
        @endif
        <div class="text-sm {{ $c['body'] }} leading-relaxed">{{ $slot }}</div>
    </div>
    @if($dismissible)
        <button @click="show = false" class="shrink-0 p-0.5 opacity-60 hover:opacity-100 transition-opacity {{ $c['title'] }}">
            <x-lucide-x class="w-4 h-4" />
        </button>
    @endif
</div>
