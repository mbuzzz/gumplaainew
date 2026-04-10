<?php

namespace App\Models;

use App\Enums\SubjectCategory;
use App\Traits\HasSortOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subject extends Model
{
    use HasFactory, HasSortOrder;

    protected $fillable = [
        'curriculum_version_id', 'department_id', 'name', 'code',
        'category', 'credit_hours', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'category' => SubjectCategory::class,
            'credit_hours' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function curriculumVersion(): BelongsTo
    {
        return $this->belongsTo(CurriculumVersion::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
