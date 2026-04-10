<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    public function query()
    {
        return Student::query()->orderBy('name');
    }

    public function headings(): array
    {
        return [
            'NIS', 'NISN', 'Nama', 'Jenis Kelamin', 'Tempat Lahir',
            'Tanggal Lahir', 'Agama', 'Alamat', 'No HP',
            'Nama Orang Tua', 'No HP Orang Tua', 'Status', 'Tahun Masuk',
        ];
    }

    public function map($student): array
    {
        return [
            $student->nis,
            $student->nisn,
            $student->name,
            $student->gender?->label() ?? '-',
            $student->birth_place,
            $student->birth_date?->format('d/m/Y'),
            $student->religion,
            $student->address,
            $student->phone,
            $student->parent_name,
            $student->parent_phone,
            $student->status?->label() ?? '-',
            $student->entry_year,
        ];
    }
}
