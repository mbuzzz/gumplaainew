<?php

namespace App\Filament\Widgets;

use App\Models\AssessmentFormula;
use App\Models\ReportTemplate;
use App\Models\SchedulingConfig;
use App\Models\TeachingDeviceSchema;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DraftSummaryWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 3;

    protected function getStats(): array
    {
        return [
            Stat::make('Formula Draft', AssessmentFormula::draft()->count())
                ->description('Menunggu publikasi')
                ->color('warning'),
            Stat::make('Template Raport Draft', ReportTemplate::draft()->count())
                ->description('Menunggu publikasi')
                ->color('warning'),
            Stat::make('Schema Perangkat Draft', TeachingDeviceSchema::draft()->count())
                ->description('Menunggu publikasi')
                ->color('warning'),
        ];
    }
}
