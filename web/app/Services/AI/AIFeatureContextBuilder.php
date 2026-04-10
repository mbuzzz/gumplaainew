<?php

namespace App\Services\AI;

use App\Models\AssessmentFormula;
use App\Models\Classroom;
use App\Models\CurriculumVersion;
use App\Models\LessonSchedule;
use App\Models\ReportTemplate;
use App\Models\Student;
use App\Models\TeachingDeviceSchema;
use App\Services\Assessment\AttendanceService;
use App\Services\Assessment\FormulaPreviewService;

/**
 * Builds feature-specific AI context snippets.
 *
 * Called by AIAssistantService when a feature page invokes the AI with context.
 * Each "feature" produces a focused, structured string that gets appended to the
 * system prompt so the AI has precise knowledge about the current working context.
 *
 * Supported features (constants):
 *   FEATURE_TEACHING_DEVICE  — Guru generating perangkat ajar
 *   FEATURE_REPORT_DESC      — Generate deskripsi raport for a student
 *   FEATURE_FORMULA          — Formula preview / advisor
 *   FEATURE_SCHEDULE         — Scheduling conflict analysis
 *   FEATURE_ASSESSMENT       — Grade input assistance
 */
class AIFeatureContextBuilder
{
    // Feature identifiers
    const FEATURE_TEACHING_DEVICE = 'teaching_device';
    const FEATURE_REPORT_DESC     = 'report_desc';
    const FEATURE_FORMULA         = 'formula';
    const FEATURE_SCHEDULE        = 'schedule';
    const FEATURE_ASSESSMENT      = 'assessment';
    const FEATURE_CURRICULUM      = 'curriculum';

    public function __construct(
        private AttendanceService  $attendanceService,
        private FormulaPreviewService $formulaPreviewService,
    ) {}

    /**
     * Build context string for a specific feature.
     *
     * @param  string $feature  One of self::FEATURE_* constants
     * @param  array  $data     Feature-specific payload
     * @return string The context snippet to inject into the AI prompt
     */
    public function build(string $feature, array $data = []): string
    {
        return match ($feature) {
            self::FEATURE_TEACHING_DEVICE => $this->buildTeachingDeviceContext($data),
            self::FEATURE_REPORT_DESC     => $this->buildReportDescContext($data),
            self::FEATURE_FORMULA         => $this->buildFormulaContext($data),
            self::FEATURE_SCHEDULE        => $this->buildScheduleContext($data),
            self::FEATURE_ASSESSMENT      => $this->buildAssessmentContext($data),
            self::FEATURE_CURRICULUM      => $this->buildCurriculumContext($data),
            default                       => '',
        };
    }

    // ── Feature Context Builders ───────────────────────────────────

    /**
     * Context for generating teaching device content.
     * Injects: active schema fields, subject info, class level, teacher info.
     */
    private function buildTeachingDeviceContext(array $data): string
    {
        $schemaId  = $data['schema_id'] ?? null;
        $subjectId = $data['subject_id'] ?? null;
        $teacherId = $data['teacher_id'] ?? null;

        $schema = $schemaId
            ? TeachingDeviceSchema::with(['fields' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
                ->find($schemaId)
            : null;

        $lines = ["## Konteks Tugas: Pembuatan Perangkat Ajar"];
        $lines[] = "**Tugas:** Bantu guru mengisi atau generate konten perangkat ajar berdasarkan schema yang ditentukan Waka Kurikulum.";

        if ($schema) {
            $lines[] = "\n### Schema Aktif: {$schema->name}";
            $lines[] = "Hasilkan konten untuk setiap field berikut, sesuai tipe dan deskripsinya:";
            foreach ($schema->fields as $field) {
                $req = $field->is_required ? ' [WAJIB DIISI]' : '';
                $lines[] = "- **{$field->label}** (key: `{$field->field_key}`, tipe: {$field->field_type}){$req}"
                    . ($field->description ? "\n  Panduan: {$field->description}" : '');
                if (!empty($field->options)) {
                    $lines[] = "  Pilihan: " . implode(', ', (array) $field->options);
                }
            }
        }

        if ($subjectId) {
            $subject = \App\Models\Subject::find($subjectId);
            if ($subject) {
                $lines[] = "\n### Mata Pelajaran: {$subject->name} ({$subject->code})";
                if ($subject->description) $lines[] = $subject->description;
            }
        }

        $lines[] = "\n> Hasilkan konten yang lengkap, sesuai kurikulum aktif, dan mudah diimplementasikan guru.";

        return implode("\n", $lines);
    }

    /**
     * Context for generating student report card descriptions.
     * Injects: student identity, grades per component, attendance, active formula result.
     */
    private function buildReportDescContext(array $data): string
    {
        $studentId  = $data['student_id']  ?? null;
        $semesterId = $data['semester_id'] ?? null;
        $subjectId  = $data['subject_id']  ?? null;
        $scores     = $data['scores']      ?? [];

        $student = $studentId ? Student::find($studentId) : null;

        $lines = ["## Konteks Tugas: Generate Deskripsi Raport Siswa"];
        $lines[] = "**Tugas:** Buat deskripsi raport yang personal, positif, dan sesuai format yang ditetapkan Waka Kurikulum.";

        if ($student) {
            $lines[] = "\n### Data Siswa";
            $lines[] = "- Nama: {$student->name}";
            $lines[] = "- NIS: {$student->nis}";
            $lines[] = "- Jenis Kelamin: " . ($student->gender ?? '-');

            // Attendance summary
            if ($semesterId) {
                $attendance = $this->attendanceService->getSummary($student->id, $semesterId);
                $lines[] = "\n### Rekap Kehadiran";
                $lines[] = "- Hadir: {$attendance['hadir']} hari | Izin: {$attendance['izin']} | Sakit: {$attendance['sakit']} | Alpha: {$attendance['alpha']}";
                $lines[] = "- Persentase kehadiran: {$attendance['percentage']}%";
            }
        }

        // Active formula result
        if (!empty($scores) && $subjectId) {
            $formula = AssessmentFormula::whereHas('curriculumVersion', fn ($q) => $q->where('status', 'published'))
                ->published()->first();

            if ($formula) {
                $result = $this->formulaPreviewService->preview($formula, $scores);
                $lines[] = "\n### Nilai Mata Pelajaran";
                $lines[] = "- Nilai akhir: {$result['final_score']} ({$result['letter_grade']})";
                $lines[] = "- Predikat: {$result['predikat']}";

                foreach ($result['breakdown'] as $item) {
                    $lines[] = "  - {$item['component_name']}: {$item['score']}";
                }
            }
        }

        $lines[] = "\n> Gunakan data di atas. Buat deskripsi yang positif, konstruktif, dan mengikuti format deskripsi yang telah didefinisikan.";

        return implode("\n", $lines);
    }

    /**
     * Context for formula review / weight advisor.
     */
    private function buildFormulaContext(array $data): string
    {
        $formulaId = $data['formula_id'] ?? null;

        $formula = $formulaId
            ? AssessmentFormula::with('components')->find($formulaId)
            : null;

        $lines = ["## Konteks Tugas: Analisis & Saran Formula Penilaian"];

        if ($formula) {
            $lines[] = "\n### Formula: {$formula->name} ({$formula->code})";
            $lines[] = "Tipe: " . ($formula->formula_type->value ?? '-');

            $weightValidation = $this->formulaPreviewService->validateWeights($formula);
            $lines[] = "Total bobot saat ini: {$weightValidation['total_weight']}%";
            $lines[] = $weightValidation['is_valid']
                ? "✓ Bobot valid (total 100%)"
                : "⚠ Bobot TIDAK valid! Selisih: {$weightValidation['difference']}%";

            $lines[] = "\nKomponen:";
            foreach ($formula->components as $c) {
                $w = $c->pivot->weight_override ?? $c->weight;
                $lines[] = "- {$c->name}: {$w}%";
            }
        }

        $lines[] = "\n> Analisis formula ini dan berikan saran perbaikan jika ada, serta contoh simulasi nilainya.";

        return implode("\n", $lines);
    }

    /**
     * Context for schedule conflict analysis.
     */
    private function buildScheduleContext(array $data): string
    {
        $classroomId = $data['classroom_id'] ?? null;
        $teacherId   = $data['teacher_id']   ?? null;

        $lines = ["## Konteks Tugas: Analisis Jadwal"];

        if ($classroomId) {
            $classroom = Classroom::with('classLevel', 'department')->find($classroomId);
            if ($classroom) {
                $lines[] = "\n### Kelas: {$classroom->name}";

                $schedules = LessonSchedule::where('classroom_id', $classroomId)
                    ->with(['subject', 'teacher'])
                    ->orderBy('day_of_week')
                    ->orderBy('start_time')
                    ->get();

                if ($schedules->isNotEmpty()) {
                    $lines[] = "Jadwal saat ini:";
                    foreach ($schedules as $s) {
                        $lines[] = "- {$s->day_of_week} {$s->start_time}-{$s->end_time}: {$s->subject->name} ({$s->teacher?->name})";
                    }
                }
            }
        }

        $lines[] = "\n> Analisis jadwal ini. Identifikasi potensi konflik, guru mengajar bersamaan, atau beban yang tidak merata.";

        return implode("\n", $lines);
    }

    /**
     * Context for grade input assistance per student.
     */
    private function buildAssessmentContext(array $data): string
    {
        $curriculumVersionId = $data['curriculum_version_id'] ?? null;

        $lines = ["## Konteks Tugas: Bantuan Input Nilai"];
        $lines[] = "Bantu guru memahami komponen penilaian, cara mengisi nilai, dan interpretasi hasil.";

        if ($curriculumVersionId) {
            $cv = CurriculumVersion::with('assessmentComponents')->find($curriculumVersionId);
            if ($cv) {
                $lines[] = "\n### Kurikulum: {$cv->name}";
                foreach ($cv->assessmentComponents->where('is_active', true) as $c) {
                    $lines[] = "- {$c->name} ({$c->code}): bobot {$c->weight}%, tipe: " . ($c->type ?? '-');
                }
            }
        }

        return implode("\n", $lines);
    }

    /**
     * Context for curriculum version advisory.
     */
    private function buildCurriculumContext(array $data): string
    {
        $versionId = $data['version_id'] ?? null;

        $cv = $versionId
            ? CurriculumVersion::with(['assessmentComponents', 'ruleGroups.rules'])->find($versionId)
            : CurriculumVersion::published()->with(['assessmentComponents', 'ruleGroups.rules'])->first();

        $lines = ["## Konteks Tugas: Konsultasi Kurikulum"];

        if ($cv) {
            $lines[] = "\n### Versi: {$cv->name} (Status: " . $cv->status->label() . ")";
            $lines[] = "Komponen penilaian: " . $cv->assessmentComponents->where('is_active', true)->count() . " aktif";
            $lines[] = "Grup aturan: " . $cv->ruleGroups->count() . " grup";
        }

        return implode("\n", $lines);
    }
}
