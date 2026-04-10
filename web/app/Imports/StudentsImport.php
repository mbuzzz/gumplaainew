<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class StudentsImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    public function model(array $row): ?Student
    {
        return new Student([
            'nis' => $row['nis'],
            'nisn' => $row['nisn'] ?? null,
            'name' => $row['nama'],
            'gender' => $row['jenis_kelamin'] ?? 'laki_laki',
            'birth_place' => $row['tempat_lahir'] ?? null,
            'birth_date' => $row['tanggal_lahir'] ?? null,
            'religion' => $row['agama'] ?? null,
            'address' => $row['alamat'] ?? null,
            'phone' => $row['no_hp'] ?? null,
            'parent_name' => $row['nama_orang_tua'] ?? null,
            'parent_phone' => $row['no_hp_orang_tua'] ?? null,
            'status' => 'aktif',
            'entry_year' => $row['tahun_masuk'] ?? date('Y'),
        ]);
    }

    public function rules(): array
    {
        return [
            'nis' => 'required|unique:students,nis',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|in:laki_laki,perempuan',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'nama.required' => 'Nama wajib diisi.',
        ];
    }
}
