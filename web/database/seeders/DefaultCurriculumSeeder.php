<?php

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Models\CurriculumRule;
use App\Models\CurriculumRuleGroup;
use App\Models\CurriculumVersion;
use Illuminate\Database\Seeder;

class DefaultCurriculumSeeder extends Seeder
{
    /**
     * Seed default curriculum version with rule groups and rules.
     */
    public function run(): void
    {
        // Create default curriculum version
        $curriculum = CurriculumVersion::create([
            'name' => 'Kurikulum Merdeka (Default)',
            'code' => 'KUR-MERDEKA-01',
            'version_number' => 1,
            'status' => PublishStatus::Published,
            'description' => 'Template kurikulum merdeka default untuk sekolah. Dapat dikloning dan disesuaikan sesuai kebutuhan.',
            'effective_date' => now(),
            'published_at' => now(),
            'published_by' => 1,
        ]);

        // Create rule groups
        $this->createAssessmentRuleGroup($curriculum);
        $this->createReportRuleGroup($curriculum);
        $this->createTeachingDeviceRuleGroup($curriculum);
        $this->createSchedulingRuleGroup($curriculum);
        $this->createTerminologyRuleGroup($curriculum);
    }

    private function createAssessmentRuleGroup(CurriculumVersion $curriculum): void
    {
        $group = CurriculumRuleGroup::create([
            'curriculum_version_id' => $curriculum->id,
            'name' => 'Aturan Penilaian',
            'code' => 'assessment',
            'description' => 'Konfigurasi aturan penilaian dan perhitungan nilai',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $rules = [
            [
                'rule_key' => 'min_passing_grade',
                'rule_name' => 'Nilai Minimum Ketuntasan',
                'rule_type' => 'number',
                'rule_value_json' => ['value' => 75],
                'description' => 'Nilai minimum untuk menentukan ketuntasan belajar',
                'sort_order' => 1,
                'is_required' => true,
            ],
            [
                'rule_key' => 'grade_scale',
                'rule_name' => 'Skala Penilaian',
                'rule_type' => 'json',
                'rule_value_json' => [
                    'A' => ['min' => 90, 'max' => 100, 'description' => 'Sangat Baik'],
                    'B' => ['min' => 80, 'max' => 89, 'description' => 'Baik'],
                    'C' => ['min' => 70, 'max' => 79, 'description' => 'Cukup'],
                    'D' => ['min' => 60, 'max' => 69, 'description' => 'Kurang'],
                    'E' => ['min' => 0, 'max' => 59, 'description' => 'Sangat Kurang'],
                ],
                'description' => 'Skala konversi nilai huruf',
                'sort_order' => 2,
                'is_required' => true,
            ],
            [
                'rule_key' => 'allow_decimal_grade',
                'rule_name' => 'Izinkan Nilai Desimal',
                'rule_type' => 'boolean',
                'rule_value_json' => ['value' => true],
                'description' => 'Apakah nilai boleh menggunakan desimal',
                'sort_order' => 3,
                'is_required' => false,
            ],
            [
                'rule_key' => 'round_decimal_to',
                'rule_name' => 'Pembulatan Desimal',
                'rule_type' => 'number',
                'rule_value_json' => ['value' => 2],
                'description' => 'Jumlah digit desimal untuk pembulatan',
                'sort_order' => 4,
                'is_required' => false,
            ],
            [
                'rule_key' => 'knowledge_weight_percent',
                'rule_name' => 'Bobot Pengetahuan (%)',
                'rule_type' => 'number',
                'rule_value_json' => ['value' => 50],
                'description' => 'Persentase bobot nilai pengetahuan',
                'sort_order' => 5,
                'is_required' => true,
            ],
            [
                'rule_key' => 'skill_weight_percent',
                'rule_name' => 'Bobot Keterampilan (%)',
                'rule_type' => 'number',
                'rule_value_json' => ['value' => 50],
                'description' => 'Persentase bobot nilai keterampilan',
                'sort_order' => 6,
                'is_required' => true,
            ],
        ];

        foreach ($rules as $rule) {
            CurriculumRule::create(array_merge($rule, [
                'curriculum_rule_group_id' => $group->id,
                'is_active' => true,
            ]));
        }
    }

    private function createReportRuleGroup(CurriculumVersion $curriculum): void
    {
        $group = CurriculumRuleGroup::create([
            'curriculum_version_id' => $curriculum->id,
            'name' => 'Aturan Raport',
            'code' => 'report',
            'description' => 'Konfigurasi format dan struktur raport',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $rules = [
            [
                'rule_key' => 'show_attendance',
                'rule_name' => 'Tampilkan Kehadiran',
                'rule_type' => 'boolean',
                'rule_value_json' => ['value' => true],
                'description' => 'Apakah menampilkan data kehadiran di raport',
                'sort_order' => 1,
                'is_required' => false,
            ],
            [
                'rule_key' => 'show_extracurricular',
                'rule_name' => 'Tampilkan Ekstrakurikuler',
                'rule_type' => 'boolean',
                'rule_value_json' => ['value' => true],
                'description' => 'Apakah menampilkan data ekstrakurikuler di raport',
                'sort_order' => 2,
                'is_required' => false,
            ],
            [
                'rule_key' => 'show_homeroom_notes',
                'rule_name' => 'Tampilkan Catatan Wali Kelas',
                'rule_type' => 'boolean',
                'rule_value_json' => ['value' => true],
                'description' => 'Apakah menampilkan catatan wali kelas di raport',
                'sort_order' => 3,
                'is_required' => false,
            ],
            [
                'rule_key' => 'show_principal_signature',
                'rule_name' => 'Tampilkan Tanda Tangan Kepala Sekolah',
                'rule_type' => 'boolean',
                'rule_value_json' => ['value' => true],
                'description' => 'Apakah menampilkan tanda tangan kepala sekolah',
                'sort_order' => 4,
                'is_required' => false,
            ],
            [
                'rule_key' => 'report_prefix',
                'rule_name' => 'Prefix Nomor Raport',
                'rule_type' => 'text',
                'rule_value_json' => ['value' => 'RPT'],
                'description' => 'Prefix untuk nomor raport',
                'sort_order' => 5,
                'is_required' => false,
            ],
            [
                'rule_key' => 'include_project_grade',
                'rule_name' => 'Sertakan Nilai Projek',
                'rule_type' => 'boolean',
                'rule_value_json' => ['value' => true],
                'description' => 'Apakah menyertakan nilai projek penguatan profil',
                'sort_order' => 6,
                'is_required' => false,
            ],
        ];

        foreach ($rules as $rule) {
            CurriculumRule::create(array_merge($rule, [
                'curriculum_rule_group_id' => $group->id,
                'is_active' => true,
            ]));
        }
    }

    private function createTeachingDeviceRuleGroup(CurriculumVersion $curriculum): void
    {
        $group = CurriculumRuleGroup::create([
            'curriculum_version_id' => $curriculum->id,
            'name' => 'Aturan Perangkat Pembelajaran',
            'code' => 'teaching_device',
            'description' => 'Konfigurasi struktur perangkat pembelajaran',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $rules = [
            [
                'rule_key' => 'require_learning_objectives',
                'rule_name' => 'Wajibkan Tujuan Pembelajaran',
                'rule_type' => 'boolean',
                'rule_value_json' => ['value' => true],
                'description' => 'Apakah tujuan pembelajaran wajib diisi',
                'sort_order' => 1,
                'is_required' => false,
            ],
            [
                'rule_key' => 'require_assessment_rubric',
                'rule_name' => 'Wajibkan Rubrik Penilaian',
                'rule_type' => 'boolean',
                'rule_value_json' => ['value' => true],
                'description' => 'Apakah rubrik penilaian wajib diisi',
                'sort_order' => 2,
                'is_required' => false,
            ],
            [
                'rule_key' => 'lesson_plan_sections',
                'rule_name' => 'Section RPP',
                'rule_type' => 'array',
                'rule_value_json' => [
                    'sections' => [
                        'identitas',
                        'tujuan_pembelajaran',
                        'kegiatan_pendahuluan',
                        'kegiatan_inti',
                        'kegiatan_penutup',
                        'penilaian',
                        'sumber_dan_media',
                    ],
                ],
                'description' => 'Daftar section standar dalam RPP',
                'sort_order' => 3,
                'is_required' => false,
            ],
            [
                'rule_key' => 'require_differentiation',
                'rule_name' => 'Wajibkan Diferensiasi',
                'rule_type' => 'boolean',
                'rule_value_json' => ['value' => true],
                'description' => 'Apakah diferensiasi pembelajaran wajib diisi (Kurikulum Merdeka)',
                'sort_order' => 4,
                'is_required' => false,
            ],
        ];

        foreach ($rules as $rule) {
            CurriculumRule::create(array_merge($rule, [
                'curriculum_rule_group_id' => $group->id,
                'is_active' => true,
            ]));
        }
    }

    private function createSchedulingRuleGroup(CurriculumVersion $curriculum): void
    {
        $group = CurriculumRuleGroup::create([
            'curriculum_version_id' => $curriculum->id,
            'name' => 'Aturan Penjadwalan',
            'code' => 'scheduling',
            'description' => 'Konfigurasi penjadwalan akademik',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        $rules = [
            [
                'rule_key' => 'school_days',
                'rule_name' => 'Hari Sekolah Aktif',
                'rule_type' => 'array',
                'rule_value_json' => ['days' => ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu']],
                'description' => 'Daftar hari aktif sekolah',
                'sort_order' => 1,
                'is_required' => true,
            ],
            [
                'rule_key' => 'sessions_per_day',
                'rule_name' => 'Jumlah Sesi per Hari',
                'rule_type' => 'number',
                'rule_value_json' => ['value' => 10],
                'description' => 'Jumlah maksimal sesi pelajaran per hari',
                'sort_order' => 2,
                'is_required' => true,
            ],
            [
                'rule_key' => 'session_duration_minutes',
                'rule_name' => 'Durasi Sesi (menit)',
                'rule_type' => 'number',
                'rule_value_json' => ['value' => 45],
                'description' => 'Durasi standar satu sesi pelajaran dalam menit',
                'sort_order' => 3,
                'is_required' => true,
            ],
            [
                'rule_key' => 'break_after_session',
                'rule_name' => 'Istirahat setelah Sesi ke-',
                'rule_type' => 'array',
                'rule_value_json' => [
                    'breaks' => [
                        ['after_session' => 2, 'duration_minutes' => 15, 'name' => 'Istirahat 1'],
                        ['after_session' => 4, 'duration_minutes' => 30, 'name' => 'Istirahat 2'],
                        ['after_session' => 6, 'duration_minutes' => 15, 'name' => 'Istirahat 3'],
                    ],
                ],
                'description' => 'Jadwal istirahat dalam sehari',
                'sort_order' => 4,
                'is_required' => false,
            ],
            [
                'rule_key' => 'friday_short_session',
                'rule_name' => 'Sesi Jumat Dipendekan',
                'rule_type' => 'boolean',
                'rule_value_json' => ['value' => true],
                'description' => 'Apakah sesi pada hari Jumat lebih singkat (untuk sholat Jumat)',
                'sort_order' => 5,
                'is_required' => false,
            ],
            [
                'rule_key' => 'friday_max_sessions',
                'rule_name' => 'Maksimal Sesi Jumat',
                'rule_type' => 'number',
                'rule_value_json' => ['value' => 6],
                'description' => 'Jumlah maksimal sesi pada hari Jumat',
                'sort_order' => 6,
                'is_required' => false,
            ],
        ];

        foreach ($rules as $rule) {
            CurriculumRule::create(array_merge($rule, [
                'curriculum_rule_group_id' => $group->id,
                'is_active' => true,
            ]));
        }
    }

    private function createTerminologyRuleGroup(CurriculumVersion $curriculum): void
    {
        $group = CurriculumRuleGroup::create([
            'curriculum_version_id' => $curriculum->id,
            'name' => 'Istilah Administrasi',
            'code' => 'terminology',
            'description' => 'Pengaturan istilah dan label administrasi',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        $rules = [
            [
                'rule_key' => 'teacher_term',
                'rule_name' => 'Istilah Guru',
                'rule_type' => 'text',
                'rule_value_json' => ['value' => 'Guru'],
                'description' => 'Istilah untuk tenaga pengajar',
                'sort_order' => 1,
                'is_required' => false,
            ],
            [
                'rule_key' => 'student_term',
                'rule_name' => 'Istilah Siswa',
                'rule_type' => 'text',
                'rule_value_json' => ['value' => 'Peserta Didik'],
                'description' => 'Istilah untuk peserta didik',
                'sort_order' => 2,
                'is_required' => false,
            ],
            [
                'rule_key' => 'homeroom_teacher_term',
                'rule_name' => 'Istilah Wali Kelas',
                'rule_type' => 'text',
                'rule_value_json' => ['value' => 'Wali Kelas'],
                'description' => 'Istilah untuk wali kelas',
                'sort_order' => 3,
                'is_required' => false,
            ],
            [
                'rule_key' => 'classroom_term',
                'rule_name' => 'Istilah Kelas',
                'rule_type' => 'text',
                'rule_value_json' => ['value' => 'Kelas'],
                'description' => 'Istilah untuk ruang kelas',
                'sort_order' => 4,
                'is_required' => false,
            ],
            [
                'rule_key' => 'exam_term',
                'rule_name' => 'Istilah Ujian',
                'rule_type' => 'text',
                'rule_value_json' => ['value' => 'Penilaian'],
                'description' => 'Istilah untuk ujian/penilaian',
                'sort_order' => 5,
                'is_required' => false,
            ],
            [
                'rule_key' => 'report_card_term',
                'rule_name' => 'Istilah Rapor',
                'rule_type' => 'text',
                'rule_value_json' => ['value' => 'Rapor'],
                'description' => 'Istilah untuk laporan hasil belajar',
                'sort_order' => 6,
                'is_required' => false,
            ],
        ];

        foreach ($rules as $rule) {
            CurriculumRule::create(array_merge($rule, [
                'curriculum_rule_group_id' => $group->id,
                'is_active' => true,
            ]));
        }
    }
}
