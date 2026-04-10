<?php

namespace App\Filament\Resources\ReportTemplates;

use App\Enums\PublishStatus;
use App\Filament\Resources\ReportTemplates\Pages\ManageReportTemplates;
use App\Models\ReportTemplate;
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

class ReportTemplateResource extends Resource
{
    protected static ?string $model = ReportTemplate::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;
    protected static string|UnitEnum|null $navigationGroup = 'Raport';
    protected static ?string $navigationLabel = 'Template Raport';
    protected static ?string $modelLabel = 'Template Raport';
    protected static ?string $pluralModelLabel = 'Template Raport';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Template')->schema([
                Select::make('curriculum_version_id')->label('Versi Kurikulum')
                    ->relationship('curriculumVersion', 'name')->required()->preload()->searchable(),
                TextInput::make('name')->label('Nama Template')->required()->maxLength(255),
                TextInput::make('code')->label('Kode')->required()->maxLength(50),
                TextInput::make('layout_type')->label('Tipe Layout')->default('default'),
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
                TextColumn::make('code')->label('Kode')->badge()->color('gray'),
                TextColumn::make('status')->label('Status')->badge()
                    ->color(fn (PublishStatus $state) => $state->color())
                    ->formatStateUsing(fn (PublishStatus $state) => $state->label()),
                TextColumn::make('sections_count')->label('Section')->counts('sections')->badge()->color('info'),
                TextColumn::make('version_number')->label('Versi')->badge()->color('gray'),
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
        return ['index' => ManageReportTemplates::route('/')];
    }
}
