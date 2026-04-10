<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed default roles.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Admin',
                'guard_name' => 'web',
            ],
            [
                'name' => 'Admin Sekolah',
                'guard_name' => 'web',
            ],
            [
                'name' => 'Waka Kurikulum',
                'guard_name' => 'web',
            ],
            [
                'name' => 'Kepala Sekolah',
                'guard_name' => 'web',
            ],
            [
                'name' => 'Guru',
                'guard_name' => 'web',
            ],
            [
                'name' => 'Wali Kelas',
                'guard_name' => 'web',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name'], 'guard_name' => $role['guard_name']],
                $role
            );
        }
    }
}
