<?php

namespace App\Exports;

use App\Models\TeacherProfile;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TeachersExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    public function query()
    {
        return TeacherProfile::query()->with('user')->orderBy('id');
    }

    public function headings(): array
    {
        return [
            'Nama', 'Email', 'NIP', 'Jenis Kelamin', 'No HP',
            'Pendidikan', 'Status', 'Tanggal Bergabung',
        ];
    }

    public function map($teacher): array
    {
        return [
            $teacher->user->name ?? '-',
            $teacher->user->email ?? '-',
            $teacher->nip,
            $teacher->gender?->label() ?? '-',
            $teacher->phone,
            $teacher->education,
            $teacher->status?->label() ?? '-',
            $teacher->joined_at?->format('d/m/Y'),
        ];
    }
}
