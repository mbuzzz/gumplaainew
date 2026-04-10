<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Seed default system settings.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'date_format',
                'value' => 'd/m/Y',
                'type' => 'text',
                'group_name' => 'Umum',
                'is_public' => true,
                'description' => 'Format tanggal yang digunakan sistem',
            ],
            [
                'key' => 'document_prefix',
                'value' => 'DOC',
                'type' => 'text',
                'group_name' => 'Dokumen',
                'is_public' => false,
                'description' => 'Prefix untuk nomor dokumen',
            ],
            [
                'key' => 'default_signature_name',
                'value' => 'Kepala Sekolah',
                'type' => 'text',
                'group_name' => 'Dokumen',
                'is_public' => false,
                'description' => 'Nama jabatan penandatangan default',
            ],
            [
                'key' => 'app_locale',
                'value' => 'id',
                'type' => 'text',
                'group_name' => 'Umum',
                'is_public' => true,
                'description' => 'Bahasa sistem',
            ],
            [
                'key' => 'school_year_format',
                'value' => 'YYYY/YYYY',
                'type' => 'text',
                'group_name' => 'Akademik',
                'is_public' => false,
                'description' => 'Format penulisan tahun ajaran',
            ],
            [
                'key' => 'max_upload_size_mb',
                'value' => '5',
                'type' => 'number',
                'group_name' => 'Umum',
                'is_public' => false,
                'description' => 'Ukuran maksimal upload file (MB)',
            ],
            [
                'key' => 'school_type',
                'value' => 'smp',
                'type' => 'text',
                'group_name' => 'Sekolah',
                'is_public' => true,
                'description' => 'Jenis sekolah (sd/smp/mts/sma/ma/smk). Jurusan hanya aktif untuk SMK.',
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
