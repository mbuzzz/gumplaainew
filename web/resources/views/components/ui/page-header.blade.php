{{--
    Page header component — glassmorphic floating header.
    Usage:
    <x-ui.page-header title="Manajemen Siswa" description="Kelola data siswa." icon="users">
        <x-slot name="actions">
            <x-buttons.button icon="plus">Tambah</x-buttons.button>
        </x-slot>
    </x-ui.page-header>
--}}
@props([
    'title',
    'description' => null,
    'icon'        => null,   // lucide icon name
    'breadcrumbs' => [],     // [['label' => 'Home', 'url' => '/'], ['label' => 'Siswa']]
])
<div {{ $attributes->merge([
    'class' => 'flex flex-col md:flex-row md:items-center justify-between gap-4 px-5 py-4 glass rounded-2xl border border-gray-200/80 dark:border-gray-700/60 shadow-sm'
]) }}>
    <div class="flex items-center gap-4 min-w-0">
        @if($icon)
            <div class="p-2.5 bg-indigo-50 dark:bg-indigo-500/10 rounded-xl ring-1 ring-indigo-100 dark:ring-indigo-500/20 shrink-0">
                <x-dynamic-component :component="'lucide-' . $icon" class="w-5 h-5 text-indigo-600 dark:text-indigo-400" />
            </div>
        @endif
        <div class="min-w-0">
            @if(count($breadcrumbs))
                <nav class="flex items-center gap-1 mb-0.5">
                    @foreach($breadcrumbs as $i => $crumb)
                        @if($i > 0)
                            <x-lucide-chevron-right class="w-3 h-3 text-gray-400 shrink-0" />
                        @endif
                        @if(isset($crumb['url']))
                            <a href="{{ $crumb['url'] }}" class="text-xs text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors">{{ $crumb['label'] }}</a>
                        @else
                            <span class="text-xs text-gray-400 dark:text-gray-500">{{ $crumb['label'] }}</span>
                        @endif
                    @endforeach
                </nav>
            @endif
            <h2 class="text-lg font-bold tracking-tight text-gray-900 dark:text-white truncate">{{ $title }}</h2>
            @if($description)
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5 truncate">{{ $description }}</p>
            @endif
        </div>
    </div>

    @if(isset($actions))
        <div class="flex items-center gap-2 shrink-0">
            {{ $actions }}
        </div>
    @endif
</div>
