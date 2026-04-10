{{-- 
    Usage:
    <x-tables.empty-row :colspan="5" icon="inbox" message="Tidak ada data siswa ditemukan." />
--}}
@props([
    'colspan' => 5,
    'icon'    => 'inbox',
    'message' => 'Tidak ada data untuk ditampilkan.',
    'desc'    => null,
])

<tr>
    <td colspan="{{ $colspan }}" class="py-16 text-center">
        <div class="flex flex-col items-center justify-center gap-3">
            <div class="p-4 bg-gray-100 dark:bg-gray-700/50 rounded-2xl">
                <x-dynamic-component :component="'lucide-' . $icon" class="w-8 h-8 text-gray-400 dark:text-gray-500" />
            </div>
            <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $message }}</p>
            @if($desc)
                <p class="text-xs text-gray-400 dark:text-gray-500 max-w-xs">{{ $desc }}</p>
            @endif
            @if(isset($action))
                <div class="mt-2">{{ $action }}</div>
            @endif
        </div>
    </td>
</tr>
