@props([
    'color'   => 'gray',      // gray, blue, green, yellow, red, primary
    'size'    => 'md',        // sm, md, lg
    'dot'     => false,       // show leading dot indicator
    'icon'    => null,        // optional lucide icon component name e.g. 'check'
    'outline' => false,       // outline-only style
])

@php
    $sizeMap = [
        'sm' => 'px-1.5  py-0.5  text-[9px]  gap-1',
        'md' => 'px-2    py-1    text-[10px] gap-1.5',
        'lg' => 'px-3    py-1.5  text-[11px] gap-2',
    ];
    $iconSizeMap = [
        'sm' => 'w-2 h-2',
        'md' => 'w-2.5 h-2.5',
        'lg' => 'w-3 h-3',
    ];

    $sizeClass    = $sizeMap[$size ?? 'md'];
    $iconSizeClass = $iconSizeMap[$size ?? 'md'];

    // Mecha UI palette (High Contrast, Technical)
    $palette = [
        'gray'    => $outline
            ? 'border-2 border-slate-400 text-slate-600'
            : 'bg-slate-200 border border-slate-300 text-slate-800',
        'blue'    => $outline
            ? 'border-2 border-blue-700 text-blue-700'
            : 'bg-blue-100 border border-blue-400 text-blue-900',
        'green'   => $outline
            ? 'border-2 border-emerald-500 text-emerald-600'
            : 'bg-emerald-500 border border-emerald-600 text-white',
        'yellow'  => $outline
            ? 'border-2 border-amber-400 text-amber-600'
            : 'bg-amber-400 border border-amber-500 text-slate-900',
        'red'     => $outline
            ? 'border-2 border-red-600 text-red-600'
            : 'bg-red-600 border border-red-700 text-white',
        'primary' => $outline
            ? 'border-2 border-slate-900 text-slate-900'
            : 'bg-slate-900 border border-slate-950 text-white',
    ];

    $dotColor = [
        'gray'    => 'bg-slate-500',
        'blue'    => 'bg-blue-700',
        'green'   => 'bg-white',
        'yellow'  => 'bg-slate-900',
        'red'     => 'bg-white',
        'primary' => 'bg-white',
    ];

    $colorClass    = $palette[$color ?? 'gray'] ?? $palette['gray'];
    $dotColorClass = $dotColor[$color ?? 'gray'] ?? $dotColor['gray'];
@endphp

<span {{ $attributes->merge([
    'class' => "inline-flex items-center font-mono font-bold uppercase tracking-widest rounded-[2px] {$sizeClass} {$colorClass}"
]) }}>
    @if($dot)
        <span class="inline-block w-1.5 h-1.5 {{ $dotColorClass }} shrink-0"></span>
    @endif

    @if($icon)
        <x-dynamic-component :component="'lucide-' . $icon" :class="$iconSizeClass" />
    @endif

    {{ $slot }}
</span>
