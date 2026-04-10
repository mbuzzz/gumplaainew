<?php

namespace Database\Seeders;

use App\Models\SchoolProfile;
use Illuminate\Database\Seeder;

class SchoolProfileSeeder extends Seeder
{
    /**
     * Seed placeholder school profile.
     */
    public function run(): void
    {
        SchoolProfile::firstOrCreate(
            ['id' => 1],
            [
                'school_name' => 'Sekolah Demo Gumpla',
                'school_npsn' => '12345678',
                'school_address' => 'Jl. Pendidikan No. 1, Kota Demo',
                'school_phone' => '021-12345678',
                'school_email' => 'info@sekolahdemo.sch.id',
                'principal_name' => 'Drs. Ahmad Fauzi, M.Pd.',
                'vice_curriculum_name' => 'Siti Nurhaliza, S.Pd.',
                'website' => 'https://sekolahdemo.sch.id',
            ]
        );
    }
}
