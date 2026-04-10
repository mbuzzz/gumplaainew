<?php
namespace App\Filament\Resources\AssessmentFormulas\Pages;
use App\Filament\Resources\AssessmentFormulas\AssessmentFormulaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
class ManageAssessmentFormulas extends ManageRecords
{
    protected static string $resource = AssessmentFormulaResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
