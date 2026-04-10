<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentFormulaComponent extends Model
{
    protected $fillable = [
        'assessment_formula_id',
        'assessment_component_id',
        'weight_override',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'weight_override' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }

    public function formula(): BelongsTo
    {
        return $this->belongsTo(AssessmentFormula::class, 'assessment_formula_id');
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(AssessmentComponent::class, 'assessment_component_id');
    }
}
