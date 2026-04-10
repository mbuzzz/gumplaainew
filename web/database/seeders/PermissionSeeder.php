<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Seed permissions per module.
     */
    public function run(): void
    {
        $modules = [
            'user' => 'Manajemen User',
            'role' => 'Manajemen Role',
            'permission' => 'Manajemen Permission',
            'school_profile' => 'Profil Sekolah',
            'system_setting' => 'Pengaturan Sistem',
            'academic_year' => 'Tahun Ajaran',
            'semester' => 'Semester',
            'department' => 'Jurusan',
            'class_level' => 'Tingkat Kelas',
            'classroom' => 'Kelas',
            'subject' => 'Mata Pelajaran',
            'teacher' => 'Data Guru',
            'student' => 'Data Siswa',
            'student_classroom' => 'Penempatan Siswa',
            'teacher_subject' => 'Penugasan Guru',
            'grade_promotion' => 'Kenaikan Kelas',
            'student_transfer' => 'Mutasi Siswa',
            'curriculum_version' => 'Versi Kurikulum',
            'curriculum_rule' => 'Aturan Kurikulum',
            'assessment_component' => 'Komponen Penilaian',
            'assessment_formula' => 'Formula Penilaian',
            'report_template' => 'Template Raport',
            'teaching_device_schema' => 'Schema Perangkat Ajar',
            'scheduling_config' => 'Konfigurasi Jadwal',
            'audit_log' => 'Log Audit',
        ];

        $actions = [
            'view_any' => 'Lihat Semua',
            'view' => 'Lihat Detail',
            'create' => 'Tambah',
            'update' => 'Ubah',
            'delete' => 'Hapus',
            'publish' => 'Publikasikan',
        ];

        // Modules that don't support publish
        $noPublish = [
            'user', 'role', 'permission', 'school_profile', 'system_setting',
            'academic_year', 'semester', 'audit_log', 'department', 'class_level',
            'classroom', 'subject', 'teacher', 'student', 'student_classroom',
            'teacher_subject', 'grade_promotion', 'student_transfer',
        ];

        foreach ($modules as $moduleKey => $moduleLabel) {
            foreach ($actions as $actionKey => $actionLabel) {
                if ($actionKey === 'publish' && in_array($moduleKey, $noPublish)) {
                    continue;
                }

                Permission::firstOrCreate(
                    [
                        'name' => "{$actionKey}_{$moduleKey}",
                        'guard_name' => 'web',
                    ],
                    [
                        'name' => "{$actionKey}_{$moduleKey}",
                        'guard_name' => 'web',
                        'group_name' => $moduleLabel,
                    ]
                );
            }
        }

        // Assign all permissions to Super Admin
        $superAdminRole = \App\Models\Role::where('name', 'Super Admin')->first();
        if ($superAdminRole) {
            $superAdminRole->syncPermissions(Permission::all());
        }

        // Assign specific permissions to Waka Kurikulum
        $wakaRole = \App\Models\Role::where('name', 'Waka Kurikulum')->first();
        if ($wakaRole) {
            $wakaPermissions = Permission::where(function ($q) {
                $q->where('name', 'like', '%curriculum%')
                  ->orWhere('name', 'like', '%assessment%')
                  ->orWhere('name', 'like', '%report_template%')
                  ->orWhere('name', 'like', '%teaching_device%')
                  ->orWhere('name', 'like', '%scheduling%')
                  ->orWhere('name', 'like', '%subject%')
                  ->orWhere('name', 'like', '%classroom%')
                  ->orWhere('name', 'like', '%class_level%')
                  ->orWhere('name', 'like', '%grade_promotion%');
            })->pluck('name')->toArray();

            $wakaRole->syncPermissions($wakaPermissions);
        }

        // Assign permissions to Admin Sekolah
        $adminRole = \App\Models\Role::where('name', 'Admin Sekolah')->first();
        if ($adminRole) {
            $adminPermissions = Permission::where(function ($q) {
                $q->where('name', 'like', '%user%')
                  ->orWhere('name', 'like', '%role%')
                  ->orWhere('name', 'like', '%school_profile%')
                  ->orWhere('name', 'like', '%system_setting%')
                  ->orWhere('name', 'like', '%academic_year%')
                  ->orWhere('name', 'like', '%semester%')
                  ->orWhere('name', 'like', '%department%')
                  ->orWhere('name', 'like', '%class_level%')
                  ->orWhere('name', 'like', '%classroom%')
                  ->orWhere('name', 'like', '%teacher%')
                  ->orWhere('name', 'like', '%student%')
                  ->orWhere('name', 'like', '%student_transfer%');
            })->pluck('name')->toArray();

            $adminRole->syncPermissions($adminPermissions);
        }

        // Assign view-only permissions to Kepala Sekolah
        $kepsekRole = \App\Models\Role::where('name', 'Kepala Sekolah')->first();
        if ($kepsekRole) {
            $kepsekPermissions = Permission::where('name', 'like', 'view%')
                ->orWhere('name', 'like', 'view_any%')
                ->pluck('name')->toArray();

            $kepsekRole->syncPermissions($kepsekPermissions);
        }

        // Assign limited permissions to Guru
        $guruRole = \App\Models\Role::where('name', 'Guru')->first();
        if ($guruRole) {
            $guruPermissions = Permission::whereIn('name', [
                'view_any_student', 'view_student',
                'view_any_classroom', 'view_classroom',
                'view_any_subject', 'view_subject',
                'view_any_teacher_subject', 'view_teacher_subject',
                'view_any_academic_year', 'view_any_semester',
            ])->pluck('name')->toArray();

            $guruRole->syncPermissions($guruPermissions);
        }

        // Wali Kelas gets Guru permissions + student management
        $waliRole = \App\Models\Role::where('name', 'Wali Kelas')->first();
        if ($waliRole) {
            $waliPermissions = Permission::whereIn('name', [
                'view_any_student', 'view_student', 'update_student',
                'view_any_classroom', 'view_classroom',
                'view_any_student_classroom', 'view_student_classroom',
                'view_any_subject', 'view_subject',
                'view_any_teacher_subject', 'view_teacher_subject',
                'view_any_academic_year', 'view_any_semester',
            ])->pluck('name')->toArray();

            $waliRole->syncPermissions($waliPermissions);
        }
    }
}
