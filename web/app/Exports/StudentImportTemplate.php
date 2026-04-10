<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentImportTemplate implements WithHeadings
{
    use Exportable;

    public function headings(): array
    {
        return [
            'nis', 'nisn', 'nama', 'jenis_kelamin', 'tempat_lahir',
            'tanggal_lahir', 'agama', 'alamat', 'no_hp',
            'nama_orang_tua', 'no_hp_orang_tua', 'tahun_masuk',
        ];
    }
}
