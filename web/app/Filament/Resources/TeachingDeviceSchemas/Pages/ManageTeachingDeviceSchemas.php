<?php
namespace App\Filament\Resources\TeachingDeviceSchemas\Pages;
use App\Filament\Resources\TeachingDeviceSchemas\TeachingDeviceSchemaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
class ManageTeachingDeviceSchemas extends ManageRecords
{
    protected static string $resource = TeachingDeviceSchemaResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
