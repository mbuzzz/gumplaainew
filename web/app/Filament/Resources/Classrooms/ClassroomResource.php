<?php

namespace App\Filament\Resources\Classrooms;

use App\Filament\Resources\Classrooms\Pages\ManageClassrooms;
use App\Helpers\SchoolHelper;
use App\Models\Classroom;
use App\Models\User;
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

class ClassroomResource extends Resource
{
    protected static ?string $model = Classroom::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;
    protected static string|UnitEnum|null $navigationGroup = 'Master Data';
    protected static ?string $navigationLabel = 'Kelas';
    protected static ?string $modelLabel = 'Kelas';
    protected static ?string $pluralModelLabel = 'Kelas';
    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Kelas')->schema([
                Select::make('academic_year_id')->label('Tahun Ajaran')
                    ->relationship('academicYear', 'name')->required()->preload(),
                Select::make('class_level_id')->label('Tingkat Kelas')
                    ->relationship('classLevel', 'name')->required()->preload(),
                Select::make('department_id')->label('Jurusan')
                    ->relationship('department', 'name')->nullable()->preload()
                    ->visible(fn () => SchoolHelper::isSmk()),
                TextInput::make('name')->label('Nama Kelas')->required()->maxLength(50)
                    ->placeholder('cth: VII-A, X TKJ 1'),
                Select::make('homeroom_teacher_id')->label('Wali Kelas')
                    ->options(fn () => User::role(['Guru', 'Wali Kelas'])->pluck('name', 'id'))
                    ->nullable()->searchable(),
                TextInput::make('capacity')->label('Kapasitas')->numeric()->nullable(),
                Toggle::make('is_active')->label('Aktif')->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('academicYear.name')->label('Tahun Ajaran')->sortable(),
                TextColumn::make('classLevel.name')->label('Tingkat')->badge()->color('info')->sortable(),
                TextColumn::make('name')->label('Kelas')->searchable()->sortable()->weight('bold'),
                TextColumn::make('department.name')->label('Jurusan')->placeholder('-')
                    ->visible(fn () => SchoolHelper::isSmk()),
                TextColumn::make('homeroomTeacher.name')->label('Wali Kelas')->placeholder('-'),
                TextColumn::make('student_classrooms_count')->label('Siswa')->counts('studentClassrooms')->badge()->color('success'),
                TextColumn::make('capacity')->label('Kapasitas')->placeholder('-'),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->filters([
                SelectFilter::make('academic_year_id')->label('Tahun Ajaran')
                    ->relationship('academicYear', 'name'),
                SelectFilter::make('class_level_id')->label('Tingkat')
                    ->relationship('classLevel', 'name'),
            ])
            ->recordActions([ViewAction::make(), EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return ['index' => ManageClassrooms::route('/')];
    }
}
