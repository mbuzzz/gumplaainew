<?php

namespace App\Enums;

enum StudentStatus: string
{
    case Aktif = 'aktif';
    case Alumni = 'alumni';
    case MutasiKeluar = 'mutasi_keluar';
    case MutasiMasuk = 'mutasi_masuk';
    case Dropout = 'dropout';
    case TinggalKelas = 'tinggal_kelas';

    public function label(): string
    {
        return match ($this) {
            self::Aktif => 'Aktif',
            self::Alumni => 'Alumni',
            self::MutasiKeluar => 'Mutasi Keluar',
            self::MutasiMasuk => 'Mutasi Masuk',
            self::Dropout => 'Dropout',
            self::TinggalKelas => 'Tinggal Kelas',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Aktif => 'success',
            self::Alumni => 'info',
            self::MutasiKeluar => 'warning',
            self::MutasiMasuk => 'primary',
            self::Dropout => 'danger',
            self::TinggalKelas => 'gray',
        };
    }
}
