<?php

namespace App\Filament\Resources\Subjects;

use App\Enums\SubjectCategory;
use App\Filament\Resources\Subjects\Pages\ManageSubjects;
use App\Helpers\SchoolHelper;
use App\Models\Subject;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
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

class SubjectResource extends Resource
{
    protected static ?string $model = Subject::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookmarkSquare;
    protected static string|UnitEnum|null $navigationGroup = 'Master Data';
    protected static ?string $navigationLabel = 'Mata Pelajaran';
    protected static ?string $modelLabel = 'Mata Pelajaran';
    protected static ?string $pluralModelLabel = 'Mata Pelajaran';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Mata Pelajaran')->schema([
                TextInput::make('name')->label('Nama Mapel')->required()->maxLength(255),
                TextInput::make('code')->label('Kode')->required()->maxLength(50),
                Select::make('category')->label('Kategori')
                    ->options(collect(SubjectCategory::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                    ->required(),
                TextInput::make('credit_hours')->label('Jam/Minggu')->numeric()->default(2)->minValue(1),
                Select::make('curriculum_version_id')->label('Versi Kurikulum')
                    ->relationship('curriculumVersion', 'name')->nullable()->preload()->searchable(),
                Select::make('department_id')->label('Jurusan')
                    ->relationship('department', 'name')->nullable()->preload()->searchable()
                    ->visible(fn () => SchoolHelper::isSmk()),
                TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                Toggle::make('is_active')->label('Aktif')->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->sortable()->weight('bold'),
                TextColumn::make('code')->label('Kode')->badge()->color('gray'),
                TextColumn::make('category')->label('Kategori')->badge()
                    ->formatStateUsing(fn (SubjectCategory $state) => $state->label())
                    ->color(fn (SubjectCategory $state) => $state->color()),
                TextColumn::make('credit_hours')->label('Jam')->suffix(' jam')->sortable(),
                TextColumn::make('department.name')->label('Jurusan')->placeholder('Umum')
                    ->visible(fn () => SchoolHelper::isSmk()),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->filters([
                SelectFilter::make('category')->label('Kategori')
                    ->options(collect(SubjectCategory::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])),
            ])
            ->recordActions([ViewAction::make(), EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return ['index' => ManageSubjects::route('/')];
    }
}
