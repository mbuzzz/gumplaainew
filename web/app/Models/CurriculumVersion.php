<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Traits\HasCreatedUpdatedBy;
use App\Traits\HasPublishState;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CurriculumVersion extends Model
{
    use HasFactory, HasPublishState, HasCreatedUpdatedBy;

    protected $fillable = [
        'name',
        'code',
        'version_number',
        'status',
        'description',
        'effective_date',
        'cloned_from_id',
        'published_at',
        'published_by',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => PublishStatus::class,
            'effective_date' => 'date',
            'published_at' => 'datetime',
            'version_number' => 'integer',
        ];
    }

    // --- Relationships ---

    public function clonedFrom(): BelongsTo
    {
        return $this->belongsTo(self::class, 'cloned_from_id');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function ruleGroups(): HasMany
    {
        return $this->hasMany(CurriculumRuleGroup::class);
    }

    public function assessmentComponents(): HasMany
    {
        return $this->hasMany(AssessmentComponent::class);
    }

    public function assessmentFormulas(): HasMany
    {
        return $this->hasMany(AssessmentFormula::class);
    }

    public function reportTemplates(): HasMany
    {
        return $this->hasMany(ReportTemplate::class);
    }

    public function teachingDeviceSchemas(): HasMany
    {
        return $this->hasMany(TeachingDeviceSchema::class);
    }

    public function schedulingConfigs(): HasMany
    {
        return $this->hasMany(SchedulingConfig::class);
    }
}
