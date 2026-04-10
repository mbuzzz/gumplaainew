<?php

namespace App\Enums;

enum AssessmentComponentType: string
{
    case Knowledge = 'knowledge';
    case Skill = 'skill';
    case Attitude = 'attitude';
    case Project = 'project';

    public function label(): string
    {
        return match ($this) {
            self::Knowledge => 'Pengetahuan',
            self::Skill => 'Keterampilan',
            self::Attitude => 'Sikap',
            self::Project => 'Projek',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Knowledge => 'info',
            self::Skill => 'success',
            self::Attitude => 'warning',
            self::Project => 'primary',
        };
    }
}
