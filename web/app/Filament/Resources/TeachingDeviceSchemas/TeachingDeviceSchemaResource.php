<?php

namespace App\Filament\Resources\TeachingDeviceSchemas;

use App\Enums\PublishStatus;
use App\Filament\Resources\TeachingDeviceSchemas\Pages\ManageTeachingDeviceSchemas;
use App\Models\TeachingDeviceSchema;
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

class TeachingDeviceSchemaResource extends Resource
{
    protected static ?string $model = TeachingDeviceSchema::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentDuplicate;
    protected static string|UnitEnum|null $navigationGroup = 'Perangkat Ajar';
    protected static ?string $navigationLabel = 'Schema Perangkat Ajar';
    protected static ?string $modelLabel = 'Schema Perangkat Ajar';
    protected static ?string $pluralModelLabel = 'Schema Perangkat Ajar';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Schema')->schema([
                Select::make('curriculum_version_id')->label('Versi Kurikulum')
                    ->relationship('curriculumVersion', 'name')->required()->preload()->searchable(),
                TextInput::make('name')->label('Nama Schema')->required()->maxLength(255),
                TextInput::make('code')->label('Kode')->required()->maxLength(50),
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
                TextColumn::make('fields_count')->label('Field')->counts('fields')->badge()->color('info'),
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
        return ['index' => ManageTeachingDeviceSchemas::route('/')];
    }
}
