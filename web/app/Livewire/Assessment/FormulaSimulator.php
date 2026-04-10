<?php

namespace App\Livewire\Assessment;

use App\Models\AssessmentFormula;
use App\Services\Assessment\FormulaPreviewService;
use App\ViewModels\Assessment\FormulaSimulatorViewModel;
use Livewire\Component;

/**
 * Livewire Formula Simulator.
 * Used inside AssessmentFormulaResource as an embedded panel.
 * Allows Waka Kurikulum to test formula results with sample scores before publishing.
 */
class FormulaSimulator extends Component
{
    public int $formulaId;

    /** @var array [component_id => score_value] */
    public array $scores = [];

    public ?array $result = null;
    public bool $simulated = false;

    public function mount(int $formulaId): void
    {
        $this->formulaId = $formulaId;
        $formula = AssessmentFormula::with('components')->findOrFail($formulaId);
        $vm = $this->makeViewModel($formula);
        $this->scores = $vm->emptyScores();
    }

    public function simulate(): void
    {
        $formula = AssessmentFormula::with('components')->findOrFail($this->formulaId);
        $vm = $this->makeViewModel($formula);

        // Convert empty strings to null
        $cleanScores = array_map(fn ($v) => $v !== '' && $v !== null ? (float) $v : null, $this->scores);

        $this->result    = $vm->simulate($cleanScores);
        $this->simulated = true;
    }

    public function resetSimulator(): void
    {
        $formula = AssessmentFormula::with('components')->findOrFail($this->formulaId);
        $vm = $this->makeViewModel($formula);
        $this->scores    = $vm->emptyScores();
        $this->result    = null;
        $this->simulated = false;
    }

    public function render()
    {
        $formula = AssessmentFormula::with('components')->findOrFail($this->formulaId);
        $vm = $this->makeViewModel($formula);

        return view('livewire.assessment.formula-simulator', [
            'vm'      => $vm,
            'formula' => $formula,
        ]);
    }

    private function makeViewModel(AssessmentFormula $formula): FormulaSimulatorViewModel
    {
        return new FormulaSimulatorViewModel($formula, app(FormulaPreviewService::class));
    }
}
