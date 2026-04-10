{{--
    Table wrapper for consistent styling.
    Usage:
    <x-tables.table>
        <x-slot name="head">
            <x-tables.th>Nama</x-tables.th>
        </x-slot>
        <x-tables.tr>
            <x-tables.td>John Doe</x-tables.td>
        </x-tables.tr>
    </x-tables.table>
--}}
@props([
    'striped'  => false,
    'hoverable' => true,
    'sticky'   => true,      // sticky header
    'bordered' => false,     // full cell borders
])

<div {{ $attributes->merge(['class' => 'w-full overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700/80 shadow-sm bg-white dark:bg-gray-800']) }}>
    {{-- Optional toolbar slot --}}
    @if(isset($toolbar))
        <div class="px-5 py-3.5 border-b border-gray-200 dark:border-gray-700/80 bg-gray-50/50 dark:bg-gray-900/30 flex items-center gap-3">
            {{ $toolbar }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            @if(isset($head))
                <thead class="{{ $sticky ? 'sticky top-0 z-10' : '' }} bg-gray-50/90 dark:bg-gray-900/90 backdrop-blur-sm border-b border-gray-200 dark:border-gray-700/80">
                    <tr>{{ $head }}</tr>
                </thead>
            @endif

            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/60
                {{ $striped ? '[&>tr:nth-child(even)]:bg-gray-50/60 dark:[&>tr:nth-child(even)]:bg-gray-900/20' : '' }}
                {{ $hoverable ? '[&>tr]:transition-colors [&>tr:hover]:bg-gray-50 dark:[&>tr:hover]:bg-gray-700/30' : '' }}
            ">
                {{ $slot }}
            </tbody>

            @if(isset($foot))
                <tfoot class="border-t border-gray-200 dark:border-gray-700/80 bg-gray-50/50 dark:bg-gray-900/30">
                    {{ $foot }}
                </tfoot>
            @endif
        </table>
    </div>

    @if(isset($pagination))
        <div class="px-5 py-3 border-t border-gray-200 dark:border-gray-700/80 bg-white dark:bg-gray-800">
            {{ $pagination }}
        </div>
    @endif
</div>
