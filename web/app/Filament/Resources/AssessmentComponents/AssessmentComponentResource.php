<?php

namespace App\Filament\Resources\AssessmentComponents;

use App\Enums\AssessmentComponentType;
use App\Filament\Resources\AssessmentComponents\Pages\ManageAssessmentComponents;
use App\Models\AssessmentComponent;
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
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class AssessmentComponentResource extends Resource
{
    protected static ?string $model = AssessmentComponent::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static string|UnitEnum|null $navigationGroup = 'Penilaian';
    protected static ?string $navigationLabel = 'Komponen Penilaian';
    protected static ?string $modelLabel = 'Komponen Penilaian';
    protected static ?string $pluralModelLabel = 'Komponen Penilaian';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Komponen')->schema([
                Select::make('curriculum_version_id')->label('Versi Kurikulum')
                    ->relationship('curriculumVersion', 'name')->required()->preload()->searchable(),
                TextInput::make('name')->label('Nama Komponen')->required()->maxLength(255),
                TextInput::make('code')->label('Kode')->required()->maxLength(50),
                Select::make('component_type')->label('Tipe Komponen')
                    ->options(collect(AssessmentComponentType::cases())->mapWithKeys(fn ($t) => [$t->value => $t->label()]))
                    ->required(),
                TextInput::make('weight')->label('Bobot (%)')->numeric()->minValue(0)->maxValue(100)->suffix('%'),
                TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                Toggle::make('is_required')->label('Wajib'),
                Toggle::make('is_active')->label('Aktif')->default(true),
                Textarea::make('description')->label('Deskripsi')->rows(2)->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('curriculumVersion.name')->label('Kurikulum')->sortable()->searchable(),
                TextColumn::make('name')->label('Nama')->searchable()->sortable()->weight('bold'),
                TextColumn::make('code')->label('Kode')->badge()->color('gray'),
                TextColumn::make('component_type')->label('Tipe')->badge()
                    ->formatStateUsing(fn (AssessmentComponentType $state) => $state->label())
                    ->color(fn (AssessmentComponentType $state) => $state->color()),
                TextColumn::make('weight')->label('Bobot')->suffix('%')->sortable(),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->filters([
                SelectFilter::make('curriculum_version_id')->label('Kurikulum')
                    ->relationship('curriculumVersion', 'name'),
                SelectFilter::make('component_type')->label('Tipe')
                    ->options(collect(AssessmentComponentType::cases())->mapWithKeys(fn ($t) => [$t->value => $t->label()])),
            ])
            ->recordActions([ViewAction::make(), EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return ['index' => ManageAssessmentComponents::route('/')];
    }
}
