<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Traits\HasCreatedUpdatedBy;
use App\Traits\HasPublishState;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchedulingConfig extends Model
{
    use HasFactory, HasPublishState, HasCreatedUpdatedBy;

    protected $fillable = [
        'curriculum_version_id', 'name', 'description',
        'school_days_json', 'status', 'version_number',
        'published_at', 'published_by', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'school_days_json' => 'array',
            'status' => PublishStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function curriculumVersion(): BelongsTo
    {
        return $this->belongsTo(CurriculumVersion::class);
    }

    public function timeSlots(): HasMany
    {
        return $this->hasMany(SchedulingTimeSlot::class)->orderBy('sort_order');
    }

    public function constraints(): HasMany
    {
        return $this->hasMany(SchedulingConstraint::class);
    }
}
