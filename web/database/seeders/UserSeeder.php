<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the default Super Admin user.
     */
    public function run(): void
    {
        $roles = [
            ['role' => 'Super Admin', 'username' => 'superadmin', 'name' => 'Super Admin'],
            ['role' => 'Admin Sekolah', 'username' => 'adminsekolah', 'name' => 'Admin Sekolah'],
            ['role' => 'Waka Kurikulum', 'username' => 'wakakurikulum', 'name' => 'Waka Kurikulum'],
            ['role' => 'Kepala Sekolah', 'username' => 'kepalasekolah', 'name' => 'Kepala Sekolah'],
            ['role' => 'Guru', 'username' => 'guru1', 'name' => 'Guru Mata Pelajaran'],
            ['role' => 'Wali Kelas', 'username' => 'walikelas1', 'name' => 'Wali Kelas VII'],
        ];

        foreach ($roles as $r) {
            $email = $r['username'] . '@gumpla.web.id';

            $user = User::firstOrCreate(
                ['username' => $r['username']],
                [
                    'name' => $r['name'],
                    'email' => $email,
                    'password' => Hash::make('password'),
                    'is_active' => true,
                ]
            );

            // Assign role
            $user->assignRole($r['role']);

            // If it's a teacher/homeroom type, give them a teacher profile if they don't have one
            if (in_array($r['role'], ['Guru', 'Wali Kelas']) && !$user->teacherProfile) {
                $user->teacherProfile()->create([
                    'nip' => '19800101200501100' . rand(1, 9),
                    'gender' => 'laki_laki',
                    'phone' => '0812' . rand(10000000, 99999999),
                    'status' => 'aktif',
                ]);
            }
        }
    }
}
