<div class="space-y-5 p-1">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-base font-semibold text-gray-900 dark:text-white">Simulasi Formula: {{ $vm->formulaName }}</h3>
            <p class="text-xs text-gray-500 mt-0.5">Masukkan nilai contoh untuk setiap komponen dan lihat hasil kalkulasi</p>
        </div>
        <div class="flex items-center gap-2">
            {{-- Weight validity badge --}}
            @if($vm->weightValidation['is_valid'])
                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-success-100 text-success-700 dark:bg-success-900/30 dark:text-success-400">
                    ✓ Bobot valid (100%)
                </span>
            @else
                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-danger-100 text-danger-700 dark:bg-danger-900/30 dark:text-danger-400">
                    ⚠ Bobot {{ $vm->weightValidation['total_weight'] }}%
                </span>
            @endif
        </div>
    </div>

    {{-- Score Inputs --}}
    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
        @foreach($vm->components as $component)
            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50 p-3.5">
                <div class="flex items-center justify-between mb-2">
                    <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">
                        {{ $component['name'] }}
                    </label>
                    <span class="text-xs text-gray-400 bg-gray-200 dark:bg-gray-700 px-1.5 py-0.5 rounded font-mono">
                        {{ $component['weight'] }}%
                    </span>
                </div>
                <input
                    type="number"
                    wire:model="scores.{{ $component['id'] }}"
                    min="0" max="100" step="0.5"
                    placeholder="0 – 100"
                    class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 px-3 py-2 text-sm text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-transparent transition"
                />
            </div>
        @endforeach
    </div>

    {{-- Actions --}}
    <div class="flex items-center gap-3">
        <button
            wire:click="simulate"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold transition shadow-sm"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 3 19 12 5 21V3Z" />
            </svg>
            Hitung Nilai
        </button>
        @if($simulated)
            <button
                wire:click="reset"
                class="text-sm text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 underline"
            >
                Reset
            </button>
        @endif
    </div>

    {{-- Result --}}
    @if($simulated && $result)
        <div class="rounded-2xl border-2 {{ $result['is_valid'] ? 'border-success-300 dark:border-success-700 bg-success-50/30 dark:bg-success-900/10' : 'border-warning-300 dark:border-warning-700 bg-warning-50/30 dark:bg-warning-900/10' }} p-5">

            {{-- Final score display --}}
            <div class="flex items-center gap-5 mb-4">
                <div class="text-center">
                    <div class="text-4xl font-black text-gray-900 dark:text-white">{{ $result['final_score'] }}</div>
                    <div class="text-xs text-gray-500 mt-0.5">Nilai Akhir</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-black text-primary-600 dark:text-primary-400">{{ $result['letter_grade'] }}</div>
                    <div class="text-xs text-gray-500 mt-0.5">Huruf</div>
                </div>
                <div>
                    <div class="text-lg font-bold text-gray-800 dark:text-gray-200">{{ $result['predikat'] }}</div>
                    <div class="text-xs text-gray-500">Predikat</div>
                </div>
            </div>

            {{-- Breakdown table --}}
            <div class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100 dark:bg-gray-800">
                            <th class="text-left px-4 py-2.5 text-xs font-semibold text-gray-500 dark:text-gray-400">Komponen</th>
                            <th class="text-center px-3 py-2.5 text-xs font-semibold text-gray-500 dark:text-gray-400">Bobot</th>
                            <th class="text-center px-3 py-2.5 text-xs font-semibold text-gray-500 dark:text-gray-400">Nilai</th>
                            <th class="text-right px-4 py-2.5 text-xs font-semibold text-gray-500 dark:text-gray-400">Kontribusi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                        @foreach($result['breakdown'] as $item)
                            <tr class="bg-white dark:bg-gray-900">
                                <td class="px-4 py-2.5 font-medium text-gray-800 dark:text-gray-200">{{ $item['component_name'] }}</td>
                                <td class="px-3 py-2.5 text-center text-gray-500">{{ $item['weight'] }}%</td>
                                <td class="px-3 py-2.5 text-center">
                                    @if($item['score'] !== null)
                                        <span class="font-semibold text-gray-900 dark:text-white">{{ $item['score'] }}</span>
                                    @else
                                        <span class="text-gray-300 dark:text-gray-600 text-xs italic">kosong</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 text-right font-mono text-sm
                                    {{ $item['contribution'] > 0 ? 'text-primary-600 dark:text-primary-400' : 'text-gray-300' }}">
                                    {{ $item['contribution'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-50 dark:bg-gray-800/50">
                            <td colspan="3" class="px-4 py-2.5 text-xs font-semibold text-gray-600 dark:text-gray-400 text-right">Total</td>
                            <td class="px-4 py-2.5 text-right font-black text-gray-900 dark:text-white font-mono">{{ $result['final_score'] }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Warnings --}}
            @if(!empty($result['warnings']))
                <div class="mt-3 space-y-1">
                    @foreach($result['warnings'] as $warning)
                        <p class="text-xs text-warning-600 dark:text-warning-400 flex items-start gap-1.5">
                            <span>⚠</span> {{ $warning }}
                        </p>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
