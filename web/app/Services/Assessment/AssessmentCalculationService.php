<?php

namespace App\Services\Assessment;

use App\Models\AcademicYear;
use App\Models\AssessmentComponent;
use App\Models\AssessmentFormula;
use App\Models\CurriculumVersion;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentClassroom;
use Illuminate\Support\Facades\DB;

/**
 * Core engine for calculating student grades.
 * Reads the active formula & components from the curriculum version
 * and writes results to student_grades.
 */
class AssessmentCalculationService
{
    public function __construct(private FormulaPreviewService $previewService) {}

    /**
     * Calculate & persist final grades for all students in a classroom/semester.
     *
     * @param  int $classroomId
     * @param  int $semesterId
     * @param  int $subjectId
     * @return array ['calculated' => N, 'errors' => [...]]
     */
    public function calculateForClassroom(int $classroomId, int $semesterId, int $subjectId): array
    {
        $activeYear     = AcademicYear::where('is_active', true)->firstOrFail();
        $formula        = $this->resolveActiveFormula();
        $components     = $formula->components;
        $calculated     = 0;
        $errors         = [];

        $students = Student::whereHas('classrooms', fn ($q) =>
            $q->where('classroom_id', $classroomId)
              ->where('academic_year_id', $activeYear->id)
              ->where('status', 'aktif')
        )->get();

        DB::transaction(function () use ($students, $formula, $components, $semesterId, $subjectId, $classroomId, &$calculated, &$errors) {
            foreach ($students as $student) {
                try {
                    // Gather raw component scores from student_grades
                    $scores = $this->gatherComponentScores($student->id, $semesterId, $subjectId, $components);
                    $result = $this->previewService->preview($formula, $scores);

                    // Persist final grade
                    DB::table('student_grades')->updateOrInsert(
                        [
                            'student_id'   => $student->id,
                            'semester_id'  => $semesterId,
                            'subject_id'   => $subjectId,
                            'classroom_id' => $classroomId,
                            'grade_type'   => 'final',
                        ],
                        [
                            'score'        => $result['final_score'],
                            'letter_grade' => $result['letter_grade'],
                            'predikat'     => $result['predikat'],
                            'formula_id'   => $formula->id,
                            'calculated_at' => now(),
                            'updated_at'   => now(),
                        ]
                    );
                    $calculated++;
                } catch (\Throwable $e) {
                    $errors[] = "Siswa {$student->name}: " . $e->getMessage();
                }
            }
        });

        return compact('calculated', 'errors');
    }

    /**
     * Gather a student's raw component scores from student_grades table.
     * Returns [component_id => score].
     */
    public function gatherComponentScores(int $studentId, int $semesterId, int $subjectId, $components): array
    {
        $rows = DB::table('student_grades')
            ->where('student_id', $studentId)
            ->where('semester_id', $semesterId)
            ->where('subject_id', $subjectId)
            ->where('grade_type', 'component')
            ->pluck('score', 'assessment_component_id')
            ->toArray();

        return collect($components)->mapWithKeys(fn ($c) => [
            $c->id => $rows[$c->id] ?? null,
        ])->toArray();
    }

    private function resolveActiveFormula(): AssessmentFormula
    {
        $formula = AssessmentFormula::whereHas('curriculumVersion', fn ($q) =>
            $q->where('status', 'published')
        )->where('status', 'published')->with('components')->first();

        if (!$formula) {
            throw new \RuntimeException('Tidak ada formula penilaian yang aktif/terpublikasi.');
        }

        return $formula;
    }
}
