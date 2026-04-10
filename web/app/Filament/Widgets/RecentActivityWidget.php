<?php

namespace App\Filament\Widgets;

use App\Models\AuditLog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentActivityWidget extends TableWidget
{
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Aktivitas Terakhir';

    public function table(Table $table): Table
    {
        return $table
            ->query(AuditLog::query()->latest('created_at')->limit(10))
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Pengguna'),
                TextColumn::make('module_name')
                    ->label('Modul')
                    ->badge()
                    ->color('primary'),
                TextColumn::make('action')
                    ->label('Aksi')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'created' => 'success',
                        'updated' => 'info',
                        'deleted' => 'danger',
                        'published' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('entity_type')
                    ->label('Entitas'),
            ])
            ->paginated(false);
    }
}
