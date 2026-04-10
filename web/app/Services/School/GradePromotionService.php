<?php

namespace App\Services\School;

use App\Enums\StudentStatus;
use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\StudentClassroom;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GradePromotionService
{
    /**
     * Valid promotion actions.
     */
    const ACTIONS = ['naik', 'tinggal', 'lulus', 'mutasi'];

    /**
     * Promote/retain/graduate/transfer a batch of students.
     *
     * @param array|Collection $studentIds
     * @param string $action  One of: naik, tinggal, lulus, mutasi
     * @param string $sourceClassroomId
     * @param string $targetAcademicYearId
     * @param string|null $targetClassroomId  Required for 'naik' and 'tinggal'
     * @return int  Number of students processed
     */
    public function process(
        array|Collection $studentIds,
        string $action,
        string $sourceClassroomId,
        string $targetAcademicYearId,
        ?string $targetClassroomId = null
    ): int {
        if (!in_array($action, self::ACTIONS)) {
            throw new \InvalidArgumentException("Aksi tidak valid: {$action}");
        }

        if (in_array($action, ['naik', 'tinggal']) && !$targetClassroomId) {
            throw new \InvalidArgumentException("Kelas tujuan wajib diisi untuk aksi '{$action}'.");
        }

        $targetAcademicYear = AcademicYear::findOrFail($targetAcademicYearId);
        $targetClassroom = $targetClassroomId ? Classroom::findOrFail($targetClassroomId) : null;

        $count = 0;

        DB::transaction(function () use (
            $studentIds, $action, $sourceClassroomId,
            $targetAcademicYear, $targetClassroom, &$count
        ) {
            foreach ($studentIds as $studentId) {
                /** @var Student|null $student */
                $student = Student::find($studentId);
                if (!$student instanceof Student) continue;

                $this->closeCurrentPlacement((int) $studentId, $sourceClassroomId, $action);
                $this->applyAction($student, $action, $targetAcademicYear, $targetClassroom);

                $count++;
            }
        });

        return $count;
    }

    /**
     * Mark the student's current placement as ended (use the action as new status).
     */
    private function closeCurrentPlacement(int $studentId, string $classroomId, string $action): void
    {
        StudentClassroom::where('student_id', $studentId)
            ->where('classroom_id', $classroomId)
            ->where('status', 'aktif')
            ->update(['status' => $action]);
    }

    /**
     * Apply the appropriate action to the student record and create new placement if needed.
     */
    private function applyAction(
        Student $student,
        string $action,
        AcademicYear $targetYear,
        ?Classroom $targetClassroom
    ): void {
        match ($action) {
            'naik' => $this->promoteStudent($student, $targetYear, $targetClassroom),
            'tinggal' => $this->retainStudent($student, $targetYear, $targetClassroom),
            'lulus' => $this->graduateStudent($student),
            'mutasi' => $this->transferOutStudent($student),
        };
    }

    private function promoteStudent(Student $student, AcademicYear $year, Classroom $classroom): void
    {
        StudentClassroom::create([
            'student_id' => $student->id,
            'classroom_id' => $classroom->id,
            'academic_year_id' => $year->id,
            'status' => 'aktif',
            'enrolled_at' => now(),
        ]);
        // Status stays 'aktif'
    }

    private function retainStudent(Student $student, AcademicYear $year, Classroom $classroom): void
    {
        StudentClassroom::create([
            'student_id' => $student->id,
            'classroom_id' => $classroom->id,
            'academic_year_id' => $year->id,
            'status' => 'aktif',
            'enrolled_at' => now(),
            'notes' => 'Tinggal kelas',
        ]);
        $student->update(['status' => StudentStatus::TinggalKelas]);
    }

    private function graduateStudent(Student $student): void
    {
        $student->update(['status' => StudentStatus::Alumni]);
    }

    private function transferOutStudent(Student $student): void
    {
        $student->update(['status' => StudentStatus::MutasiKeluar]);
    }
}
