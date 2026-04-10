<x-filament-panels::page>
    <div
        x-data="{
            scrollToBottom() {
                this.$nextTick(() => {
                    const el = document.getElementById('chat-messages');
                    if (el) el.scrollTop = el.scrollHeight;
                });
            }
        }"
        x-init="scrollToBottom()"
        @message-sent.window="scrollToBottom()"
        class="flex flex-col h-[calc(100vh-12rem)]"
    >
        {{-- ── Header Bar ──────────────────────────────────────────── --}}
        <div class="flex items-center justify-between px-5 py-3.5 rounded-md border-2 border-slate-900 bg-white dark:bg-gray-900 shadow-[4px_4px_0_0_#0f172a] mb-4 shrink-0 transition hover:translate-y-[1px] hover:translate-x-[1px] hover:shadow-[3px_3px_0_0_#0f172a]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-sm bg-slate-900 flex items-center justify-center border-2 border-blue-700">
                    <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-black uppercase tracking-widest text-slate-900 dark:text-white">AI Console</h2>
                    <div class="flex items-center gap-1.5 text-[10px] font-mono tracking-widest text-slate-500">
                        <span class="w-2 h-2 rounded-sm bg-emerald-500 inline-block animate-[pulse_1s_ease-in-out_infinite]"></span>
                        {{ strtoupper($this->aiInfo['provider']) }} // {{ $this->aiInfo['model'] }}
                    </div>
                </div>
            </div>
            <button
                wire:click="clearChat"
                class="text-[10px] font-bold tracking-widest text-slate-900 hover:text-white hover:bg-slate-900 border-2 border-slate-900 flex items-center gap-1.5 px-3 py-1.5 rounded-sm transition uppercase active:translate-y-[2px]"
            >
                <x-filament::icon icon="heroicon-o-arrow-path" class="w-3.5 h-3.5" />
                Flush RAM
            </button>
        </div>

        {{-- ── Chat Messages ────────────────────────────────────────── --}}
        <div
            id="chat-messages"
            class="flex-1 overflow-y-auto space-y-4 px-1 pb-4 scroll-smooth"
        >
            {{-- Welcome state --}}
            @if(empty($chatHistory))
                <div class="flex flex-col items-center justify-center h-full gap-5 text-center py-12">
                    <div class="w-16 h-16 rounded-sm bg-slate-900 border-2 border-blue-700 flex items-center justify-center">
                        <svg class="w-8 h-8 text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-base font-semibold text-gray-700 dark:text-gray-300">Halo, saya siap membantu!</p>
                        <p class="text-sm text-gray-400 mt-1 max-w-sm">Tanyakan seputar kurikulum, perangkat ajar, deskripsi raport, jadwal, atau apapun tentang sistem sekolah ini.</p>
                    </div>

                    {{-- Quick Prompts --}}
                    <div class="flex flex-wrap gap-2 justify-center max-w-lg mt-4">
                        @foreach($quickPrompts as $prompt)
                            <button
                                wire:click="useQuickPrompt(@js($prompt))"
                                class="px-4 py-2 rounded-sm border-2 border-slate-900 bg-white dark:bg-gray-800 text-xs font-mono font-bold text-slate-800 dark:text-gray-300 hover:bg-slate-900 hover:text-white transition text-left shadow-[2px_2px_0_0_#0f172a] active:translate-y-[2px] active:shadow-none"
                            >
                                > {{ $prompt }}
                            </button>
                        @endforeach
                    </div>
                </div>

            @else
                {{-- Messages --}}
                @foreach($chatHistory as $msg)
                    @if($msg['role'] === 'user')
                        {{-- User message --}}
                        <div class="flex justify-end mb-2">
                            <div class="max-w-[75%]">
                                <div class="bg-blue-700 border-2 border-slate-900 text-white px-4 py-3 rounded-sm shadow-[2px_2px_0_0_#0f172a] text-sm leading-relaxed font-sans">
                                    {{ $msg['content'] }}
                                </div>
                                <p class="text-right text-[10px] uppercase font-mono tracking-widest text-slate-500 mt-1 pr-1">{{ $msg['time'] }} // USER</p>
                            </div>
                        </div>

                    @elseif($msg['role'] === 'assistant')
                        {{-- AI message --}}
                        <div class="flex gap-3 items-start mb-2">
                            <div class="w-8 h-8 rounded-sm bg-slate-900 border-2 border-blue-700 flex items-center justify-center shrink-0 mt-0.5 shadow-[2px_2px_0_0_#0f172a]">
                                <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12"/>
                                </svg>
                            </div>
                            <div class="max-w-[80%]">
                                <div class="bg-white dark:bg-gray-900 border-2 border-slate-900 dark:border-gray-700 px-4 py-3 rounded-sm shadow-[2px_2px_0_0_#0f172a] text-sm text-slate-900 dark:text-gray-200 leading-relaxed font-mono overflow-auto prose prose-sm max-w-none">
                                    {!! nl2br(e($msg['content'])) !!}
                                </div>
                                <div class="flex items-center gap-2 mt-1 pl-1">
                                    <p class="text-[10px] font-mono tracking-widest text-slate-500 uppercase">{{ $msg['time'] }} // SYS_LOG</p>
                                    @if(!empty($msg['tokens']))
                                        <span class="text-[10px] font-mono tracking-widest text-slate-400 uppercase">· {{ $msg['tokens'] }} TKN</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                    @elseif($msg['role'] === 'error')
                        {{-- Error message --}}
                        <div class="flex gap-3 items-start mb-2">
                            <div class="w-8 h-8 rounded-sm bg-red-600 border-2 border-red-800 flex items-center justify-center shrink-0">
                                <x-filament::icon icon="heroicon-s-exclamation-triangle" class="w-4 h-4 text-white" />
                            </div>
                            <div class="bg-red-50 border-2 border-red-600 px-4 py-3 rounded-sm shadow-[2px_2px_0_0_#dc2626] font-mono text-xs uppercase tracking-wide font-bold text-red-700">
                                [ERR_FAIL]: {{ $msg['content'] }}
                            </div>
                        </div>
                    @endif
                @endforeach

                {{-- Loading indicator --}}
                @if($isLoading)
                    <div class="flex gap-3 items-start mb-2">
                        <div class="w-8 h-8 rounded-sm bg-slate-900 border-2 border-blue-700 flex items-center justify-center shadow-[2px_2px_0_0_#0f172a] shrink-0">
                            <div class="w-3 h-3 bg-amber-400 animate-[ping_1s_ease-out_infinite]"></div>
                        </div>
                        <div class="bg-slate-50 border-2 border-slate-900 px-4 py-3 rounded-sm shadow-[2px_2px_0_0_#0f172a]">
                            <div class="flex gap-1 items-center">
                                <div class="h-4 w-2 bg-blue-700 animate-[pulse_0.75s_infinite]"></div>
                                <div class="h-4 w-2 bg-slate-300 animate-[pulse_0.75s_infinite_100ms]"></div>
                                <div class="h-4 w-2 bg-slate-300 animate-[pulse_0.75s_infinite_200ms]"></div>
                            </div>
                        </div>
                    </div>
                    {{-- Trigger processAI after render --}}
                    <div wire:init="processAI"></div>
                @endif
            @endif
        </div>

        <div class="shrink-0 pt-3 border-t-2 border-slate-900 dark:border-gray-700 mt-2">
            {{-- Quick prompts (when chat has history) --}}
            @if(!empty($chatHistory) && !$isLoading)
                <div class="flex gap-2 mb-3 overflow-x-auto pb-1 scrollbar-hide">
                    <button wire:click="useQuickPrompt('Buatkan perangkat ajar untuk mata pelajaran yang saya ajarkan')"
                        class="shrink-0 px-3 py-1.5 rounded-sm border-2 border-slate-900 bg-white text-slate-900 text-[10px] uppercase font-mono tracking-widest font-bold hover:bg-slate-900 hover:text-white transition shadow-[2px_2px_0_0_#0f172a] active:translate-y-[2px] active:shadow-none">
                        > GEN_RKK
                    </button>
                    <button wire:click="useQuickPrompt('Buatkan deskripsi raport untuk siswa dengan nilai rata-rata baik')"
                        class="shrink-0 px-3 py-1.5 rounded-sm border-2 border-slate-900 bg-white text-slate-900 text-[10px] uppercase font-mono tracking-widest font-bold hover:bg-slate-900 hover:text-white transition shadow-[2px_2px_0_0_#0f172a] active:translate-y-[2px] active:shadow-none">
                        > GEN_RPRT
                    </button>
                    <button wire:click="useQuickPrompt('Analisis formula nilai yang aktif dan berikan saran perbaikan')"
                        class="shrink-0 px-3 py-1.5 rounded-sm border-2 border-slate-900 bg-white text-slate-900 text-[10px] uppercase font-mono tracking-widest font-bold hover:bg-slate-900 hover:text-white transition shadow-[2px_2px_0_0_#0f172a] active:translate-y-[2px] active:shadow-none">
                        > ANLYZ_NILAI
                    </button>
                </div>
            @endif

            {{-- Text input --}}
            <div class="flex gap-3 items-end">
                <div class="flex-1 relative">
                    <textarea
                        wire:model="message"
                        @keydown.enter.prevent="if (!$event.shiftKey) { $wire.sendMessage(); }"
                        placeholder="$ KETIK PERINTAH... (ENTER EKSEKUSI)"
                        rows="1"
                        x-data
                        x-ref="textarea"
                        @input="$el.style.height = 'auto'; $el.style.height = Math.min($el.scrollHeight, 140) + 'px'"
                        class="w-full resize-none rounded-sm border-2 border-slate-900 bg-slate-50 text-slate-900 font-mono font-bold text-sm focus:bg-white focus:outline-none transition leading-relaxed px-4 py-3"
                        style="min-height: 48px; max-height: 140px;"
                        :disabled="{{ $isLoading ? 'true' : 'false' }}"
                    ></textarea>
                </div>
                <button
                    wire:click="sendMessage"
                    @disabled($isLoading)
                    class="w-12 h-12 rounded-sm bg-blue-700 hover:bg-slate-900 text-white flex items-center justify-center border-2 border-slate-900 shadow-[2px_2px_0_0_#0f172a] transition disabled:opacity-50 shrink-0 active:translate-y-[2px] active:shadow-none"
                >
                    <x-filament::icon icon="heroicon-m-paper-airplane" class="w-5 h-5" />
                </button>
            </div>
            <p class="text-[10px] font-mono font-bold tracking-widest text-slate-400 mt-2 text-center uppercase">
                [PERHATIAN]: RAW AI DATA MODULE. VERIFIKASI SEBELUM DIPROSES.
            </p>
        </div>
    </div>
</x-filament-panels::page>
