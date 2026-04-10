<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\TeacherStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeacherProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nip', 'gender', 'address', 'phone', 'photo',
        'birth_place', 'birth_date', 'education', 'status', 'joined_at',
    ];

    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
            'status' => TeacherStatus::class,
            'birth_date' => 'date',
            'joined_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function teacherSubjects(): HasMany
    {
        return $this->hasMany(TeacherSubject::class);
    }
}
