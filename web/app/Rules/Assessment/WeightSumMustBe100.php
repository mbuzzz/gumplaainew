<?php

namespace App\Rules\Assessment;

use App\Models\AssessmentComponent;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validates that the total weight of all assessment components
 * for a given curriculum version does not exceed 100.
 *
 * Usage in form: Rule::make('weight')->rules([new WeightSumMustBe100($curriculumVersionId, $excludeId)])
 */
class WeightSumMustBe100 implements ValidationRule
{
    public function __construct(
        protected int $curriculumVersionId,
        protected ?int $excludeId = null
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $existingSum = AssessmentComponent::where('curriculum_version_id', $this->curriculumVersionId)
            ->when($this->excludeId, fn ($q) => $q->where('id', '!=', $this->excludeId))
            ->sum('weight');

        $total = $existingSum + (float) $value;

        if ($total > 100) {
            $fail("Total bobot komponen penilaian tidak boleh melebihi 100% (saat ini akan menjadi {$total}%).");
        }
    }
}
