<?php

namespace App\Enums;

enum FormulaType: string
{
    case WeightedAverage = 'weighted_average';
    case FixedRule = 'fixed_rule';
    case Custom = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::WeightedAverage => 'Rata-rata Tertimbang',
            self::FixedRule => 'Aturan Tetap',
            self::Custom => 'Kustom',
        };
    }
}
