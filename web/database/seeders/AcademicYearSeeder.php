<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    /**
     * Seed default academic year with semesters.
     */
    public function run(): void
    {
        $academicYear = AcademicYear::firstOrCreate(
            ['name' => '2026/2027'],
            [
                'name' => '2026/2027',
                'start_date' => '2026-07-14',
                'end_date' => '2027-06-30',
                'is_active' => true,
                'description' => 'Tahun Ajaran 2026/2027',
            ]
        );

        Semester::firstOrCreate(
            ['academic_year_id' => $academicYear->id, 'name' => 'Ganjil'],
            [
                'academic_year_id' => $academicYear->id,
                'name' => 'Ganjil',
                'start_date' => '2026-07-14',
                'end_date' => '2026-12-20',
                'is_active' => true,
            ]
        );

        Semester::firstOrCreate(
            ['academic_year_id' => $academicYear->id, 'name' => 'Genap'],
            [
                'academic_year_id' => $academicYear->id,
                'name' => 'Genap',
                'start_date' => '2027-01-05',
                'end_date' => '2027-06-30',
                'is_active' => false,
            ]
        );
    }
}
