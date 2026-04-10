<?php

namespace App\Enums;

enum FieldType: string
{
    case Text = 'text';
    case Textarea = 'textarea';
    case Select = 'select';
    case Number = 'number';
    case Date = 'date';
    case Checkbox = 'checkbox';
    case Radio = 'radio';

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Teks',
            self::Textarea => 'Teks Panjang',
            self::Select => 'Pilihan Dropdown',
            self::Number => 'Angka',
            self::Date => 'Tanggal',
            self::Checkbox => 'Kotak Centang',
            self::Radio => 'Pilihan Radio',
        };
    }
}
