<x-filament-panels::page>
    <div class="space-y-5">

        {{-- ── Command Header ──────────────────────────────────────── --}}
        <div class="border-2 border-slate-900 bg-slate-900 px-5 py-3 flex items-center justify-between shadow-[4px_4px_0_0_#1d4ed8]">
            <div class="flex items-center gap-3">
                <div class="w-2 h-2 bg-emerald-500 rounded-none animate-pulse"></div>
                <span class="text-[11px] font-mono font-bold text-emerald-400 uppercase tracking-[0.3em]">&gt; SYSTEM: SCHOOL_PROFILE_CONFIG</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-2 py-0.5 border border-emerald-500 bg-emerald-500/10 text-emerald-400 text-[10px] font-mono font-bold uppercase tracking-widest">● LIVE</span>
                <span class="text-[10px] font-mono text-slate-500 tracking-widest uppercase">// SCHOOL_PROFILE_MODULE v1.0</span>
            </div>
        </div>

        {{-- ── Profile Form Panel ───────────────────────────────────── --}}
        <div class="border-2 border-slate-900 bg-white shadow-[4px_4px_0_0_#0f172a]">

            {{-- Panel Header --}}
            <div class="border-b-2 border-slate-900 bg-slate-50 px-5 py-3 flex items-center gap-2">
                <div class="w-1 h-4 bg-blue-700"></div>
                <span class="text-[10px] font-mono font-bold text-slate-600 uppercase tracking-widest">KONFIGURASI IDENTITAS SEKOLAH</span>
            </div>

            {{-- Filament Form Content --}}
            <form wire:submit.prevent="save" class="p-5 space-y-4">
                {{ $this->form }}

                {{-- Permanent Change Warning --}}
                <div class="border-l-4 border-l-red-600 border border-red-200 bg-red-50 px-4 py-3 flex items-start gap-3 mt-2">
                    <span class="text-red-600 font-mono text-[11px] font-bold uppercase tracking-widest shrink-0">[ !! ] KAUTION:</span>
                    <span class="text-red-700 font-mono text-[10px] uppercase tracking-wider">
                        PERUBAHAN BERSIFAT PERMANEN — VERIFIKASI DATA PROFIL SEBELUM MELAKUKAN COMMIT CONFIG.
                    </span>
                </div>

                {{-- Footer / Save Button --}}
                <div class="flex items-center justify-between border-t-2 border-slate-900 pt-4 mt-4">
                    <div class="text-[10px] font-mono text-slate-400 uppercase tracking-widest">
                        &gt; LOG_OPERATOR: <span class="font-bold text-slate-700 px-1 bg-white border border-slate-300">{{ auth()->user()->name }}</span>
                    </div>
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center gap-2 px-6 py-2.5 border-2 border-slate-900 bg-blue-700 hover:bg-slate-900 text-white text-[11px] font-mono font-bold uppercase tracking-[0.2em] transition shadow-[4px_4px_0_0_#0f172a] active:translate-y-[2px] active:shadow-none disabled:opacity-50"
                    >
                        <span wire:loading.remove wire:target="save">
                            [ COMMIT CONFIG ]
                        </span>
                        <span wire:loading wire:target="save" class="flex items-center gap-2">
                            <span class="w-2 h-3 bg-amber-400 animate-[ping_1.5s_linear_infinite]"></span>
                            [ SAVING... ]
                        </span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-filament-panels::page>
