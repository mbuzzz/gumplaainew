{{--
    Usage:
    <x-ui.avatar name="Ahmad Syauqi" size="md" color="blue" />
    <x-ui.avatar src="/storage/photos/user.jpg" name="Ahmad" size="lg" />
--}}
@props([
    'name'  => null,
    'src'   => null,
    'size'  => 'md',   // xs, sm, md, lg, xl
    'color' => null,   // auto-assigned from name hash if null
    'ring'  => false,
])

@php
    $sizeMap = [
        'xs' => ['wrap' => 'w-5 h-5',   'text' => 'text-[9px]'],
        'sm' => ['wrap' => 'w-6 h-6',   'text' => 'text-[10px]'],
        'md' => ['wrap' => 'w-8 h-8',   'text' => 'text-xs'],
        'lg' => ['wrap' => 'w-10 h-10', 'text' => 'text-sm'],
        'xl' => ['wrap' => 'w-12 h-12', 'text' => 'text-base'],
    ];
    $s = $sizeMap[$size ?? 'md'] ?? $sizeMap['md'];

    // Auto-assign colour from name hash for visual variety
    $palette = ['indigo','blue','emerald','violet','amber','rose','cyan','teal','orange','pink'];
    if ($color === null && $name) {
        $color = $palette[abs(crc32($name)) % count($palette)];
    }

    $colorMap = [
        'indigo'  => 'bg-indigo-100  text-indigo-700  dark:bg-indigo-900/60  dark:text-indigo-300',
        'blue'    => 'bg-blue-100    text-blue-700    dark:bg-blue-900/60    dark:text-blue-300',
        'emerald' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/60 dark:text-emerald-300',
        'violet'  => 'bg-violet-100  text-violet-700  dark:bg-violet-900/60  dark:text-violet-300',
        'amber'   => 'bg-amber-100   text-amber-700   dark:bg-amber-900/60   dark:text-amber-300',
        'rose'    => 'bg-rose-100    text-rose-700    dark:bg-rose-900/60    dark:text-rose-300',
        'cyan'    => 'bg-cyan-100    text-cyan-700    dark:bg-cyan-900/60    dark:text-cyan-300',
        'teal'    => 'bg-teal-100    text-teal-700    dark:bg-teal-900/60    dark:text-teal-300',
        'orange'  => 'bg-orange-100  text-orange-700  dark:bg-orange-900/60  dark:text-orange-300',
        'pink'    => 'bg-pink-100    text-pink-700    dark:bg-pink-900/60    dark:text-pink-300',
        'gray'    => 'bg-gray-100    text-gray-600    dark:bg-gray-700       dark:text-gray-300',
    ];
    $colorClass = $colorMap[$color ?? 'gray'] ?? $colorMap['gray'];

    // Build initials
    $initials = '?';
    if ($name) {
        $words = preg_split('/\s+/', trim($name));
        if (count($words) >= 2) {
            $initials = mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr(end($words), 0, 1));
        } else {
            $initials = mb_strtoupper(mb_substr($name, 0, 2));
        }
    }

    $ringClass = $ring ? 'ring-2 ring-white dark:ring-gray-900' : '';
@endphp

@if($src)
    <img
        src="{{ $src }}"
        alt="{{ $name ?? 'Avatar' }}"
        {{ $attributes->merge(['class' => "rounded-full object-cover {$s['wrap']} {$ringClass}"]) }}
    />
@else
    <div
        {{ $attributes->merge(['class' => "inline-flex items-center justify-center rounded-full font-bold shrink-0 {$s['wrap']} {$s['text']} {$colorClass} {$ringClass}"]) }}
        title="{{ $name }}"
    >
        {{ $initials }}
    </div>
@endif
