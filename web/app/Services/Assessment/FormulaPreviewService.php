<?php

namespace App\Services\Assessment;

use App\Models\AssessmentComponent;
use App\Models\AssessmentFormula;

/**
 * Previews the result of an AssessmentFormula given a set of sample scores.
 * Used for the "Simulasi Formula" feature before publishing.
 */
class FormulaPreviewService
{
    /**
     * Calculate final grade from a formula and sample component scores.
     *
     * @param  AssessmentFormula $formula
     * @param  array  $scores   [{component_id => score_value}, ...]
     * @return array  {final_score, breakdown, formula_type, is_valid}
     */
    public function preview(AssessmentFormula $formula, array $scores): array
    {
        $formula->loadMissing('components');
        $formulaType = $formula->formula_type->value ?? $formula->formula_type;

        return match (true) {
            str_contains($formulaType, 'weighted') => $this->calculateWeighted($formula, $scores),
            str_contains($formulaType, 'average')  => $this->calculateSimpleAverage($formula, $scores),
            $formulaType === 'custom'               => $this->calculateCustom($formula, $scores),
            default                                 => $this->calculateWeighted($formula, $scores),
        };
    }

    /**
     * Validate formula weights sum (should be 100% for weighted).
     */
    public function validateWeights(AssessmentFormula $formula): array
    {
        $formula->loadMissing('components');
        $total = $formula->components->reduce(function ($carry, $component) {
            $weight = $component->pivot->weight_override ?? $component->weight;
            return $carry + (float) $weight;
        }, 0.0);

        return [
            'total_weight'  => round($total, 2),
            'is_valid'      => abs($total - 100) < 0.01,
            'difference'    => round(100 - $total, 2),
        ];
    }

    // ── Private calculators ─────────────────────────────────────────

    private function calculateWeighted(AssessmentFormula $formula, array $scores): array
    {
        $breakdown    = [];
        $weightedSum  = 0.0;
        $totalWeight  = 0.0;
        $missingComponents = [];

        foreach ($formula->components as $component) {
            $weight = (float) ($component->pivot->weight_override ?? $component->weight);
            $score  = isset($scores[$component->id]) ? (float) $scores[$component->id] : null;

            if ($score === null) {
                $missingComponents[] = $component->name;
            }

            $contribution = $score !== null ? ($score * $weight / 100) : 0;
            $weightedSum += $contribution;
            $totalWeight += $weight;

            $breakdown[] = [
                'component_id'   => $component->id,
                'component_name' => $component->name,
                'component_code' => $component->code,
                'weight'         => $weight,
                'score'          => $score,
                'contribution'   => round($contribution, 2),
            ];
        }

        $finalScore = $totalWeight > 0 ? round($weightedSum, 2) : 0;

        return [
            'formula_type'       => 'weighted_average',
            'final_score'        => $finalScore,
            'letter_grade'       => $this->toLetterGrade($finalScore),
            'predikat'           => $this->toPredikat($finalScore),
            'total_weight'       => round($totalWeight, 2),
            'breakdown'          => $breakdown,
            'missing_components' => $missingComponents,
            'is_valid'           => empty($missingComponents) && abs($totalWeight - 100) < 0.01,
            'warnings'           => $this->buildWarnings($totalWeight, $missingComponents),
        ];
    }

    private function calculateSimpleAverage(AssessmentFormula $formula, array $scores): array
    {
        $breakdown = [];
        $sum       = 0.0;
        $count     = 0;

        foreach ($formula->components as $component) {
            $score = isset($scores[$component->id]) ? (float) $scores[$component->id] : null;
            $sum  += $score ?? 0;
            if ($score !== null) $count++;

            $breakdown[] = [
                'component_id'   => $component->id,
                'component_name' => $component->name,
                'score'          => $score,
                'contribution'   => $score ?? 0,
            ];
        }

        $finalScore = $count > 0 ? round($sum / $count, 2) : 0;

        return [
            'formula_type' => 'simple_average',
            'final_score'  => $finalScore,
            'letter_grade' => $this->toLetterGrade($finalScore),
            'predikat'     => $this->toPredikat($finalScore),
            'breakdown'    => $breakdown,
            'is_valid'     => $count === $formula->components->count(),
            'warnings'     => $count < $formula->components->count()
                ? ["Ada {$formula->components->count()} komponen, hanya $count yang terisi."]
                : [],
        ];
    }

    private function calculateCustom(AssessmentFormula $formula, array $scores): array
    {
        // Custom formula uses formula_json for expression
        // For now, fall back to weighted
        return $this->calculateWeighted($formula, $scores);
    }

    private function toLetterGrade(float $score): string
    {
        return match (true) {
            $score >= 90 => 'A',
            $score >= 80 => 'B',
            $score >= 70 => 'C',
            $score >= 60 => 'D',
            default      => 'E',
        };
    }

    private function toPredikat(float $score): string
    {
        return match (true) {
            $score >= 90 => 'Sangat Baik',
            $score >= 80 => 'Baik',
            $score >= 70 => 'Cukup',
            $score >= 60 => 'Perlu Bimbingan',
            default      => 'Kurang',
        };
    }

    private function buildWarnings(float $totalWeight, array $missingComponents): array
    {
        $warnings = [];
        if (abs($totalWeight - 100) > 0.01) {
            $warnings[] = "Total bobot {$totalWeight}%, seharusnya 100%.";
        }
        if (!empty($missingComponents)) {
            $warnings[] = "Nilai belum diisi untuk: " . implode(', ', $missingComponents) . ".";
        }
        return $warnings;
    }
}
