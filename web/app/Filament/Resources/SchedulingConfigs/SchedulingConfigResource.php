<?php

namespace App\Filament\Resources\SchedulingConfigs;

use App\Enums\PublishStatus;
use App\Filament\Resources\SchedulingConfigs\Pages\ManageSchedulingConfigs;
use App\Models\SchedulingConfig;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class SchedulingConfigResource extends Resource
{
    protected static ?string $model = SchedulingConfig::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;
    protected static string|UnitEnum|null $navigationGroup = 'Jadwal';
    protected static ?string $navigationLabel = 'Konfigurasi Jadwal';
    protected static ?string $modelLabel = 'Konfigurasi Jadwal';
    protected static ?string $pluralModelLabel = 'Konfigurasi Jadwal';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Konfigurasi')->schema([
                Select::make('curriculum_version_id')->label('Versi Kurikulum')
                    ->relationship('curriculumVersion', 'name')->required()->preload()->searchable(),
                TextInput::make('name')->label('Nama Konfigurasi')->required()->maxLength(255),
                Select::make('status')->label('Status')
                    ->options(collect(PublishStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()]))->default('draft')->required(),
                TextInput::make('version_number')->label('Nomor Versi')->numeric()->default(1),
                Textarea::make('description')->label('Deskripsi')->rows(3)->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('curriculumVersion.name')->label('Kurikulum')->sortable(),
                TextColumn::make('name')->label('Nama')->searchable()->sortable()->weight('bold'),
                TextColumn::make('status')->label('Status')->badge()
                    ->color(fn (PublishStatus $state) => $state->color())
                    ->formatStateUsing(fn (PublishStatus $state) => $state->label()),
                TextColumn::make('time_slots_count')->label('Slot Waktu')->counts('timeSlots')->badge()->color('info'),
                TextColumn::make('constraints_count')->label('Constraint')->counts('constraints')->badge()->color('warning'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')
                    ->options(collect(PublishStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])),
            ])
            ->recordActions([ViewAction::make(), EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ManageSchedulingConfigs::route('/')];
    }
}
