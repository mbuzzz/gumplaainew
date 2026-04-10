<?php

namespace Database\Seeders;

use App\Enums\FieldType;
use App\Enums\PublishStatus;
use App\Models\CurriculumVersion;
use App\Models\TeachingDeviceField;
use App\Models\TeachingDeviceSchema;
use Illuminate\Database\Seeder;

class DefaultTeachingDeviceSchemaSeeder extends Seeder
{
    /**
     * Seed default teaching device schemas with fields.
     */
    public function run(): void
    {
        $curriculum = CurriculumVersion::where('code', 'KUR-MERDEKA-01')->first();

        if (!$curriculum) {
            $this->command->warn('Default curriculum not found. Run DefaultCurriculumSeeder first.');

            return;
        }

        // Create RPP Schema (Rencana Pelaksanaan Pembelajaran)
        $this->createRPPSchema($curriculum);

        // Create Prota Schema (Program Tahunan)
        $this->createProtaSchema($curriculum);

        // Create Promes Schema (Program Semester)
        $this->createPromesSchema($curriculum);

        // Create Silabus Schema
        $this->createSilabusSchema($curriculum);
    }

    private function createRPPSchema(CurriculumVersion $curriculum): void
    {
        $schema = TeachingDeviceSchema::create([
            'curriculum_version_id' => $curriculum->id,
            'name' => 'Rencana Pelaksanaan Pembelajaran (RPP)',
            'code' => 'RPP-STANDARD',
            'description' => 'Template RPP standar untuk Kurikulum Merdeka dengan diferensiasi',
            'status' => PublishStatus::Published,
            'version_number' => 1,
            'published_at' => now(),
            'published_by' => 1,
        ]);

        $fields = [
            // Identitas
            ['field_key' => 'subject', 'field_label' => 'Mata Pelajaran', 'field_type' => FieldType::Select, 'sort_order' => 1, 'is_required' => true, 'placeholder' => 'Pilih mata pelajaran'],
            ['field_key' => 'grade_level', 'field_label' => 'Kelas/Semester', 'field_type' => FieldType::Select, 'sort_order' => 2, 'is_required' => true, 'placeholder' => 'Pilih kelas'],
            ['field_key' => 'meeting_number', 'field_label' => 'Pertemuan ke-', 'field_type' => FieldType::Number, 'sort_order' => 3, 'is_required' => true],
            ['field_key' => 'time_allocation', 'field_label' => 'Alokasi Waktu', 'field_type' => FieldType::Text, 'sort_order' => 4, 'is_required' => true, 'placeholder' => 'contoh: 2 x 45 menit'],

            // Tujuan Pembelajaran
            ['field_key' => 'learning_objectives', 'field_label' => 'Tujuan Pembelajaran', 'field_type' => FieldType::Textarea, 'sort_order' => 5, 'is_required' => true, 'placeholder' => 'Tuliskan tujuan pembelajaran...'],
            ['field_key' => 'profile_competency', 'field_label' => 'Dimensi Profil Pelajar Pancasila', 'field_type' => FieldType::Select, 'sort_order' => 6, 'is_required' => false, 'options_json' => ['multiple' => true, 'options' => ['Beriman, bertakwa kepada Tuhan YME', 'Berkebinekaan global', 'Bergotong royong', 'Mandiri', 'Bernalar kritis', 'Kreatif']]],

            // Kegiatan Pendahuluan
            ['field_key' => 'opening_activities', 'field_label' => 'Kegiatan Pendahuluan', 'field_type' => FieldType::Textarea, 'sort_order' => 7, 'is_required' => true, 'placeholder' => '1. ...\n2. ...\n3. ...'],

            // Kegiatan Inti dengan Diferensiasi
            ['field_key' => 'core_activities', 'field_label' => 'Kegiatan Inti', 'field_type' => FieldType::Textarea, 'sort_order' => 8, 'is_required' => true, 'placeholder' => 'Langkah-langkah kegiatan inti...'],
            ['field_key' => 'differentiation_content', 'field_label' => 'Diferensiasi Konten', 'field_type' => FieldType::Textarea, 'sort_order' => 9, 'is_required' => false, 'placeholder' => 'Penyesuaian konten untuk siswa berbeda...'],
            ['field_key' => 'differentiation_process', 'field_label' => 'Diferensiasi Proses', 'field_type' => FieldType::Textarea, 'sort_order' => 10, 'is_required' => false, 'placeholder' => 'Penyesuaian proses pembelajaran...'],
            ['field_key' => 'differentiation_product', 'field_label' => 'Diferensiasi Produk', 'field_type' => FieldType::Textarea, 'sort_order' => 11, 'is_required' => false, 'placeholder' => 'Variasi hasil belajar...'],

            // Kegiatan Penutup
            ['field_key' => 'closing_activities', 'field_label' => 'Kegiatan Penutup', 'field_type' => FieldType::Textarea, 'sort_order' => 12, 'is_required' => true, 'placeholder' => '1. ...\n2. ...\n3. ...'],

            // Penilaian
            ['field_key' => 'assessment_knowledge', 'field_label' => 'Penilaian Pengetahuan', 'field_type' => FieldType::Textarea, 'sort_order' => 13, 'is_required' => false, 'placeholder' => 'Teknik dan instrumen penilaian...'],
            ['field_key' => 'assessment_skill', 'field_label' => 'Penilaian Keterampilan', 'field_type' => FieldType::Textarea, 'sort_order' => 14, 'is_required' => false, 'placeholder' => 'Teknik dan instrumen penilaian...'],
            ['field_key' => 'assessment_rubric', 'field_label' => 'Rubrik Penilaian', 'field_type' => FieldType::Textarea, 'sort_order' => 15, 'is_required' => false, 'placeholder' => 'Kriteria penilaian...'],

            // Sumber dan Media
            ['field_key' => 'resources', 'field_label' => 'Sumber Belajar', 'field_type' => FieldType::Textarea, 'sort_order' => 16, 'is_required' => false, 'placeholder' => 'Buku, modul, website, dll...'],
            ['field_key' => 'media', 'field_label' => 'Media Pembelajaran', 'field_type' => FieldType::Textarea, 'sort_order' => 17, 'is_required' => false, 'placeholder' => 'Alat peraga, video, slide, dll...'],

            // Refleksi
            ['field_key' => 'reflection', 'field_label' => 'Refleksi Guru', 'field_type' => FieldType::Textarea, 'sort_order' => 18, 'is_required' => false, 'placeholder' => 'Catatan refleksi setelah pembelajaran...'],
        ];

        foreach ($fields as $field) {
            TeachingDeviceField::create(array_merge($field, [
                'teaching_device_schema_id' => $schema->id,
                'is_active' => true,
            ]));
        }
    }

    private function createProtaSchema(CurriculumVersion $curriculum): void
    {
        $schema = TeachingDeviceSchema::create([
            'curriculum_version_id' => $curriculum->id,
            'name' => 'Program Tahunan (Prota)',
            'code' => 'PROTA-STANDARD',
            'description' => 'Template program tahunan untuk perencanaan pembelajaran satu tahun',
            'status' => PublishStatus::Published,
            'version_number' => 1,
            'published_at' => now(),
            'published_by' => 1,
        ]);

        $fields = [
            ['field_key' => 'subject', 'field_label' => 'Mata Pelajaran', 'field_type' => FieldType::Select, 'sort_order' => 1, 'is_required' => true],
            ['field_key' => 'grade_level', 'field_label' => 'Kelas', 'field_type' => FieldType::Select, 'sort_order' => 2, 'is_required' => true],
            ['field_key' => 'academic_year', 'field_label' => 'Tahun Pelajaran', 'field_type' => FieldType::Select, 'sort_order' => 3, 'is_required' => true],
            ['field_key' => 'total_hours', 'field_label' => 'Jumlah Jam per Tahun', 'field_type' => FieldType::Number, 'sort_order' => 4, 'is_required' => true],
            ['field_key' => 'semester1_hours', 'field_label' => 'Jam Semester 1', 'field_type' => FieldType::Number, 'sort_order' => 5, 'is_required' => true],
            ['field_key' => 'semester2_hours', 'field_label' => 'Jam Semester 2', 'field_type' => FieldType::Number, 'sort_order' => 6, 'is_required' => true],
            ['field_key' => 'competencies_distribution', 'field_label' => 'Distribusi Kompetensi', 'field_type' => FieldType::Textarea, 'sort_order' => 7, 'is_required' => true, 'placeholder' => 'Pembagian KD/CP per semester...'],
            ['field_key' => 'notes', 'field_label' => 'Catatan', 'field_type' => FieldType::Textarea, 'sort_order' => 8, 'is_required' => false],
        ];

        foreach ($fields as $field) {
            TeachingDeviceField::create(array_merge($field, [
                'teaching_device_schema_id' => $schema->id,
                'is_active' => true,
            ]));
        }
    }

    private function createPromesSchema(CurriculumVersion $curriculum): void
    {
        $schema = TeachingDeviceSchema::create([
            'curriculum_version_id' => $curriculum->id,
            'name' => 'Program Semester (Promes)',
            'code' => 'PROMES-STANDARD',
            'description' => 'Template program semester untuk perencanaan pembelajaran per semester',
            'status' => PublishStatus::Published,
            'version_number' => 1,
            'published_at' => now(),
            'published_by' => 1,
        ]);

        $fields = [
            ['field_key' => 'subject', 'field_label' => 'Mata Pelajaran', 'field_type' => FieldType::Select, 'sort_order' => 1, 'is_required' => true],
            ['field_key' => 'grade_level', 'field_label' => 'Kelas', 'field_type' => FieldType::Select, 'sort_order' => 2, 'is_required' => true],
            ['field_key' => 'semester', 'field_label' => 'Semester', 'field_type' => FieldType::Select, 'sort_order' => 3, 'is_required' => true],
            ['field_key' => 'total_hours', 'field_label' => 'Jumlah Jam', 'field_type' => FieldType::Number, 'sort_order' => 4, 'is_required' => true],
            ['field_key' => 'weekly_plan', 'field_label' => 'Rencana Mingguan', 'field_type' => FieldType::Textarea, 'sort_order' => 5, 'is_required' => true, 'placeholder' => 'Minggu | CP/TP | Alokasi Waktu\n1 | ... | ...\n2 | ... | ...'],
            ['field_key' => 'assessment_schedule', 'field_label' => 'Jadwal Penilaian', 'field_type' => FieldType::Textarea, 'sort_order' => 6, 'is_required' => false, 'placeholder' => 'Minggu | Jenis Penilaian\n...'],
            ['field_key' => 'notes', 'field_label' => 'Catatan', 'field_type' => FieldType::Textarea, 'sort_order' => 7, 'is_required' => false],
        ];

        foreach ($fields as $field) {
            TeachingDeviceField::create(array_merge($field, [
                'teaching_device_schema_id' => $schema->id,
                'is_active' => true,
            ]));
        }
    }

    private function createSilabusSchema(CurriculumVersion $curriculum): void
    {
        $schema = TeachingDeviceSchema::create([
            'curriculum_version_id' => $curriculum->id,
            'name' => 'Silabus',
            'code' => 'SILABUS-STANDARD',
            'description' => 'Template silabus mata pelajaran',
            'status' => PublishStatus::Published,
            'version_number' => 1,
            'published_at' => now(),
            'published_by' => 1,
        ]);

        $fields = [
            ['field_key' => 'subject', 'field_label' => 'Mata Pelajaran', 'field_type' => FieldType::Select, 'sort_order' => 1, 'is_required' => true],
            ['field_key' => 'grade_level', 'field_label' => 'Kelas/Semester', 'field_type' => FieldType::Select, 'sort_order' => 2, 'is_required' => true],
            ['field_key' => 'competency_standard', 'field_label' => 'Capaian Pembelajaran', 'field_type' => FieldType::Textarea, 'sort_order' => 3, 'is_required' => true],
            ['field_key' => 'basic_competencies', 'field_label' => 'Tujuan Pembelajaran', 'field_type' => FieldType::Textarea, 'sort_order' => 4, 'is_required' => true],
            ['field_key' => 'learning_materials', 'field_label' => 'Materi Pembelajaran', 'field_type' => FieldType::Textarea, 'sort_order' => 5, 'is_required' => true],
            ['field_key' => 'learning_activities', 'field_label' => 'Kegiatan Pembelajaran', 'field_type' => FieldType::Textarea, 'sort_order' => 6, 'is_required' => true],
            ['field_key' => 'assessment', 'field_label' => 'Penilaian', 'field_type' => FieldType::Textarea, 'sort_order' => 7, 'is_required' => true],
            ['field_key' => 'time_allocation', 'field_label' => 'Alokasi Waktu', 'field_type' => FieldType::Text, 'sort_order' => 8, 'is_required' => true],
            ['field_key' => 'resources', 'field_label' => 'Sumber Belajar', 'field_type' => FieldType::Textarea, 'sort_order' => 9, 'is_required' => false],
        ];

        foreach ($fields as $field) {
            TeachingDeviceField::create(array_merge($field, [
                'teaching_device_schema_id' => $schema->id,
                'is_active' => true,
            ]));
        }
    }
}
