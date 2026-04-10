<x-filament-panels::page>
    <div
        x-data="{ date: @entangle('date'), classroomId: @entangle('classroom_id') }"
        class="space-y-6"
    >
        {{-- ── Header Controls ─────────────────────────────────────── --}}
        <div class="rounded-md border-2 border-slate-900 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-[4px_4px_0_0_#0f172a] p-5">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">

                {{-- Kelas --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1.5 uppercase tracking-wider">
                        Kelas
                    </label>
                    <select
                        wire:model.live="classroom_id"
                        class="w-full rounded-sm border-2 border-slate-900 bg-slate-50 text-slate-900 px-3 py-2.5 text-sm font-bold font-mono tracking-tight focus:bg-white focus:outline-none transition"
                    >
                        <option value="">— Pilih Kelas —</option>
                        @foreach($this->classrooms as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Tanggal --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-1.5 uppercase tracking-wider">
                        Tanggal
                    </label>
                    <input
                        type="date"
                        wire:model.live="date"
                        class="w-full rounded-sm border-2 border-slate-900 bg-slate-50 text-slate-900 px-3 py-2.5 text-sm font-bold font-mono focus:bg-white focus:outline-none transition"
                    />
                </div>

                {{-- Info --}}
                <div class="flex flex-col gap-1.5">
                    @if($this->activeYear)
                        <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                            <x-filament::icon icon="heroicon-o-academic-cap" class="w-3.5 h-3.5" />
                            {{ $this->activeYear->name }}
                            @if($this->activeSemester)
                                — {{ $this->activeSemester->name }}
                            @endif
                        </div>
                    @else
                        <div class="text-xs text-danger-500 font-medium">⚠ Tidak ada tahun ajaran aktif</div>
                    @endif

                    @if($attendanceSaved)
                        <div class="flex items-center gap-1.5 text-xs font-bold font-mono tracking-widest uppercase text-emerald-600 bg-emerald-50 border border-emerald-600 px-2 py-1">
                            <span class="w-2 h-2 rounded-sm bg-emerald-500 shrink-0"></span> // TERSIMPAN
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── Attendance Grid ─────────────────────────────────────── --}}
        @if($classroom_id && count($rows))
            <div class="rounded-md border-2 border-slate-900 bg-white shadow-[4px_4px_0_0_#0f172a] overflow-hidden mt-4">

                {{-- Toolbar --}}
                <div class="flex items-center justify-between px-5 py-3.5 border-b-2 border-slate-900 bg-slate-50">
                    <div class="text-sm font-bold uppercase tracking-widest text-slate-900">
                        {{ $this->classroomName }} —
                        <span class="font-mono text-blue-700 bg-blue-100 px-2 py-0.5 border border-blue-400">{{ count($rows) }} SISWA</span>
                    </div>

                    {{-- Bulk Status Buttons --}}
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-mono tracking-widest font-bold text-slate-500 mr-1 uppercase">> SET MASAL:</span>
                        @foreach(\App\Models\Attendance::statusOptions() as $key => $label)
                            <button
                                wire:click="setAllStatus('{{ $key }}')"
                                @class([
                                    'px-3 py-1.5 rounded-sm border-2 text-[10px] font-mono uppercase font-bold tracking-widest transition shadow-[2px_2px_0_0_#0f172a] active:translate-y-[1px] active:shadow-none',
                                    'border-slate-900 bg-emerald-500 text-white hover:bg-slate-900' => $key === 'hadir',
                                    'border-slate-900 bg-amber-400 text-slate-900 hover:bg-slate-900 hover:text-white' => $key === 'izin',
                                    'border-slate-900 bg-blue-700 text-white hover:bg-slate-900' => $key === 'sakit',
                                    'border-slate-900 bg-red-600 text-white hover:bg-slate-900' => $key === 'alpha',
                                ])
                            >
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm font-sans border-collapse">
                        <thead>
                            <tr class="border-b-2 border-slate-900 bg-slate-50">
                                <th class="text-left px-5 py-3 text-[10px] font-mono font-bold text-slate-600 uppercase tracking-widest w-8 border-r-2 border-slate-900">#</th>
                                <th class="text-left px-5 py-3 text-[10px] font-mono font-bold text-slate-600 uppercase tracking-widest border-r-2 border-slate-900">NAMA OPERATOR / SISWA</th>
                                <th class="text-left px-4 py-3 text-[10px] font-mono font-bold text-slate-600 uppercase tracking-widest border-r-2 border-slate-900">ID KODE NIS</th>
                                <th class="text-center px-4 py-3 text-[10px] font-mono font-bold text-slate-600 uppercase tracking-widest border-r-2 border-slate-900">LAMPU INDIKATOR STATUS</th>
                                <th class="text-left px-4 py-3 text-[10px] font-mono font-bold text-slate-600 uppercase tracking-widest">LOG CATATAN KHUSUS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-slate-200 bg-white">
                            @foreach($rows as $i => $row)
                                <tr class="hover:bg-slate-50 transition border-b border-slate-200">
                                    <td class="px-5 py-3 text-slate-400 text-xs font-mono font-bold border-r-2 border-slate-900">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="px-5 py-4 font-bold text-slate-900 uppercase tracking-wide border-r-2 border-slate-900">
                                        {{ $row['name'] }}
                                    </td>
                                    <td class="px-4 py-3 text-blue-700 bg-blue-50/50 text-xs font-mono font-bold border-r-2 border-slate-900">{{ $row['nis'] }}</td>
                                    <td class="px-4 py-3 border-r-2 border-slate-900 bg-slate-100">
                                        {{-- Status Tactile Controls --}}
                                        <div class="flex justify-center gap-2">
                                            @foreach(\App\Models\Attendance::statusOptions() as $key => $label)
                                                <label @class([
                                                    'flex items-center justify-center px-3 py-1.5 rounded-sm text-[10px] uppercase font-mono font-bold tracking-widest cursor-pointer border-2 transition select-none active:translate-y-[2px]',
                                                    'border-slate-900 bg-emerald-500 text-white shadow-[2px_2px_0_0_#0f172a]' => $key === 'hadir' && $rows[$i]['status'] === $key,
                                                    'border-slate-900 bg-amber-400 text-slate-900 shadow-[2px_2px_0_0_#0f172a]' => $key === 'izin' && $rows[$i]['status'] === $key,
                                                    'border-slate-900 bg-blue-700 text-white shadow-[2px_2px_0_0_#0f172a]' => $key === 'sakit' && $rows[$i]['status'] === $key,
                                                    'border-slate-900 bg-red-600 text-white shadow-[2px_2px_0_0_#0f172a]' => $key === 'alpha' && $rows[$i]['status'] === $key,
                                                    'border-slate-300 bg-white text-slate-400 hover:border-slate-500 hover:text-slate-600' => $rows[$i]['status'] !== $key,
                                                ])>
                                                    <input
                                                        type="radio"
                                                        name="status_{{ $row['student_id'] }}"
                                                        value="{{ $key }}"
                                                        wire:model="rows.{{ $i }}.status"
                                                        class="hidden"
                                                    />
                                                    {{ $label }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <input
                                            type="text"
                                            wire:model.blur="rows.{{ $i }}.notes"
                                            placeholder="[ MSG... ]"
                                            class="w-full rounded-sm border-2 border-slate-300 bg-transparent px-3 py-1.5 text-xs font-mono uppercase text-slate-900 placeholder-slate-300 focus:border-blue-700 focus:bg-blue-50 transition outline-none"
                                        />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Footer / Save --}}
                <div class="flex items-center justify-between px-5 py-4 border-t-2 border-slate-900 bg-slate-100">
                    <div class="text-[10px] font-mono tracking-widest text-slate-500 uppercase">
                        > LOG_OPID: <span class="font-bold text-slate-900 px-1 bg-white border border-slate-300">{{ auth()->user()->name }}</span>
                    </div>
                    <button
                        wire:click="saveAttendance"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center gap-2 px-6 py-2 rounded-sm border-2 border-slate-900 bg-blue-700 hover:bg-slate-900 text-white text-[12px] font-mono font-bold uppercase tracking-widest transition shadow-[4px_4px_0_0_#0f172a] disabled:opacity-50 active:translate-y-[2px] active:shadow-none"
                    >
                        <span wire:loading.remove wire:target="saveAttendance" class="flex items-center gap-2">
                            <x-filament::icon icon="heroicon-s-check" class="w-4 h-4" />
                            [ COMMIT DATA ]
                        </span>
                        <span wire:loading wire:target="saveAttendance" class="flex items-center gap-2">
                            <div class="w-2 h-4 bg-amber-400 animate-[ping_1.5s_linear_infinite]"></div>
                            [ PROCESSING... ]
                        </span>
                    </button>
                </div>
            </div>

        @elseif($classroom_id && !count($rows))
            <div class="rounded-md border-2 border-dashed border-red-600 bg-red-50 p-12 text-center mt-4">
                <div class="text-red-700 text-sm font-mono font-bold uppercase tracking-widest">[ERR] ZERO ACTIVE ENTITIES REGISTERED IN DB.</div>
            </div>

        @else
            <div class="rounded-md border-2 border-dashed border-slate-400 bg-slate-50 p-12 text-center space-y-3 mt-4">
                <div class="w-12 h-12 border-2 border-slate-400 text-slate-400 rounded-sm flex items-center justify-center mx-auto mb-2">
                    <x-filament::icon icon="heroicon-o-funnel" class="w-6 h-6 " />
                </div>
                <div class="text-slate-600 text-[10px] font-mono font-bold uppercase tracking-widest">> AWAITING PARAMETERS: NO_CLASS_SUPPLIED.</div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
