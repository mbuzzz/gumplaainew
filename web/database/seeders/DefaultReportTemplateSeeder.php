<?php

namespace Database\Seeders;

use App\Enums\FieldType;
use App\Enums\PublishStatus;
use App\Enums\ReportSectionType;
use App\Models\CurriculumVersion;
use App\Models\ReportTemplate;
use App\Models\ReportTemplateField;
use App\Models\ReportTemplateSection;
use Illuminate\Database\Seeder;

class DefaultReportTemplateSeeder extends Seeder
{
    /**
     * Seed default report template with sections and fields.
     */
    public function run(): void
    {
        $curriculum = CurriculumVersion::where('code', 'KUR-MERDEKA-01')->first();

        if (!$curriculum) {
            $this->command->warn('Default curriculum not found. Run DefaultCurriculumSeeder first.');

            return;
        }

        // Create default report template
        $template = ReportTemplate::create([
            'curriculum_version_id' => $curriculum->id,
            'name' => 'Template Raport Standar',
            'code' => 'RPT-STANDARD-01',
            'description' => 'Template raport standar untuk Kurikulum Merdeka',
            'layout_type' => 'standard',
            'layout_json' => [
                'page_size' => 'A4',
                'orientation' => 'portrait',
                'margin' => ['top' => 20, 'right' => 15, 'bottom' => 20, 'left' => 15],
            ],
            'status' => PublishStatus::Published,
            'version_number' => 1,
            'published_at' => now(),
            'published_by' => 1,
        ]);

        // Create sections
        $this->createStudentIdentitySection($template);
        $this->createScoreSummarySection($template);
        $this->createDescriptionSection($template);
        $this->createAttendanceSection($template);
        $this->createExtracurricularSection($template);
        $this->createHomeroomNotesSection($template);
    }

    private function createStudentIdentitySection(ReportTemplate $template): void
    {
        $section = ReportTemplateSection::create([
            'report_template_id' => $template->id,
            'section_key' => 'student_identity',
            'section_name' => 'Identitas Peserta Didik',
            'section_type' => ReportSectionType::StudentIdentity,
            'sort_order' => 1,
            'is_active' => true,
            'config_json' => ['columns' => 2],
        ]);

        $fields = [
            ['field_key' => 'student_name', 'field_label' => 'Nama Peserta Didik', 'field_type' => FieldType::Text, 'data_source' => 'student.name', 'sort_order' => 1, 'is_required' => true],
            ['field_key' => 'student_nisn', 'field_label' => 'NISN', 'field_type' => FieldType::Text, 'data_source' => 'student.nisn', 'sort_order' => 2, 'is_required' => true],
            ['field_key' => 'student_nis', 'field_label' => 'NIS', 'field_type' => FieldType::Text, 'data_source' => 'student.nis', 'sort_order' => 3, 'is_required' => false],
            ['field_key' => 'student_class', 'field_label' => 'Kelas', 'field_type' => FieldType::Text, 'data_source' => 'classroom.name', 'sort_order' => 4, 'is_required' => true],
            ['field_key' => 'academic_year', 'field_label' => 'Tahun Pelajaran', 'field_type' => FieldType::Text, 'data_source' => 'academic_year.name', 'sort_order' => 5, 'is_required' => true],
            ['field_key' => 'semester', 'field_label' => 'Semester', 'field_type' => FieldType::Text, 'data_source' => 'semester.name', 'sort_order' => 6, 'is_required' => true],
        ];

        foreach ($fields as $field) {
            ReportTemplateField::create(array_merge($field, [
                'report_template_section_id' => $section->id,
                'is_visible' => true,
            ]));
        }
    }

    private function createScoreSummarySection(ReportTemplate $template): void
    {
        $section = ReportTemplateSection::create([
            'report_template_id' => $template->id,
            'section_key' => 'score_summary',
            'section_name' => 'Ringkasan Nilai',
            'section_type' => ReportSectionType::ScoreSummary,
            'sort_order' => 2,
            'is_active' => true,
            'config_json' => [
                'show_knowledge' => true,
                'show_skill' => true,
                'show_final_grade' => true,
                'show_grade_scale' => true,
            ],
        ]);

        $fields = [
            ['field_key' => 'subject_name', 'field_label' => 'Mata Pelajaran', 'field_type' => FieldType::Text, 'data_source' => 'subject.name', 'sort_order' => 1, 'is_required' => true],
            ['field_key' => 'knowledge_grade', 'field_label' => 'Nilai Pengetahuan', 'field_type' => FieldType::Number, 'data_source' => 'grade.knowledge', 'sort_order' => 2, 'is_required' => true],
            ['field_key' => 'knowledge_predicate', 'field_label' => 'Predikat Pengetahuan', 'field_type' => FieldType::Text, 'data_source' => 'grade.knowledge_predicate', 'sort_order' => 3, 'is_required' => false],
            ['field_key' => 'skill_grade', 'field_label' => 'Nilai Keterampilan', 'field_type' => FieldType::Number, 'data_source' => 'grade.skill', 'sort_order' => 4, 'is_required' => true],
            ['field_key' => 'skill_predicate', 'field_label' => 'Predikat Keterampilan', 'field_type' => FieldType::Text, 'data_source' => 'grade.skill_predicate', 'sort_order' => 5, 'is_required' => false],
            ['field_key' => 'final_grade', 'field_label' => 'Nilai Akhir', 'field_type' => FieldType::Number, 'data_source' => 'grade.final', 'sort_order' => 6, 'is_required' => true],
        ];

        foreach ($fields as $field) {
            ReportTemplateField::create(array_merge($field, [
                'report_template_section_id' => $section->id,
                'is_visible' => true,
            ]));
        }
    }

    private function createDescriptionSection(ReportTemplate $template): void
    {
        $section = ReportTemplateSection::create([
            'report_template_id' => $template->id,
            'section_key' => 'description',
            'section_name' => 'Deskripsi Capaian Kompetensi',
            'section_type' => ReportSectionType::Description,
            'sort_order' => 3,
            'is_active' => true,
            'config_json' => [
                'show_per_subject' => true,
                'max_characters' => 500,
            ],
        ]);

        $fields = [
            ['field_key' => 'subject_name', 'field_label' => 'Mata Pelajaran', 'field_type' => FieldType::Text, 'data_source' => 'subject.name', 'sort_order' => 1, 'is_required' => true],
            ['field_key' => 'knowledge_description', 'field_label' => 'Deskripsi Pengetahuan', 'field_type' => FieldType::Textarea, 'data_source' => 'grade.knowledge_description', 'sort_order' => 2, 'is_required' => false],
            ['field_key' => 'skill_description', 'field_label' => 'Deskripsi Keterampilan', 'field_type' => FieldType::Textarea, 'data_source' => 'grade.skill_description', 'sort_order' => 3, 'is_required' => false],
        ];

        foreach ($fields as $field) {
            ReportTemplateField::create(array_merge($field, [
                'report_template_section_id' => $section->id,
                'is_visible' => true,
            ]));
        }
    }

    private function createAttendanceSection(ReportTemplate $template): void
    {
        $section = ReportTemplateSection::create([
            'report_template_id' => $template->id,
            'section_key' => 'attendance',
            'section_name' => 'Ketidakhadiran',
            'section_type' => ReportSectionType::Attendance,
            'sort_order' => 4,
            'is_active' => true,
            'config_json' => [
                'show_sick' => true,
                'show_permission' => true,
                'show_absent' => true,
            ],
        ]);

        $fields = [
            ['field_key' => 'sick_days', 'field_label' => 'Sakit (Hari)', 'field_type' => FieldType::Number, 'data_source' => 'attendance.sick', 'sort_order' => 1, 'is_required' => false],
            ['field_key' => 'permission_days', 'field_label' => 'Izin (Hari)', 'field_type' => FieldType::Number, 'data_source' => 'attendance.permission', 'sort_order' => 2, 'is_required' => false],
            ['field_key' => 'absent_days', 'field_label' => 'Tanpa Keterangan (Hari)', 'field_type' => FieldType::Number, 'data_source' => 'attendance.absent', 'sort_order' => 3, 'is_required' => false],
        ];

        foreach ($fields as $field) {
            ReportTemplateField::create(array_merge($field, [
                'report_template_section_id' => $section->id,
                'is_visible' => true,
            ]));
        }
    }

    private function createExtracurricularSection(ReportTemplate $template): void
    {
        $section = ReportTemplateSection::create([
            'report_template_id' => $template->id,
            'section_key' => 'extracurricular',
            'section_name' => 'Ekstrakurikuler',
            'section_type' => ReportSectionType::Extracurricular,
            'sort_order' => 5,
            'is_active' => true,
            'config_json' => [
                'max_activities' => 5,
            ],
        ]);

        $fields = [
            ['field_key' => 'activity_name', 'field_label' => 'Nama Kegiatan', 'field_type' => FieldType::Text, 'data_source' => 'extracurricular.name', 'sort_order' => 1, 'is_required' => true],
            ['field_key' => 'activity_description', 'field_label' => 'Keterangan', 'field_type' => FieldType::Textarea, 'data_source' => 'extracurricular.description', 'sort_order' => 2, 'is_required' => false],
            ['field_key' => 'activity_predicate', 'field_label' => 'Predikat', 'field_type' => FieldType::Text, 'data_source' => 'extracurricular.predicate', 'sort_order' => 3, 'is_required' => false],
        ];

        foreach ($fields as $field) {
            ReportTemplateField::create(array_merge($field, [
                'report_template_section_id' => $section->id,
                'is_visible' => true,
            ]));
        }
    }

    private function createHomeroomNotesSection(ReportTemplate $template): void
    {
        $section = ReportTemplateSection::create([
            'report_template_id' => $template->id,
            'section_key' => 'homeroom_notes',
            'section_name' => 'Catatan Wali Kelas',
            'section_type' => ReportSectionType::HomeroomNotes,
            'sort_order' => 6,
            'is_active' => true,
            'config_json' => [
                'max_characters' => 1000,
            ],
        ]);

        $fields = [
            ['field_key' => 'teacher_notes', 'field_label' => 'Catatan', 'field_type' => FieldType::Textarea, 'data_source' => 'homeroom_notes.content', 'sort_order' => 1, 'is_required' => false],
        ];

        foreach ($fields as $field) {
            ReportTemplateField::create(array_merge($field, [
                'report_template_section_id' => $section->id,
                'is_visible' => true,
            ]));
        }
    }
}
