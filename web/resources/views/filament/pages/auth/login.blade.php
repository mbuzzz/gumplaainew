<x-filament-panels::page.simple>
    {{-- ── Mecha Terminal Header ──────────────────────────────── --}}
    <div class="text-center mb-7 border-b-2 border-slate-900 pb-5">
        <div class="inline-flex items-center gap-2 mb-3">
            <div class="w-2 h-2 bg-emerald-500 animate-pulse"></div>
            <span class="text-[9px] font-mono tracking-[0.35em] text-slate-400 uppercase">SYSTEM ONLINE</span>
            <div class="w-2 h-2 bg-emerald-500 animate-pulse"></div>
        </div>
        <h1 class="text-4xl font-black uppercase tracking-[0.12em] text-slate-900">
            GUMPLA<span class="text-blue-700">OS</span>
        </h1>
        <div class="mt-2 flex items-center justify-center gap-2">
            <div class="h-px w-10 bg-slate-300"></div>
            <p class="text-[10px] tracking-[0.3em] text-slate-500 uppercase font-mono">
                [ SECURE TERMINAL ]
            </p>
            <div class="h-px w-10 bg-slate-300"></div>
        </div>
        <p class="text-[9px] font-mono text-slate-400 mt-1 tracking-widest">
            Gumpla School Management System
        </p>
    </div>

    {{-- ── Filament Form (rendered by Filament v5) ───────────── --}}
    {{ $this->content }}

    {{-- ── Footer ────────────────────────────────────────────── --}}
    <div class="mt-7 pt-4 border-t-2 border-dashed border-slate-300 text-center">
        <p class="text-[9px] tracking-[0.2em] text-slate-400 font-mono uppercase">
            SYS_VER: 1.0.0-MECHA &nbsp;//&nbsp; STATUS: ONLINE
        </p>
    </div>
</x-filament-panels::page.simple>
