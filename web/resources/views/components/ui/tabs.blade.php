{{--
    Tab navigation component.
    Usage (static):
    <x-ui.tabs :tabs="[
        ['key' => 'info',   'label' => 'Informasi', 'icon' => 'info'],
        ['key' => 'jadwal', 'label' => 'Jadwal',    'icon' => 'calendar'],
    ]" active="info" />

    Livewire-aware:
    <x-ui.tabs :tabs="[...]" wire:model="activeTab" />
--}}
@props([
    'tabs'   => [],
    'active' => null,
    'pills'  => false,  // true = pill-style tabs
])

<div
    x-data="{ active: '{{ $active ?? ($tabs[0]['key'] ?? '') }}' }"
    {{ $attributes }}
>
    {{-- Tab List --}}
    <div class="{{ $pills
        ? 'flex flex-wrap gap-2'
        : 'flex items-center gap-1 border-b border-gray-200 dark:border-gray-700' }}">
        @foreach($tabs as $tab)
            <button
                type="button"
                @click="active = '{{ $tab['key'] }}'"
                :class="active === '{{ $tab['key'] }}'
                    ? '{{ $pills
                        ? 'bg-indigo-600 text-white shadow-sm'
                        : 'border-b-2 border-indigo-600 text-indigo-600 dark:text-indigo-400' }}'
                    : '{{ $pills
                        ? 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700'
                        : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 border-b-2 border-transparent' }}'"
                class="{{ $pills
                    ? 'inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold rounded-xl transition-all duration-150'
                    : 'inline-flex items-center gap-2 px-3 py-2.5 text-sm font-semibold transition-all duration-150 -mb-px' }}"
            >
                @if(isset($tab['icon']))
                    <x-dynamic-component :component="'lucide-' . $tab['icon']" class="w-4 h-4 shrink-0" />
                @endif
                {{ $tab['label'] }}
                @if(isset($tab['badge']))
                    <span class="inline-flex items-center justify-center h-4.5 min-w-[1.1rem] px-1 text-[10px] font-bold rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300">
                        {{ $tab['badge'] }}
                    </span>
                @endif
            </button>
        @endforeach
    </div>

    {{-- Tab Panels --}}
    @if(isset($slot) && $slot->isNotEmpty())
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
