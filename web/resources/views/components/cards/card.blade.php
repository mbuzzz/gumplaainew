@props([
    'interactive' => false,     // hover shift and bold border
    'padding'     => 'p-5',     // custom padding
    'hover'       => false,     // simple hover
])

@php
    $baseClass = 'ui-card';
    
    // In the app.css, interactive gives hover shift, but here we can toggle an interactive modifier class
    $interactiveClass = $interactive
        ? 'interactive cursor-pointer'
        : '';
        
    $paddingClass = $padding;
@endphp

<div {{ $attributes->merge([
    'class' => "{$baseClass} {$interactiveClass} flex flex-col"
]) }}>
    @if(isset($header))
        <div class="px-5 py-4 border-b-2 border-slate-900 bg-slate-50 flex items-center justify-between font-bold tracking-tight uppercase text-sm">
            {{ $header }}
        </div>
    @endif

    <div class="{{ $padding }} flex-grow">
        {{ $slot }}
    </div>

    @if(isset($footer))
        <div class="px-5 py-3 border-t-2 border-slate-900 bg-slate-900 text-white text-sm">
            {{ $footer }}
        </div>
    @endif
</div>
