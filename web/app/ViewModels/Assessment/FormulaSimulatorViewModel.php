<?php

namespace App\ViewModels\Assessment;

use App\Models\AssessmentFormula;
use App\Services\Assessment\FormulaPreviewService;

/**
 * ViewModel for the Formula Simulator UI.
 * Prepares data for the Livewire simulator component.
 */
class FormulaSimulatorViewModel
{
    public readonly array $components;
    public readonly string $formulaName;
    public readonly string $formulaType;
    public readonly array $weightValidation;

    public function __construct(
        public readonly AssessmentFormula $formula,
        private FormulaPreviewService $previewService,
    ) {
        $formula->loadMissing('components');

        $this->formulaName  = $formula->name;
        $this->formulaType  = $formula->formula_type->value ?? $formula->formula_type;
        $this->weightValidation = $previewService->validateWeights($formula);

        $this->components = $formula->components->map(fn ($c) => [
            'id'     => $c->id,
            'name'   => $c->name,
            'code'   => $c->code,
            'weight' => (float) ($c->pivot->weight_override ?? $c->weight),
        ])->values()->toArray();
    }

    /**
     * Run simulation with given scores.
     */
    public function simulate(array $scores): array
    {
        return $this->previewService->preview($this->formula, $scores);
    }

    /**
     * Default empty scores for UI initialization.
     */
    public function emptyScores(): array
    {
        return collect($this->components)->mapWithKeys(fn ($c) => [$c['id'] => null])->toArray();
    }
}
