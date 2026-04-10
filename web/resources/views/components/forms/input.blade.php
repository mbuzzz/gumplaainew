{{-- 
    Usage: <x-forms.input label="Nama Siswa" name="name" icon="user" error="Invalid name" />
--}}
@props([
    'label'       => null,
    'name'        => null,
    'type'        => 'text',    // text, email, password, number, search, url, tel
    'icon'        => null,      // leading lucide icon name e.g. 'search'
    'iconTrailing' => null,     // trailing lucide icon
    'hint'        => null,      // helper text below input
    'error'       => null,      // error message
    'placeholder' => '',
    'required'    => false,
    'disabled'    => false,
    'id'          => null,
])

@php
    $inputId      = $id ?? $name ?? 'input-' . uniqid();
    $hasError     = !empty($error);
    
    // Mecha UI Base specific: square corners, thick borders, solid gray bg idle
    $baseClass    = 'block w-full text-sm rounded-sm font-sans font-medium text-slate-900 placeholder-slate-400 transition-all duration-100 ease-in focus:outline-none';
    
    $borderClass  = $hasError
        ? 'border-2 border-red-600 bg-red-50 focus:border-red-700'
        : 'border-2 border-slate-300 bg-slate-50 focus:border-blue-700 focus:bg-white';
        
    $paddingClass = $icon
        ? 'pl-10 pr-4 py-2'
        : ($iconTrailing ? 'pl-4 pr-10 py-2' : 'px-4 py-2');
        
    $disabledClass = $disabled ? 'opacity-50 cursor-not-allowed bg-slate-200 border-dashed border-slate-400' : '';
@endphp

<div class="w-full">
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-bold tracking-tight text-slate-900 mb-1">
            {{ $label }}
            @if($required)
                <span class="text-red-600 ml-0.5">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        {{-- Leading Icon --}}
        @if($icon)
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                <x-dynamic-component :component="'lucide-' . $icon" class="w-4 h-4 text-slate-500" />
            </div>
        @endif

        <input
            id="{{ $inputId }}"
            type="{{ $type }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            @if($required) required @endif
            @if($disabled) disabled @endif
            {{ $attributes->merge([
                'class' => "{$baseClass} {$borderClass} {$paddingClass} {$disabledClass}"
            ]) }}
        />

        {{-- Trailing Icon --}}
        @if($iconTrailing)
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                <x-dynamic-component :component="'lucide-' . $iconTrailing" class="w-4 h-4 text-slate-500" />
            </div>
        @endif
    </div>

    {{-- Immediate Snappy Error (Mecha Style) --}}
    @if($hasError)
        <div class="mt-1 flex items-start gap-1 p-1 bg-red-100 border-l-2 border-red-600">
            <x-lucide-alert-triangle class="w-4 h-4 shrink-0 text-red-600" />
            <p class="text-xs font-bold text-red-700 uppercase tracking-wide">{{ $error }}</p>
        </div>
    @elseif($hint)
        <p class="mt-1 text-[11px] font-mono text-slate-500 leading-tight">{{ $hint }}</p>
    @endif
</div>
