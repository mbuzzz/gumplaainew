<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Foundation
            RoleSeeder::class,
            PermissionSeeder::class,
            UserSeeder::class,
            SchoolProfileSeeder::class,
            SystemSettingSeeder::class,
            AcademicYearSeeder::class,
            SemesterSeeder::class,

            // Master Data
            ClassLevelSeeder::class,
            SubjectSeeder::class,

            // Curriculum Default Templates
            DefaultCurriculumSeeder::class,
            DefaultAssessmentComponentSeeder::class,
            DefaultReportTemplateSeeder::class,
            DefaultTeachingDeviceSchemaSeeder::class,
            DefaultSchedulingConfigSeeder::class,
        ]);
    }
}
