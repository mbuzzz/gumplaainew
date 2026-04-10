<?php

namespace App\Repositories\Assessment;

use App\Models\AssessmentComponent;
use App\Models\AssessmentFormula;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

/**
 * Repository for student_grades table.
 * Keeps all raw SQL for grade reads/writes in one place.
 */
class GradeRepository
{
    /**
     * Upsert a component score for a student.
     */
    public function upsertComponentScore(
        int $studentId,
        int $semesterId,
        int $subjectId,
        int $classroomId,
        int $assessmentComponentId,
        float $score,
        ?int $recordedBy = null
    ): void {
        DB::table('student_grades')->updateOrInsert(
            [
                'student_id'              => $studentId,
                'semester_id'             => $semesterId,
                'subject_id'              => $subjectId,
                'classroom_id'            => $classroomId,
                'assessment_component_id' => $assessmentComponentId,
                'grade_type'              => 'component',
            ],
            [
                'score'       => $score,
                'recorded_by' => $recordedBy ?? auth()->id(),
                'updated_at'  => now(),
            ]
        );
    }

    /**
     * Get component scores for a student per subject/semester.
     * Returns [component_id => score].
     */
    public function getComponentScores(int $studentId, int $semesterId, int $subjectId): array
    {
        return DB::table('student_grades')
            ->where('student_id', $studentId)
            ->where('semester_id', $semesterId)
            ->where('subject_id', $subjectId)
            ->where('grade_type', 'component')
            ->pluck('score', 'assessment_component_id')
            ->toArray();
    }

    /**
     * Get final grade for a student per subject/semester.
     */
    public function getFinalGrade(int $studentId, int $semesterId, int $subjectId): ?object
    {
        return DB::table('student_grades')
            ->where('student_id', $studentId)
            ->where('semester_id', $semesterId)
            ->where('subject_id', $subjectId)
            ->where('grade_type', 'final')
            ->first();
    }

    /**
     * Get all final grades for a classroom/semester (for grade recap).
     */
    public function getClassroomFinalGrades(int $classroomId, int $semesterId): Collection
    {
        return DB::table('student_grades as sg')
            ->join('students as s', 'sg.student_id', '=', 's.id')
            ->join('subjects as sub', 'sg.subject_id', '=', 'sub.id')
            ->where('sg.classroom_id', $classroomId)
            ->where('sg.semester_id', $semesterId)
            ->where('sg.grade_type', 'final')
            ->select('sg.*', 's.name as student_name', 's.nis', 'sub.name as subject_name')
            ->orderBy('s.name')
            ->get();
    }

    /**
     * Get grade summary for a student (all subjects in a semester).
     */
    public function getStudentGradeSummary(int $studentId, int $semesterId): Collection
    {
        return DB::table('student_grades as sg')
            ->join('subjects as sub', 'sg.subject_id', '=', 'sub.id')
            ->where('sg.student_id', $studentId)
            ->where('sg.semester_id', $semesterId)
            ->where('sg.grade_type', 'final')
            ->select('sg.subject_id', 'sub.name as subject_name', 'sg.score', 'sg.letter_grade', 'sg.predikat')
            ->orderBy('sub.name')
            ->get();
    }
}
