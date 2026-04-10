<?php

namespace Database\Seeders;

use App\Models\ClassLevel;
use Illuminate\Database\Seeder;

class ClassLevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['name' => 'VII', 'level_order' => 7],
            ['name' => 'VIII', 'level_order' => 8],
            ['name' => 'IX', 'level_order' => 9],
        ];

        foreach ($levels as $level) {
            ClassLevel::firstOrCreate(
                ['name' => $level['name']],
                array_merge($level, ['is_active' => true])
            );
        }
    }
}
