<?php
namespace App\Filament\Resources\SchedulingConfigs\Pages;
use App\Filament\Resources\SchedulingConfigs\SchedulingConfigResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
class ManageSchedulingConfigs extends ManageRecords
{
    protected static string $resource = SchedulingConfigResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
