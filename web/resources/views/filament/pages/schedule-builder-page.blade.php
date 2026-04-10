<x-filament-panels::page>
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    @endpush

    <div class="flex flex-col gap-5 h-full">

        {{-- ═══ PAGE HEADER ════════════════════════════════════════════ --}}
        <x-ui.page-header
            title="Builder Jadwal Pelajaran"
            description="Seret mata pelajaran ke papan untuk mengatur jadwal kelas."
            icon="calendar-days"
            :breadcrumbs="[['label'=>'Jadwal'], ['label'=>'Builder']]"
        >
            <x-slot name="actions">
                <x-forms.select
                    name="classroom_id"
                    wire:model.live="classroom_id"
                    :options="$this->classrooms"
                    placeholder="— Pilih Kelas —"
                    class="min-w-52"
                />
            </x-slot>
        </x-ui.page-header>

        @if($classroom_id)
            {{-- ═══ BOARD AREA ═══════════════════════════════════════════ --}}
            <div
                class="flex flex-col lg:flex-row flex-1 lg:h-[calc(100vh-15rem)] gap-5 overflow-hidden"
                x-data="scheduleBuilder()"
            >
                {{-- ─── SIDEBAR: Subject Pool ─────────────────────────────── --}}
                <div class="w-full lg:w-72 xl:w-80 flex-shrink-0 flex flex-col ui-card overflow-hidden">

                    {{-- Sidebar Header --}}
                    <div class="px-4 py-3.5 border-b-2 border-slate-900 bg-slate-100 flex items-center justify-between gap-2 uppercase tracking-widest font-mono text-xs font-bold text-slate-900">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-amber-400 border border-slate-900 shadow-[2px_2px_0_0_#0f172a]"></span>
                            > DB_MAPEL
                        <x-badges.badge color="primary" size="sm" class="ml-auto">
                            {{ count($this->subjects) }}
                        </x-badges.badge>
                    </div>

                    {{-- Search --}}
                    <div class="px-3 py-3 border-b-2 border-slate-900 bg-slate-50">
                        <x-forms.search
                            name="searchQuery"
                            wire:model.live.debounce.300ms="searchQuery"
                            loading="searchQuery"
                            placeholder="Cari pelajaran…"
                        />
                    </div>

                    {{-- Draggable Subject List --}}
                    <div class="flex-1 overflow-y-auto p-3 space-y-2" id="subjectSourceList">
                        @forelse($this->subjects as $subject)
                            <div
                                class="subject-item group flex items-center gap-3 p-3 rounded-sm border-2 border-slate-900 bg-white cursor-grab hover:border-blue-700 hover:shadow-[4px_4px_0_0_#1d4ed8] hover:translate-y-[-2px] transition-all duration-100 active:shadow-none active:translate-y-[0]"
                                data-id="{{ $subject['id'] }}"
                            >
                                <div class="w-1.5 h-full bg-slate-300 dark:bg-slate-700 group-hover:bg-amber-400 shrink-0"></div>
                                <div class="flex-1 min-w-0">
                                    <div class="text-[10px] font-bold uppercase tracking-widest font-mono text-blue-700">> {{ $subject['code'] }}</div>
                                    <div class="text-xs font-semibold text-slate-900 uppercase truncate mt-0.5">{{ $subject['name'] }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 flex flex-col items-center gap-2 text-center">
                                <x-lucide-search-x class="w-8 h-8 text-gray-300 dark:text-gray-600" />
                                <p class="text-xs font-medium text-gray-400">Tidak ditemukan</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- ─── KANBAN BOARD ──────────────────────────────────────── --}}
                <div class="flex-1 overflow-x-auto overflow-y-hidden">
                    <div class="flex gap-4 pb-4 h-full" style="min-width: max-content;">

                        @foreach($this->days as $day)
                            @php $count = count($this->schedules[$day] ?? []); @endphp
                            <div class="w-72 flex flex-col flex-shrink-0 rounded-md border-2 border-slate-900 bg-slate-50 shadow-[4px_4px_0_0_#0f172a] overflow-hidden">

                                {{-- Column Header --}}
                                <div class="px-4 py-3 border-b-2 border-slate-900 bg-slate-200 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="flex items-center gap-1">
                                            <span class="w-1.5 h-4 bg-slate-900 border border-slate-400"></span>
                                        </div>
                                        <h3 class="text-sm font-mono font-bold uppercase tracking-widest text-slate-900">{{ $day }}</h3>
                                    </div>
                                    <div class="text-[10px] bg-white border-2 border-slate-900 font-mono font-bold px-2 py-0.5 shadow-[2px_2px_0_0_#0f172a]">
                                        {{ str_pad($count, 2, '0', STR_PAD_LEFT) }} SESI
                                    </div>
                                </div>

                                {{-- Sortable Column --}}
                                <div
                                    class="flex-1 overflow-y-auto p-3 space-y-3 kanban-column min-h-[12rem]"
                                    data-day="{{ $day }}"
                                >
                                    @if(empty($this->schedules[$day]))
                                        <div class="flex-1 flex items-center justify-center h-32 pointer-events-none">
                                            <div class="w-full rounded-sm border-2 border-dashed border-slate-400 bg-slate-100 flex flex-col items-center justify-center py-6 gap-1.5">
                                                <span class="font-mono text-[10px] uppercase font-bold tracking-widest text-slate-400">> DROP ZONE</span>
                                            </div>
                                        </div>
                                    @else
                                        @foreach($this->schedules[$day] as $schedule)
                                            @php
                                                $color = $schedule['color'] ?? 'gray';
                                                $cardPalette = [
                                                    'blue'   => ['bg' => 'bg-blue-50', 'border' => 'border-l-blue-700', 'badge' => 'blue'],
                                                    'green'  => ['bg' => 'bg-emerald-50','border' => 'border-l-emerald-500', 'badge' => 'green'],
                                                    'yellow' => ['bg' => 'bg-amber-50','border'=> 'border-l-amber-400', 'badge' => 'yellow'],
                                                    'red'    => ['bg' => 'bg-red-50',   'border'=> 'border-l-red-600',    'badge' => 'red'],
                                                    'gray'   => ['bg' => 'bg-white',     'border'=> 'border-l-slate-900',   'badge' => 'gray'],
                                                ];
                                                $cp = $cardPalette[$color] ?? $cardPalette['gray'];
                                            @endphp

                                            <div
                                                class="schedule-item group relative {{ $cp['bg'] }} border-2 border-slate-900 border-l-8 {{ $cp['border'] }} rounded-sm shadow-[2px_2px_0_0_#0f172a] hover:shadow-[4px_4px_0_0_#0f172a] hover:-translate-y-[1px] hover:-translate-x-[1px] transition-all duration-100 cursor-grab overflow-hidden active:shadow-none active:translate-y-0 active:translate-x-0"
                                                data-id="{{ $schedule['id'] }}"
                                            >
                                                {{-- Action Buttons (hover reveal) --}}
                                                <div class="absolute top-2 right-2 z-10 flex gap-1 opacity-0 group-hover:opacity-100 transition-all duration-100">
                                                    <button
                                                        wire:click="openEditModal({{ $schedule['id'] }})"
                                                        type="button"
                                                        class="border-2 border-slate-900 bg-white hover:bg-slate-900 hover:text-white text-slate-900 h-7 w-7 flex items-center justify-center p-0 rounded-sm shadow-[1px_1px_0_0_#0f172a] active:shadow-none active:translate-y-[1px]"
                                                        title="Edit pengajar"
                                                    >
                                                        <x-lucide-pencil class="w-3.5 h-3.5" />
                                                    </button>
                                                    <button
                                                        wire:click="removeSchedule({{ $schedule['id'] }})"
                                                        type="button"
                                                        class="border-2 border-slate-900 bg-red-600 hover:bg-slate-900 hover:text-red-500 text-white h-7 w-7 flex items-center justify-center p-0 rounded-sm shadow-[1px_1px_0_0_#0f172a] active:shadow-none active:translate-y-[1px]"
                                                        title="Hapus"
                                                    >
                                                        <x-lucide-trash-2 class="w-3.5 h-3.5" />
                                                    </button>
                                                </div>

                                                <div class="p-3">
                                                    {{-- Subject Code Badge --}}
                                                    <div class="inline-block bg-slate-900 text-white font-mono font-bold tracking-widest uppercase text-[9px] px-2 py-0.5 mb-2 shadow-[2px_2px_0_0_#CBD5E1]">
                                                        {{ $schedule['subject']['code'] }}
                                                    </div>

                                                    {{-- Subject Name --}}
                                                    <h4 class="text-xs font-bold text-slate-900 uppercase leading-snug mb-3 pr-16 truncate">
                                                        {{ $schedule['subject']['name'] }}
                                                    </h4>

                                                    {{-- Teacher Row --}}
                                                    <div class="flex items-center gap-2 pt-2 border-t-2 border-dashed border-slate-300">
                                                        @if($schedule['teacher'])
                                                            <div class="font-mono text-[10px] font-bold tracking-widest text-slate-500 uppercase flex items-center gap-1.5 truncate">
                                                                <span class="w-1.5 h-1.5 bg-blue-700"></span> // {{ Str::words($schedule['teacher']['name'], 2, '') }}
                                                            </div>
                                                        @else
                                                            <div class="w-5 h-5 border-2 border-slate-400 flex items-center justify-center shrink-0">
                                                                <span class="w-1.5 h-1.5 bg-slate-400 animate-pulse"></span>
                                                            </div>
                                                            <button
                                                                wire:click="openEditModal({{ $schedule['id'] }})"
                                                                class="text-[10px] text-red-600 font-mono font-bold uppercase tracking-widest hover:bg-red-600 hover:text-white px-1 transition"
                                                            >
                                                                > SET_GURU
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

        @else
            {{-- ═══ EMPTY (no class selected) ═══════════════════════════ --}}
            <x-ui.empty-state
                icon="calendar-off"
                title="Belum ada kelas dipilih"
                description="Pilih kelas terlebih dahulu dari dropdown di atas untuk menampilkan dan mengatur papan jadwal pelajaran."
            />
        @endif
    </div>

    {{-- ═══ EDIT TEACHER MODAL ═══════════════════════════════════════════ --}}
    <x-filament::modal id="edit-schedule-modal" width="md" alignment="center">
        <x-slot name="heading">
            <div class="flex items-center gap-2.5 font-mono uppercase tracking-widest font-bold">
                <div class="p-1 border-2 border-slate-900 bg-amber-400">
                    <x-lucide-user-pen class="w-4 h-4 text-slate-900" />
                </div>
                ASIGN_GURU
            </div>
        </x-slot>
        <x-slot name="description">Pilih guru yang akan mengajar sesi ini.</x-slot>

        <form wire:submit.prevent="saveEdit">
            <x-forms.select
                label="Guru Pengajar"
                name="teacher_id"
                wire:model="teacher_id"
                :options="$this->teachers"
                placeholder="— Belum Ditentukan —"
            />

            <div class="flex justify-end gap-3 mt-6">
                <x-buttons.button
                    variant="secondary"
                    x-on:click="$dispatch('close-modal', { id: 'edit-schedule-modal' })"
                    type="button"
                    icon="x"
                >
                    Batal
                </x-buttons.button>
                <x-buttons.button type="submit" variant="primary" icon="save">
                    Simpan
                </x-buttons.button>
            </div>
        </form>
    </x-filament::modal>

    {{-- ═══ ALPINE + SORTABLE SCRIPT ══════════════════════════════════════ --}}
    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('scheduleBuilder', () => ({
                init() {
                    this.$nextTick(() => this.boot());
                    // Re-init after Livewire updates
                    this.$wire.$hook('commit', () => this.$nextTick(() => this.boot()));
                },
                boot() {
                    // Source list — clone only, no put back
                    const src = document.getElementById('subjectSourceList');
                    if (src) {
                        new Sortable(src, {
                            group:      { name: 'schedule', pull: 'clone', put: false },
                            sort:       false,
                            animation:  180,
                            ghostClass: 'sortable-ghost',
                            dragClass:  'sortable-drag',
                        });
                    }

                    // Day columns
                    document.querySelectorAll('.kanban-column').forEach(col => {
                        new Sortable(col, {
                            group:      'schedule',
                            animation:  180,
                            ghostClass: 'ghost-board',
                            dragClass:  'sortable-drag',
                            onAdd: (evt) => {
                                const day = evt.to.dataset.day;
                                if (evt.item.classList.contains('subject-item')) {
                                    const subjectId = evt.item.dataset.id;
                                    evt.item.remove();
                                    this.$wire.dispatch('addSubject', { subjectId, dayName: day });
                                } else {
                                    this.syncOrder(evt.to, day);
                                }
                            },
                            onUpdate: (evt) => {
                                this.syncOrder(evt.to, evt.to.dataset.day);
                            },
                        });
                    });
                },
                syncOrder(col, day) {
                    const ids = [...col.querySelectorAll('.schedule-item')].map(el => el.dataset.id);
                    this.$wire.dispatch('updateOrder', { dayName: day, orderedIds: ids });
                },
            }));
        });
    </script>
    @endpush
</x-filament-panels::page>
