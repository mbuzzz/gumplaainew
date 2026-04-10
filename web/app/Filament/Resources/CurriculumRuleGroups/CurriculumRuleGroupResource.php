<?php

namespace App\Filament\Resources\CurriculumRuleGroups;

use App\Filament\Resources\CurriculumRuleGroups\Pages\ManageCurriculumRuleGroups;
use App\Models\CurriculumRuleGroup;
use App\Models\CurriculumVersion;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class CurriculumRuleGroupResource extends Resource
{
    protected static ?string $model = CurriculumRuleGroup::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquare3Stack3d;
    protected static string|UnitEnum|null $navigationGroup = 'Kurikulum';
    protected static ?string $navigationLabel = 'Kelompok Aturan';
    protected static ?string $modelLabel = 'Kelompok Aturan';
    protected static ?string $pluralModelLabel = 'Kelompok Aturan Kurikulum';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Kelompok Aturan')->schema([
                Select::make('curriculum_version_id')
                    ->label('Versi Kurikulum')
                    ->relationship('curriculumVersion', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(fn (CurriculumVersion $record) => "{$record->name} ({$record->code})"),
                TextInput::make('name')
                    ->label('Nama Kelompok')
                    ->required()
                    ->maxLength(255),
                TextInput::make('code')
                    ->label('Kode')
                    ->required()
                    ->maxLength(50)
                    ->helperText('Kode unik untuk identifikasi, contoh: assessment, report, scheduling'),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ])->columns(2),
            Section::make('Statistik')->schema([
                Placeholder::make('rules_count')
                    ->label('Jumlah Aturan')
                    ->content(fn (?CurriculumRuleGroup $record) => $record?->rules()->count() ?? 0),
            ])->visibleOn('edit'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('curriculumVersion.name')
                    ->label('Kurikulum')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama Kelompok')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('code')
                    ->label('Kode')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('rules_count')
                    ->label('Jumlah Aturan')
                    ->counts('rules')
                    ->badge()
                    ->color('info'),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCurriculumRuleGroups::route('/'),
        ];
    }
}
