<?php

namespace App\Imports;

use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class TeachersImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    public function model(array $row): ?TeacherProfile
    {
        // Create user account for the teacher
        $user = User::create([
            'name' => $row['nama'],
            'username' => $row['username'] ?? strtolower(str_replace(' ', '.', $row['nama'])),
            'email' => $row['email'],
            'password' => Hash::make($row['password'] ?? 'password'),
            'is_active' => true,
        ]);

        $user->assignRole('Guru');

        return new TeacherProfile([
            'user_id' => $user->id,
            'nip' => $row['nip'] ?? null,
            'gender' => $row['jenis_kelamin'] ?? 'laki_laki',
            'phone' => $row['no_hp'] ?? null,
            'education' => $row['pendidikan'] ?? null,
            'status' => 'aktif',
        ]);
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'jenis_kelamin' => 'nullable|in:laki_laki,perempuan',
        ];
    }
}
