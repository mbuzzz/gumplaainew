<?php

namespace App\Enums;

enum SubjectCategory: string
{
    case Wajib = 'wajib';
    case MuatanLokal = 'muatan_lokal';
    case Kejuruan = 'kejuruan';
    case Peminatan = 'peminatan';

    public function label(): string
    {
        return match ($this) {
            self::Wajib => 'Wajib',
            self::MuatanLokal => 'Muatan Lokal',
            self::Kejuruan => 'Kejuruan',
            self::Peminatan => 'Peminatan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Wajib => 'primary',
            self::MuatanLokal => 'info',
            self::Kejuruan => 'warning',
            self::Peminatan => 'success',
        };
    }
}
