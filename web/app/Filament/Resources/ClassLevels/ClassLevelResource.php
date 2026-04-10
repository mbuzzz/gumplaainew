<?php

namespace App\Filament\Resources\ClassLevels;

use App\Filament\Resources\ClassLevels\Pages\ManageClassLevels;
use App\Models\ClassLevel;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ClassLevelResource extends Resource
{
    protected static ?string $model = ClassLevel::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBars3;
    protected static string|UnitEnum|null $navigationGroup = 'Master Data';
    protected static ?string $navigationLabel = 'Tingkat Kelas';
    protected static ?string $modelLabel = 'Tingkat Kelas';
    protected static ?string $pluralModelLabel = 'Tingkat Kelas';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Tingkat Kelas')->schema([
                TextInput::make('name')->label('Nama Tingkat')->required()->maxLength(50)->placeholder('cth: VII, VIII, X'),
                TextInput::make('level_order')->label('Urutan Numerik')->numeric()->required()->placeholder('cth: 7, 8, 10'),
                Toggle::make('is_active')->label('Aktif')->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Tingkat')->searchable()->sortable()->weight('bold'),
                TextColumn::make('level_order')->label('Urutan')->sortable()->badge()->color('info'),
                TextColumn::make('classrooms_count')->label('Jumlah Kelas')->counts('classrooms')->badge()->color('success'),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('level_order');
    }

    public static function getPages(): array
    {
        return ['index' => ManageClassLevels::route('/')];
    }
}
