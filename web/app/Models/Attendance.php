<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'classroom_id', 'academic_year_id', 'semester_id',
        'date', 'status', 'notes', 'recorded_by',
    ];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    // Status constants
    const STATUS_HADIR = 'hadir';
    const STATUS_IZIN  = 'izin';
    const STATUS_SAKIT = 'sakit';
    const STATUS_ALPHA = 'alpha';

    public static function statusOptions(): array
    {
        return [
            self::STATUS_HADIR => 'Hadir',
            self::STATUS_IZIN  => 'Izin',
            self::STATUS_SAKIT => 'Sakit',
            self::STATUS_ALPHA => 'Alpha',
        ];
    }

    // ── Relationships ──────────────────────────────────────────────
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    // ── Scopes ─────────────────────────────────────────────────────
    public function scopeForClassroom($query, int $classroomId)
    {
        return $query->where('classroom_id', $classroomId);
    }

    public function scopeOnDate($query, string $date)
    {
        return $query->where('date', $date);
    }

    public function scopeForStudent($query, int $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeAlpha($query)
    {
        return $query->where('status', self::STATUS_ALPHA);
    }
}
