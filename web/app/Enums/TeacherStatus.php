<?php

namespace App\Enums;

enum TeacherStatus: string
{
    case Aktif = 'aktif';
    case NonAktif = 'non_aktif';
    case Pindah = 'pindah';
    case Pensiun = 'pensiun';

    public function label(): string
    {
        return match ($this) {
            self::Aktif => 'Aktif',
            self::NonAktif => 'Non-Aktif',
            self::Pindah => 'Pindah',
            self::Pensiun => 'Pensiun',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Aktif => 'success',
            self::NonAktif => 'gray',
            self::Pindah => 'warning',
            self::Pensiun => 'info',
        };
    }
}
