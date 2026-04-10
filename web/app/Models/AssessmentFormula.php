<?php

namespace App\Models;

use App\Enums\FormulaType;
use App\Enums\PublishStatus;
use App\Traits\HasCreatedUpdatedBy;
use App\Traits\HasPublishState;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AssessmentFormula extends Model
{
    use HasFactory, HasPublishState, HasCreatedUpdatedBy;

    protected $fillable = [
        'curriculum_version_id',
        'name',
        'code',
        'formula_type',
        'formula_json',
        'description',
        'status',
        'version_number',
        'published_at',
        'published_by',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'formula_type' => FormulaType::class,
            'formula_json' => 'array',
            'status' => PublishStatus::class,
            'published_at' => 'datetime',
            'version_number' => 'integer',
        ];
    }

    public function curriculumVersion(): BelongsTo
    {
        return $this->belongsTo(CurriculumVersion::class);
    }

    public function components(): BelongsToMany
    {
        return $this->belongsToMany(AssessmentComponent::class, 'assessment_formula_components')
            ->withPivot('weight_override', 'sort_order')
            ->orderByPivot('sort_order');
    }
}
