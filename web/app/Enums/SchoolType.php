<?php

namespace App\Enums;

enum SchoolType: string
{
    case SD = 'sd';
    case SMP = 'smp';
    case MTs = 'mts';
    case SMA = 'sma';
    case MA = 'ma';
    case SMK = 'smk';

    public function label(): string
    {
        return match ($this) {
            self::SD => 'SD',
            self::SMP => 'SMP',
            self::MTs => 'MTs',
            self::SMA => 'SMA',
            self::MA => 'MA',
            self::SMK => 'SMK',
        };
    }

    public function hasDepartment(): bool
    {
        return $this === self::SMK;
    }
}
