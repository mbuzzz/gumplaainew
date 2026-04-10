<?php

namespace App\Models;

use App\Enums\AssessmentComponentType;
use App\Traits\HasSortOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentComponent extends Model
{
    use HasFactory, HasSortOrder;

    protected $fillable = [
        'curriculum_version_id',
        'name',
        'code',
        'component_type',
        'weight',
        'sort_order',
        'is_required',
        'is_active',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'component_type' => AssessmentComponentType::class,
            'weight' => 'decimal:2',
            'is_required' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function curriculumVersion(): BelongsTo
    {
        return $this->belongsTo(CurriculumVersion::class);
    }
}
