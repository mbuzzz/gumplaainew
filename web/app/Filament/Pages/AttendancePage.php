<?php

namespace App\Filament\Pages;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentClassroom;
use App\Services\Assessment\AttendanceService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Log;

class AttendancePage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon  = Heroicon::OutlinedClipboardDocumentList;
    protected static string|\UnitEnum|null   $navigationGroup = 'Kesiswaan';
    protected static ?string $navigationLabel = 'Input Absensi';
    protected static ?string $title           = 'Input Absensi Harian';
    protected static ?int    $navigationSort  = 4;
    protected string $view = 'filament.pages.attendance-page';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyPermission([
            'manage_attendance', 'view_any_attendance', 'input_attendance',
        ]) || auth()->user()->hasRole('Super Admin');
    }

    // ── Form State ────────────────────────────────────────────────
    public ?string $classroom_id     = null;
    public string  $date             = '';
    public bool    $attendanceSaved  = false;

    /** @var array [{student_id, name, nis, status, notes}] */
    public array $rows = [];

    // ── Computed getters ──────────────────────────────────────────
    public function getClassroomsProperty(): array
    {
        $user = auth()->user();

        // Wali Kelas hanya bisa akses kelasnya sendiri
        $query = Classroom::where('is_active', true)->with('homeroomTeacher');

        if ($user->hasRole('Wali Kelas') && !$user->hasRole('Super Admin')) {
            $query->where('homeroom_teacher_id', $user->id);
        }

        return $query->orderBy('name')->pluck('name', 'id')->toArray();
    }

    public function getActiveYearProperty(): ?AcademicYear
    {
        return AcademicYear::where('is_active', true)->first();
    }

    public function getActiveSemesterProperty(): ?Semester
    {
        return Semester::where('is_active', true)->first();
    }

    public function getClassroomNameProperty(): string
    {
        if (!$this->classroom_id) return '-';
        return Classroom::find($this->classroom_id)?->name ?? '-';
    }

    // ── Lifecycle ─────────────────────────────────────────────────
    public function mount(): void
    {
        $this->date = now()->toDateString();

        // Auto-select if wali kelas with one class
        $user = auth()->user();
        if ($user->hasRole('Wali Kelas') && $user->homeroomClassrooms->count() === 1) {
            $this->classroom_id = (string) $user->homeroomClassrooms->first()->id;
            $this->loadStudents();
        }
    }

    // ── Actions ───────────────────────────────────────────────────
    public function updatedClassroomId(): void
    {
        $this->loadStudents();
        $this->attendanceSaved = false;
    }

    public function updatedDate(): void
    {
        $this->loadStudents();
        $this->attendanceSaved = false;
    }

    public function loadStudents(): void
    {
        if (!$this->classroom_id) {
            $this->rows = [];
            return;
        }

        $activeYear     = $this->activeYear;
        $activeSemester = $this->activeSemester;

        if (!$activeYear || !$activeSemester) {
            Notification::make()->title('Tidak ada tahun ajaran/semester aktif!')->warning()->send();
            $this->rows = [];
            return;
        }

        // Get active students in this classroom
        $students = Student::whereHas('classrooms', fn ($q) =>
            $q->where('classroom_id', $this->classroom_id)
              ->where('academic_year_id', $activeYear->id)
              ->where('status', 'aktif')
        )->orderBy('name')->get();

        // Load existing attendance records for today
        $existing = Attendance::where('classroom_id', $this->classroom_id)
            ->where('date', $this->date)
            ->pluck('status', 'student_id');

        $this->rows = $students->map(fn ($student) => [
            'student_id' => $student->id,
            'name'       => $student->name,
            'nis'        => $student->nis,
            'status'     => $existing->get($student->id, 'hadir'),
            'notes'      => '',
        ])->values()->toArray();
    }

    public function setAllStatus(string $status): void
    {
        $this->rows = array_map(fn ($r) => [...$r, 'status' => $status], $this->rows);
    }

    public function saveAttendance(): void
    {
        if (!$this->classroom_id || empty($this->rows)) {
            Notification::make()->title('Pilih kelas dan pastikan ada siswa')->warning()->send();
            return;
        }

        $activeYear     = $this->activeYear;
        $activeSemester = $this->activeSemester;

        if (!$activeYear || !$activeSemester) {
            Notification::make()->title('Tidak ada tahun ajaran/semester aktif!')->danger()->send();
            return;
        }

        try {
            $service = app(AttendanceService::class);
            $count = $service->recordBulk(
                classroomId:    (int) $this->classroom_id,
                date:           $this->date,
                academicYearId: $activeYear->id,
                semesterId:     $activeSemester->id,
                records:        $this->rows,
                recordedBy:     auth()->id(),
            );

            $this->attendanceSaved = true;
            Notification::make()
                ->title("Absensi {$count} siswa berhasil disimpan!")
                ->success()->send();

        } catch (\Throwable $e) {
            Log::error('AttendancePage save error: ' . $e->getMessage());
            Notification::make()->title('Gagal menyimpan: ' . $e->getMessage())->danger()->send();
        }
    }
}
