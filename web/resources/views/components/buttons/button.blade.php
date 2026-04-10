@props([
    'variant' => 'primary',   // primary, secondary, ghost, outline, danger
    'size'    => 'md',        // xs, sm, md, lg
    'icon'    => null,        // leading lucide icon e.g. 'plus'
    'iconTrailing' => null,   // trailing lucide icon e.g. 'chevron-down'
    'loading' => false,       // show loading scanning indicator instead of spinner in mecha UX
    'type'    => 'button',
    'href'    => null,        // if set, renders <a> tag
    'disabled' => false,
])

@php
    $sizeMap = [
        'xs' => 'h-7   px-2.5  text-xs  gap-1.5',
        'sm' => 'h-8   px-3    text-xs  gap-1.5',
        'md' => 'h-10  px-4    text-sm  gap-2',
        'lg' => 'h-12  px-6    text-base gap-2.5',
    ];
    $iconSizeMap = [
        'xs' => 'w-3   h-3',
        'sm' => 'w-3.5 h-3.5',
        'md' => 'w-4   h-4',
        'lg' => 'w-5   h-5',
    ];

    $sizeClass    = $sizeMap[$size ?? 'md'];
    $iconSizeClass = $iconSizeMap[$size ?? 'md'];

    $variantMap = [
        'primary'   => 'ui-btn-primary',
        'secondary' => 'ui-btn-secondary',
        'ghost'     => 'ui-btn-ghost',
        'danger'    => 'ui-btn-danger',
        'outline'   => 'bg-transparent text-slate-900 hover:bg-slate-900 hover:text-white', // inline extension
    ];

    $variantClass = $variantMap[$variant ?? 'primary'] ?? $variantMap['primary'];
    $disabledClass = ($disabled || $loading) ? 'opacity-50 cursor-not-allowed pointer-events-none grayscale' : '';
    $tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @endif
    @if(!$href) type="{{ $type }}" @endif
    @if($disabled) disabled @endif
    {{ $attributes->merge([
        'class' => "ui-btn {$sizeClass} {$variantClass} {$disabledClass} relative overflow-hidden"
    ]) }}
>
    {{-- Mecha style scanning bar for loading state instead of generic spinner --}}
    @if($loading)
        <div class="absolute inset-0 bg-slate-900/10 pointer-events-none">
            <div class="w-1/3 h-full bg-amber-400 opacity-60 animate-[ping_1.5s_linear_infinite]"></div>
        </div>
        <x-dynamic-component :component="'lucide-loader'" :class="$iconSizeClass . ' shrink-0 animate-pulse'" />
    @elseif($icon)
        <x-dynamic-component :component="'lucide-' . $icon" :class="$iconSizeClass . ' shrink-0'" />
    @endif

    <span class="z-10">{{ $slot }}</span>

    @if($iconTrailing && !$loading)
        <x-dynamic-component :component="'lucide-' . $iconTrailing" :class="$iconSizeClass . ' shrink-0 ml-auto z-10'" />
    @endif
</{{ $tag }}>
