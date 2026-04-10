<?php

namespace App\Filament\Pages;

use App\Models\Classroom;
use App\Models\LessonSchedule;
use App\Models\SchedulingConfig;
use App\Models\Subject;
use App\Models\User;
use App\Services\Scheduling\SchedulingService;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;

class ScheduleBuilderPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = Heroicon::OutlinedCalendarDays;
    protected static string | \UnitEnum | null $navigationGroup = 'Jadwal';
    protected static ?string $navigationLabel = 'Builder Jadwal';
    protected static ?string $title = 'Notion-style Schedule';
    protected static ?int $navigationSort = 2;
    protected string $view = 'filament.pages.schedule-builder-page';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyPermission(['manage_schedule_builder', 'view_any_lesson_schedule']) ||
               auth()->user()->hasRole('Super Admin');
    }

    public ?string $classroom_id = null;
    public string $searchQuery = '';
    
    public array $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    public array $schedules = [];

    public ?int $editingId = null;
    public ?string $teacher_id = null;

    public function mount()
    {
        // Loaded dynamically via getSubjectsProperty
    }

    public function updatedClassroomId()
    {
        $this->loadSchedules();
    }

    public function loadSchedules()
    {
        if (!$this->classroom_id) {
            $this->schedules = [];
            return;
        }

        $records = LessonSchedule::with(['subject', 'teacher'])
            ->where('classroom_id', $this->classroom_id)
            ->orderBy('sort_order')
            ->get();

        $grouped = [];
        foreach ($this->days as $day) {
            $grouped[$day] = [];
        }

        /** @var \App\Models\LessonSchedule $rec */
        foreach ($records as $rec) {
            if (isset($grouped[$rec->day_name])) {
                $grouped[$rec->day_name][] = $rec->toArray();
            }
        }

        $this->schedules = $grouped;
    }

    #[On('addSubject')]
    public function addSubject($subjectId, $dayName)
    {
        if (!$this->classroom_id) {
            Notification::make()->title('Pilih kelas terlebih dahulu!')->warning()->send();
            return;
        }

        try {
            $service = app(SchedulingService::class);
            $config = $service->resolveActiveConfig();
            $service->addLesson(
                (int) $this->classroom_id,
                (int) $subjectId,
                $dayName,
                $config,
                $service->randomColor()
            );
            $this->loadSchedules();
        } catch (\RuntimeException $e) {
            Notification::make()->title($e->getMessage())->warning()->send();
        } catch (\Throwable $e) {
            Log::error('ScheduleBuilder addSubject error: ' . $e->getMessage());
            Notification::make()->title('Tidak ada konfigurasi jadwal aktif. Buat konfigurasi terlebih dahulu.')->danger()->send();
        }
    }

    #[On('updateOrder')]
    public function updateOrder($dayName, $orderedIds)
    {
        app(SchedulingService::class)->reorder($dayName, $orderedIds);
        $this->loadSchedules();
    }

    #[On('removeSchedule')]
    public function removeSchedule($id)
    {
        app(SchedulingService::class)->removeLesson((int) $id);
        $this->loadSchedules();
        Notification::make()->title('Dihapus dari jadwal')->success()->send();
    }

    public function openEditModal($id)
    {
        $schedule = LessonSchedule::find($id);
        if ($schedule) {
            $this->editingId = $schedule->id;
            $this->teacher_id = $schedule->teacher_id;
            $this->dispatch('open-modal', id: 'edit-schedule-modal');
        }
    }

    public function saveEdit()
    {
        if ($this->editingId) {
            $schedule = LessonSchedule::findOrFail($this->editingId);
            try {
                if ($this->teacher_id) {
                    $teacher = User::findOrFail($this->teacher_id);
                    app(SchedulingService::class)->assignTeacher($schedule, $teacher);
                } else {
                    $schedule->update(['teacher_id' => null]);
                }
            } catch (\RuntimeException $e) {
                Notification::make()->title($e->getMessage())->warning()->send();
                return;
            }
            $this->loadSchedules();
            $this->dispatch('close-modal', id: 'edit-schedule-modal');
            Notification::make()->title('Pengajar berhasil ditugaskan!')->success()->send();
        }
    }

    protected function getRandomColor(): string
    {
        return app(SchedulingService::class)->randomColor();
    }

    public function getTeachersProperty()
    {
        return User::role('Guru')->pluck('name', 'id')->toArray();
    }

    public function getClassroomsProperty()
    {
        return Classroom::where('is_active', true)->pluck('name', 'id')->toArray();
    }

    public function getSubjectsProperty()
    {
        $query = Subject::where('is_active', true);
        
        if (!empty($this->searchQuery)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->searchQuery . '%')
                  ->orWhere('code', 'like', '%' . $this->searchQuery . '%');
            });
        }
        
        return $query->get()->toArray();
    }
}
