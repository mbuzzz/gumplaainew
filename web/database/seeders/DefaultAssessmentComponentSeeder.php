<?php

namespace Database\Seeders;

use App\Enums\AssessmentComponentType;
use App\Models\AssessmentComponent;
use App\Models\CurriculumVersion;
use Illuminate\Database\Seeder;

class DefaultAssessmentComponentSeeder extends Seeder
{
    /**
     * Seed default assessment components for the default curriculum.
     */
    public function run(): void
    {
        $curriculum = CurriculumVersion::where('code', 'KUR-MERDEKA-01')->first();

        if (!$curriculum) {
            $this->command->warn('Default curriculum not found. Run DefaultCurriculumSeeder first.');

            return;
        }

        $components = [
            // Pengetahuan Components
            [
                'name' => 'Tugas Harian',
                'code' => 'TG-HARIAN',
                'component_type' => AssessmentComponentType::Knowledge,
                'weight' => 15.00,
                'sort_order' => 1,
                'is_required' => true,
                'description' => 'Tugas-tugas harian yang diberikan setelah pembelajaran',
            ],
            [
                'name' => 'Asesmen Harian',
                'code' => 'AS-HARIAN',
                'component_type' => AssessmentComponentType::Knowledge,
                'weight' => 20.00,
                'sort_order' => 2,
                'is_required' => true,
                'description' => 'Penilaian harian untuk mengukur pemahaman materi',
            ],
            [
                'name' => 'Penilaian Tengah Semester',
                'code' => 'PTS',
                'component_type' => AssessmentComponentType::Knowledge,
                'weight' => 25.00,
                'sort_order' => 3,
                'is_required' => true,
                'description' => 'Penilaian tengah semester (PTS)',
            ],
            [
                'name' => 'Penilaian Akhir Semester',
                'code' => 'PAS',
                'component_type' => AssessmentComponentType::Knowledge,
                'weight' => 40.00,
                'sort_order' => 4,
                'is_required' => true,
                'description' => 'Penilaian akhir semester (PAS)',
            ],

            // Keterampilan Components
            [
                'name' => 'Praktik',
                'code' => 'PRAKTIK',
                'component_type' => AssessmentComponentType::Skill,
                'weight' => 35.00,
                'sort_order' => 5,
                'is_required' => true,
                'description' => 'Penilaian praktik/keterampilan',
            ],
            [
                'name' => 'Produk',
                'code' => 'PRODUK',
                'component_type' => AssessmentComponentType::Skill,
                'weight' => 35.00,
                'sort_order' => 6,
                'is_required' => true,
                'description' => 'Penilaian hasil karya/produk',
            ],
            [
                'name' => 'Proyek Keterampilan',
                'code' => 'PROJ-SKILL',
                'component_type' => AssessmentComponentType::Skill,
                'weight' => 30.00,
                'sort_order' => 7,
                'is_required' => false,
                'description' => 'Penilaian proyek keterampilan',
            ],

            // Sikap Components
            [
                'name' => 'Observasi Sikap',
                'code' => 'OBS-SIKAP',
                'component_type' => AssessmentComponentType::Attitude,
                'weight' => 40.00,
                'sort_order' => 8,
                'is_required' => true,
                'description' => 'Penilaian sikap melalui observasi',
            ],
            [
                'name' => 'Penilaian Diri',
                'code' => 'PEN-DIRI',
                'component_type' => AssessmentComponentType::Attitude,
                'weight' => 30.00,
                'sort_order' => 9,
                'is_required' => true,
                'description' => 'Penilaian sikap melalui penilaian diri',
            ],
            [
                'name' => 'Penilaian Teman Sebaya',
                'code' => 'PEN-TEMAN',
                'component_type' => AssessmentComponentType::Attitude,
                'weight' => 30.00,
                'sort_order' => 10,
                'is_required' => true,
                'description' => 'Penilaian sikap melalui penilaian teman sebaya',
            ],

            // Projek Components (Kurikulum Merdeka)
            [
                'name' => 'Projek Penguatan Profil',
                'code' => 'PROJ-PROFIL',
                'component_type' => AssessmentComponentType::Project,
                'weight' => 100.00,
                'sort_order' => 11,
                'is_required' => true,
                'description' => 'Projek penguatan profil pelajar Pancasila',
            ],
        ];

        foreach ($components as $component) {
            AssessmentComponent::create([
                'curriculum_version_id' => $curriculum->id,
                'name' => $component['name'],
                'code' => $component['code'],
                'component_type' => $component['component_type'],
                'weight' => $component['weight'],
                'sort_order' => $component['sort_order'],
                'is_required' => $component['is_required'],
                'is_active' => true,
                'description' => $component['description'],
            ]);
        }
    }
}
