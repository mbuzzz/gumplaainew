<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['name' => 'Pendidikan Agama Islam', 'code' => 'PAI', 'category' => 'wajib', 'credit_hours' => 3, 'sort_order' => 1],
            ['name' => 'Pendidikan Pancasila & Kewarganegaraan', 'code' => 'PPKn', 'category' => 'wajib', 'credit_hours' => 3, 'sort_order' => 2],
            ['name' => 'Bahasa Indonesia', 'code' => 'BIN', 'category' => 'wajib', 'credit_hours' => 6, 'sort_order' => 3],
            ['name' => 'Matematika', 'code' => 'MTK', 'category' => 'wajib', 'credit_hours' => 5, 'sort_order' => 4],
            ['name' => 'Ilmu Pengetahuan Alam', 'code' => 'IPA', 'category' => 'wajib', 'credit_hours' => 5, 'sort_order' => 5],
            ['name' => 'Ilmu Pengetahuan Sosial', 'code' => 'IPS', 'category' => 'wajib', 'credit_hours' => 4, 'sort_order' => 6],
            ['name' => 'Bahasa Inggris', 'code' => 'BING', 'category' => 'wajib', 'credit_hours' => 4, 'sort_order' => 7],
            ['name' => 'Seni Budaya', 'code' => 'SB', 'category' => 'wajib', 'credit_hours' => 3, 'sort_order' => 8],
            ['name' => 'Pendidikan Jasmani, Olahraga & Kesehatan', 'code' => 'PJOK', 'category' => 'wajib', 'credit_hours' => 3, 'sort_order' => 9],
            ['name' => 'Prakarya', 'code' => 'PKR', 'category' => 'wajib', 'credit_hours' => 2, 'sort_order' => 10],
            ['name' => 'Bahasa Daerah', 'code' => 'BD', 'category' => 'muatan_lokal', 'credit_hours' => 2, 'sort_order' => 11],
        ];

        foreach ($subjects as $subject) {
            Subject::firstOrCreate(
                ['code' => $subject['code']],
                array_merge($subject, ['is_active' => true])
            );
        }
    }
}
