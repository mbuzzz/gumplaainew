{{--
    Form section wrapper — groups form fields with a title and description.
    Usage:
    <x-forms.section title="Informasi Dasar" description="Isi data identitas siswa.">
        <x-forms.input label="Nama" name="name" />
    </x-forms.section>
--}}
@props([
    'title'       => null,
    'description' => null,
    'icon'        => null,
    'columns'     => 2,     // 1, 2, 3
    'border'      => true,
])

@php $colMap = [1 => 'grid-cols-1', 2 => 'grid-cols-1 md:grid-cols-2', 3 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3']; @endphp

<div {{ $attributes->merge(['class' => 'mb-6 ' . ($border ? 'pb-6 border-b border-gray-100 dark:border-gray-700/60 last:border-0 last:pb-0 last:mb-0' : '')]) }}>
    @if($title || $description)
        <div class="flex items-start gap-3 mb-4">
            @if($icon)
                <div class="p-2 bg-indigo-50 dark:bg-indigo-500/10 rounded-lg ring-1 ring-indigo-100 dark:ring-indigo-500/20 shrink-0 mt-0.5">
                    <x-dynamic-component :component="'lucide-' . $icon" class="w-4 h-4 text-indigo-600 dark:text-indigo-400" />
                </div>
            @endif
            <div>
                @if($title)
                    <h4 class="text-sm font-bold text-gray-900 dark:text-white">{{ $title }}</h4>
                @endif
                @if($description)
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 leading-relaxed">{{ $description }}</p>
                @endif
            </div>
        </div>
    @endif

    <div class="grid {{ $colMap[$columns ?? 2] }} gap-4">
        {{ $slot }}
    </div>
</div>
