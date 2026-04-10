<x-filament-panels::page>
    <div class="space-y-5">

        {{-- ── Command Header ──────────────────────────────────────── --}}
        <div class="border-2 border-slate-900 bg-slate-900 px-5 py-3 flex items-center justify-between shadow-[4px_4px_0_0_#1d4ed8]">
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-amber-400 rounded-none animate-pulse"></div>
                <span class="text-[11px] font-mono font-bold text-amber-400 uppercase tracking-[0.3em]">&gt; MODUL: MUTASI SISWA</span>
            </div>
            <span class="text-[10px] font-mono text-slate-400 tracking-widest uppercase">// STUDENT_TRANSFER_MODULE v1.0</span>
        </div>

        {{-- ── Transfer Form Panel ──────────────────────────────────── --}}
        <div class="border-2 border-slate-900 bg-white shadow-[4px_4px_0_0_#0f172a]">

            {{-- Panel Header --}}
            <div class="border-b-2 border-slate-900 bg-slate-50 px-5 py-3 flex items-center gap-2">
                <div class="w-1 h-4 bg-amber-400"></div>
                <span class="text-[10px] font-mono font-bold text-slate-600 uppercase tracking-widest">FORM PROSES MUTASI</span>
            </div>

            {{-- Filament Form --}}
            <form wire:submit.prevent="processTransfer" class="p-5 space-y-4">
                {{ $this->form }}

                {{-- Warning Note --}}
                <div class="border-l-4 border-l-amber-400 border border-amber-200 bg-amber-50 px-4 py-3 flex items-start gap-3 mt-2">
                    <span class="text-amber-600 font-mono text-[11px] font-bold uppercase tracking-widest shrink-0">[ ! ] PERINGATAN:</span>
                    <span class="text-amber-700 font-mono text-[10px] uppercase tracking-wider">
                        PROSES INI BERSIFAT PERMANEN &amp; AKAN TERCATAT DI AUDIT LOG. VERIFIKASI DATA SEBELUM COMMIT.
                    </span>
                </div>

                {{-- Footer / Submit --}}
                <div class="flex items-center justify-between border-t-2 border-slate-900 pt-4 mt-4">
                    <div class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">
                        &gt; LOG_OPERATOR: <span class="font-bold text-slate-700 px-1 bg-white border border-slate-300">{{ auth()->user()->name }}</span>
                    </div>
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center gap-2 px-6 py-2.5 border-2 border-slate-900 bg-blue-700 hover:bg-slate-900 text-white text-[11px] font-mono font-bold uppercase tracking-[0.2em] transition shadow-[4px_4px_0_0_#0f172a] active:translate-y-[2px] active:shadow-none disabled:opacity-50"
                    >
                        <span wire:loading.remove wire:target="processTransfer">
                            [ COMMIT TRANSFER ]
                        </span>
                        <span wire:loading wire:target="processTransfer" class="flex items-center gap-2">
                            <span class="w-2 h-3 bg-amber-400 animate-[ping_1.5s_linear_infinite]"></span>
                            [ PROCESSING... ]
                        </span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-filament-panels::page>
