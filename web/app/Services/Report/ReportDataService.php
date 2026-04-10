<?php

namespace App\Services\Report;

use App\Models\ReportTemplate;
use App\Models\ReportTemplateSection;
use App\Models\Student;
use App\Repositories\Assessment\GradeRepository;
use App\Services\Assessment\AttendanceService;
use App\Services\AI\AIAssistantService;
use App\Services\AI\AIFeatureContextBuilder;
use Illuminate\Support\Collection;

/**
 * Gathers all data needed to render a student's report card.
 * Works with the dynamic ReportTemplate (drag & drop sections).
 * Can optionally AI-generate descriptions for description-type sections.
 */
class ReportDataService
{
    public function __construct(
        private GradeRepository    $gradeRepo,
        private AttendanceService  $attendanceService,
        private AIAssistantService $aiService,
    ) {}

    /**
     * Build complete report data for a student.
     *
     * @return array Report data ready for PDF/blade rendering
     */
    public function buildStudentReport(
        Student $student,
        int $semesterId,
        int $classroomId,
        ReportTemplate $template,
        bool $generateAIDescriptions = false
    ): array {
        $grades     = $this->gradeRepo->getStudentGradeSummary($student->id, $semesterId);
        $attendance = $this->attendanceService->getSummary($student->id, $semesterId);

        $sections = $template->sections()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with('fields')
            ->get()
            ->map(fn ($section) => $this->buildSectionData(
                $section, $student, $semesterId, $grades, $attendance, $generateAIDescriptions
            ));

        return [
            'student'    => [
                'id'               => $student->id,
                'name'             => $student->name,
                'nis'              => $student->nis,
                'gender'           => $student->gender,
                'photo_url'        => $student->getFirstMediaUrl('photo') ?: null,
            ],
            'semester_id' => $semesterId,
            'classroom_id' => $classroomId,
            'grades'      => $grades,
            'attendance'  => $attendance,
            'sections'    => $sections,
            'template'    => [
                'id'   => $template->id,
                'name' => $template->name,
            ],
        ];
    }

    /**
     * Build data for a specific template section.
     */
    private function buildSectionData(
        ReportTemplateSection $section,
        Student $student,
        int $semesterId,
        Collection $grades,
        array $attendance,
        bool $generateAIDescriptions
    ): array {
        $data = [
            'id'           => $section->id,
            'name'         => $section->name,
            'section_type' => $section->section_type,
            'sort_order'   => $section->sort_order,
            'config'       => $section->config_json ?? [],
            'content'      => null,
        ];

        return match ($section->section_type) {
            'grades'       => [...$data, 'content' => $grades->toArray()],
            'attendance'   => [...$data, 'content' => $attendance],
            'description'  => [...$data, 'content' => $this->buildDescriptionContent(
                $section, $student, $semesterId, $grades, $attendance, $generateAIDescriptions
            )],
            'profile'      => [...$data, 'content' => [
                'name'   => $student->name,
                'nis'    => $student->nis,
                'gender' => $student->gender,
            ]],
            default => $data,
        };
    }

    /**
     * For description sections: optionally call AI to generate text
     * based on the format template set by Waka Kurikulum.
     */
    private function buildDescriptionContent(
        ReportTemplateSection $section,
        Student $student,
        int $semesterId,
        Collection $grades,
        array $attendance,
        bool $generateWithAI
    ): array {
        $config = $section->config_json ?? [];
        $format = $config['description_format'] ?? null;

        // Replace static variables in format string
        $staticVars = [
            '{student_name}' => $student->name,
            '{attendance_percentage}' => $attendance['percentage'] . '%',
            '{attendance_hadir}' => $attendance['hadir'],
            '{average_grade}' => $grades->avg('score') ? round($grades->avg('score'), 1) : '-',
        ];

        $baseText = $format ? str_replace(
            array_keys($staticVars),
            array_values($staticVars),
            $format
        ) : '';

        $aiGenerated = null;

        if ($generateWithAI && $this->aiService->isEnabled()) {
            $scores = $grades->mapWithKeys(fn ($g) => [$g->subject_id => $g->score])->toArray();

            $prompt = "Buatkan deskripsi raport untuk siswa berdasarkan data berikut dan format yang telah ditentukan.";
            $result = $this->aiService->chat(
                $prompt,
                conversation: null,
                user: null,
                feature: AIFeatureContextBuilder::FEATURE_REPORT_DESC,
                featureData: [
                    'student_id'  => $student->id,
                    'semester_id' => $semesterId,
                    'scores'      => $scores,
                ]
            );
            $aiGenerated = $result['reply'] ?? null;
        }

        return [
            'format'       => $format,
            'base_text'    => $baseText,
            'ai_generated' => $aiGenerated,
            'variables'    => $config['available_variables'] ?? [],
        ];
    }
}
