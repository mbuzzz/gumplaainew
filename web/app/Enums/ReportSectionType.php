<?php

namespace App\Enums;

enum ReportSectionType: string
{
    case StudentIdentity = 'student_identity';
    case ScoreSummary = 'score_summary';
    case Description = 'description';
    case Attendance = 'attendance';
    case Extracurricular = 'extracurricular';
    case HomeroomNotes = 'homeroom_notes';

    public function label(): string
    {
        return match ($this) {
            self::StudentIdentity => 'Identitas Siswa',
            self::ScoreSummary => 'Ringkasan Nilai',
            self::Description => 'Deskripsi',
            self::Attendance => 'Kehadiran',
            self::Extracurricular => 'Ekstrakurikuler',
            self::HomeroomNotes => 'Catatan Wali Kelas',
        };
    }
}
