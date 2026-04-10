<?php

namespace App\Enums;

enum RuleType: string
{
    case Text = 'text';
    case Boolean = 'boolean';
    case Number = 'number';
    case Json = 'json';
    case Array = 'array';
    case FormulaRef = 'formula_ref';
    case TemplateRef = 'template_ref';

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Teks',
            self::Boolean => 'Ya/Tidak',
            self::Number => 'Angka',
            self::Json => 'JSON',
            self::Array => 'Array',
            self::FormulaRef => 'Referensi Formula',
            self::TemplateRef => 'Referensi Template',
        };
    }
}
