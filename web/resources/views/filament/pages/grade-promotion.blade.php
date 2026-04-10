@php
    use App\Models\AcademicYear;
    use App\Models\Classroom;
@endphp

<x-filament-panels::page>
    <div class="space-y-5">

        {{-- ── Command Header ──────────────────────────────────────── --}}
        <div class="border-2 border-slate-900 bg-slate-900 px-5 py-3 flex items-center justify-between shadow-[4px_4px_0_0_#1d4ed8]">
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-amber-400 rounded-none animate-pulse"></div>
                <span class="text-[11px] font-mono font-bold text-amber-400 uppercase tracking-[0.3em]">&gt; MODUL: KENAIKAN KELAS</span>
            </div>
            <span class="text-[10px] font-mono text-slate-400 tracking-widest uppercase">// GRADE_PROMOTION_MODULE v1.0</span>
        </div>

        {{-- ── Filter Control Panel ─────────────────────────────────── --}}
        <div class="border-2 border-slate-900 bg-white shadow-[4px_4px_0_0_#0f172a]">
            {{-- Panel Header --}}
            <div class="border-b-2 border-slate-900 bg-slate-50 px-5 py-3 flex items-center gap-2">
                <div class="w-1 h-4 bg-blue-700"></div>
                <span class="text-[10px] font-mono font-bold text-slate-600 uppercase tracking-widest">FILTER PARAMETER</span>
            </div>

            {{-- Filters Grid --}}
            <div class="p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">

                {{-- Tahun Ajaran Asal --}}
                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-mono font-bold text-slate-500 uppercase tracking-widest">
                        &gt; TAHUN ASAL
                    </label>
                    <select
                        wire:model.live="source_academic_year_id"
                        class="w-full rounded-none border-2 border-slate-900 bg-slate-50 text-slate-900 px-3 py-2.5 text-xs font-mono font-bold tracking-tight focus:bg-white focus:border-blue-700 focus:outline-none transition appearance-none"
                    >
                        <option value="">— PILIH —</option>
                        @foreach(AcademicYear::all() as $ay)
                            <option value="{{ $ay->id }}">{{ $ay->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Kelas Asal --}}
                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-mono font-bold text-slate-500 uppercase tracking-widest">
                        &gt; KELAS ASAL
                    </label>
                    <select
                        wire:model.live="source_classroom_id"
                        class="w-full rounded-none border-2 border-slate-900 bg-slate-50 text-slate-900 px-3 py-2.5 text-xs font-mono font-bold tracking-tight focus:bg-white focus:border-blue-700 focus:outline-none transition appearance-none disabled:opacity-40"
                        @disabled(!$source_academic_year_id)
                    >
                        <option value="">— PILIH —</option>
                        @if($source_academic_year_id)
                            @foreach(Classroom::where('academic_year_id', $source_academic_year_id)->get() as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>

                {{-- Tahun Ajaran Tujuan --}}
                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-mono font-bold text-slate-500 uppercase tracking-widest">
                        &gt; TAHUN TUJUAN
                    </label>
                    <select
                        wire:model.live="target_academic_year_id"
                        class="w-full rounded-none border-2 border-slate-900 bg-slate-50 text-slate-900 px-3 py-2.5 text-xs font-mono font-bold tracking-tight focus:bg-white focus:border-blue-700 focus:outline-none transition appearance-none"
                    >
                        <option value="">— PILIH —</option>
                        @foreach(AcademicYear::all() as $ay)
                            <option value="{{ $ay->id }}">{{ $ay->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Kelas Tujuan --}}
                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-mono font-bold text-slate-500 uppercase tracking-widest">
                        &gt; KELAS TUJUAN <span class="text-slate-400">(opt)</span>
                    </label>
                    <select
                        wire:model.live="target_classroom_id"
                        class="w-full rounded-none border-2 border-slate-900 bg-slate-50 text-slate-900 px-3 py-2.5 text-xs font-mono font-bold tracking-tight focus:bg-white focus:border-blue-700 focus:outline-none transition appearance-none disabled:opacity-40"
                        @disabled(!$target_academic_year_id)
                    >
                        <option value="">— OPSIONAL —</option>
                        @if($target_academic_year_id)
                            @foreach(Classroom::where('academic_year_id', $target_academic_year_id)->get() as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>

                {{-- Aksi --}}
                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-mono font-bold text-slate-500 uppercase tracking-widest">
                        &gt; TIPE AKSI
                    </label>
                    <select
                        wire:model.live="action"
                        class="w-full rounded-none border-2 border-slate-900 bg-slate-50 text-slate-900 px-3 py-2.5 text-xs font-mono font-bold tracking-tight focus:bg-white focus:border-blue-700 focus:outline-none transition appearance-none"
                    >
                        <option value="naik">↑ NAIK KELAS</option>
                        <option value="tinggal">⊘ TINGGAL KELAS</option>
                        <option value="lulus">✓ LULUS</option>
                        <option value="mutasi">⇌ MUTASI KELUAR</option>
                    </select>
                </div>
            </div>

            {{-- Action Mode Indicator --}}
            <div class="border-t border-slate-200 px-5 py-2.5 bg-slate-50 flex items-center gap-3">
                <span class="text-[10px] font-mono text-slate-500 uppercase tracking-widest">&gt; MODE AKTIF:</span>
                @php $actionColors = ['naik' => 'bg-blue-700 text-white border-blue-900', 'tinggal' => 'bg-amber-400 text-slate-900 border-amber-600', 'lulus' => 'bg-emerald-500 text-white border-emerald-700', 'mutasi' => 'bg-red-600 text-white border-red-800']; @endphp
                <span class="px-3 py-1 text-[10px] font-mono font-bold uppercase tracking-widest border-2 {{ $actionColors[$action] ?? 'bg-slate-200 text-slate-700 border-slate-400' }}">
                    {{ strtoupper(match($action) { 'naik' => '↑ NAIK KELAS', 'tinggal' => '⊘ TINGGAL KELAS', 'lulus' => '✓ LULUS', 'mutasi' => '⇌ MUTASI KELUAR', default => $action }) }}
                </span>
            </div>
        </div>

        {{-- ── Student Data Table ───────────────────────────────────── --}}
        @if($source_classroom_id)
            <div class="border-2 border-slate-900 bg-white shadow-[4px_4px_0_0_#0f172a]">
                {{-- Table Panel Header --}}
                <div class="border-b-2 border-slate-900 bg-slate-50 px-5 py-3 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-1 h-4 bg-emerald-500"></div>
                        <span class="text-[10px] font-mono font-bold text-slate-600 uppercase tracking-widest">DATA ENTITAS SISWA</span>
                    </div>
                    <span class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">// PILIH DENGAN CHECKBOX</span>
                </div>

                {{-- Filament Table --}}
                <div>
                    {{ $this->table }}
                </div>
            </div>

            {{-- ── Execute Action Button ────────────────────────────── --}}
            <div class="flex items-center justify-between border-2 border-slate-900 bg-slate-900 px-5 py-4 shadow-[4px_4px_0_0_#dc2626]">
                <div class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">
                    &gt; LOG_OPERATOR: <span class="font-bold text-amber-400 px-1">{{ auth()->user()->name }}</span>
                </div>
                <button
                    wire:click="processPromotion"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center gap-2 px-6 py-2.5 border-2 border-blue-400 bg-blue-700 hover:bg-white hover:text-slate-900 text-white text-[11px] font-mono font-bold uppercase tracking-[0.2em] transition shadow-[3px_3px_0_0_#1d4ed8] active:translate-y-[2px] active:shadow-none disabled:opacity-50"
                >
                    <span wire:loading.remove wire:target="processPromotion">
                        [ COMMIT: PROSES KENAIKAN ]
                    </span>
                    <span wire:loading wire:target="processPromotion" class="flex items-center gap-2">
                        <span class="w-2 h-3 bg-amber-400 animate-[ping_1.5s_linear_infinite]"></span>
                        [ PROCESSING... ]
                    </span>
                </button>
            </div>

        @else
            {{-- ── Awaiting Parameter State ─────────────────────────── --}}
            <div class="border-2 border-dashed border-slate-400 bg-slate-50 p-16 text-center space-y-4">
                <div class="mx-auto w-14 h-14 border-2 border-slate-400 flex items-center justify-center bg-white">
                    <x-filament::icon icon="heroicon-o-arrow-up-circle" class="w-7 h-7 text-slate-400" />
                </div>
                <div class="space-y-1">
                    <div class="text-[11px] font-mono font-bold text-slate-600 uppercase tracking-[0.25em]">[ ! ] AWAITING PARAMETERS</div>
                    <div class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">NO_CLASS_SUPPLIED — PILIH TAHUN AJARAN &amp; KELAS ASAL</div>
                </div>
            </div>
        @endif

    </div>
</x-filament-panels::page>
