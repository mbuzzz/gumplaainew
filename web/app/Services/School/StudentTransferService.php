<?php

namespace App\Services\School;

use App\Enums\StudentStatus;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\StudentClassroom;
use Illuminate\Support\Facades\DB;

class StudentTransferService
{
    /**
     * Transfer a student OUT of the school.
     */
    public function transferOut(Student $student, ?string $reason = null): void
    {
        DB::transaction(function () use ($student, $reason) {
            // Close all active placements
            StudentClassroom::where('student_id', $student->id)
                ->where('status', 'aktif')
                ->update([
                    'status' => 'keluar',
                    'notes' => $reason,
                ]);

            $student->update(['status' => StudentStatus::MutasiKeluar]);
        });
    }

    /**
     * Enroll a new transfer-IN student.
     */
    public function transferIn(
        array $studentData,
        string $classroomId,
        ?string $previousSchool = null,
        ?string $reason = null
    ): Student {
        return DB::transaction(function () use ($studentData, $classroomId, $previousSchool, $reason) {
            $classroom = Classroom::findOrFail($classroomId);

            $student = Student::create(array_merge($studentData, [
                'status' => StudentStatus::MutasiMasuk,
                'entry_year' => now()->year,
            ]));

            StudentClassroom::create([
                'student_id' => $student->id,
                'classroom_id' => $classroom->id,
                'academic_year_id' => $classroom->academic_year_id,
                'status' => 'aktif',
                'enrolled_at' => now(),
                'notes' => "Mutasi masuk. Asal: {$previousSchool}. {$reason}",
            ]);

            // Mark as active student after placement
            $student->update(['status' => StudentStatus::Aktif]);

            return $student;
        });
    }
}
