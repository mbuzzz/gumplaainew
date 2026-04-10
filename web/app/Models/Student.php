<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\StudentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nis', 'nisn', 'name', 'gender', 'birth_place', 'birth_date',
        'religion', 'address', 'phone', 'parent_name', 'parent_phone',
        'photo', 'status', 'entry_year', 'entry_class_level_id',
    ];

    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
            'status' => StudentStatus::class,
            'birth_date' => 'date',
        ];
    }

    public function entryClassLevel(): BelongsTo
    {
        return $this->belongsTo(ClassLevel::class, 'entry_class_level_id');
    }

    public function classrooms(): HasMany
    {
        return $this->hasMany(StudentClassroom::class);
    }

    public function currentClassroom()
    {
        return $this->hasOne(StudentClassroom::class)
            ->where('status', 'aktif')
            ->latest('enrolled_at');
    }

    // --- Scopes ---

    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeInClassroom($query, int $classroomId)
    {
        return $query->whereHas('classrooms', function ($q) use ($classroomId) {
            $q->where('classroom_id', $classroomId)->where('status', 'aktif');
        });
    }

    public function scopeActiveOrAlumni($query)
    {
        return $query->whereIn('status', ['aktif', 'alumni']);
    }
}
