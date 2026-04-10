<?php

namespace App\Filament\Widgets;

use App\Enums\PublishStatus;
use App\Models\CurriculumVersion;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ActiveCurriculumWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $published = CurriculumVersion::published()->count();
        $draft = CurriculumVersion::draft()->count();
        $archived = CurriculumVersion::archived()->count();

        return [
            Stat::make('Kurikulum Aktif', $published)
                ->description('Dipublikasikan')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Kurikulum Draft', $draft)
                ->description('Menunggu publikasi')
                ->descriptionIcon('heroicon-m-pencil-square')
                ->color('warning'),
            Stat::make('Kurikulum Arsip', $archived)
                ->description('Diarsipkan')
                ->descriptionIcon('heroicon-m-archive-box')
                ->color('gray'),
        ];
    }
}
