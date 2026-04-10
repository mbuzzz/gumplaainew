<?php

namespace App\Filament\Resources\Students;

use App\Enums\Gender;
use App\Enums\StudentStatus;
use App\Filament\Resources\Students\Pages\ManageStudents;
use App\Models\Student;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
    protected static string|UnitEnum|null $navigationGroup = 'Kesiswaan';
    protected static ?string $navigationLabel = 'Data Siswa';
    protected static ?string $modelLabel = 'Siswa';
    protected static ?string $pluralModelLabel = 'Siswa';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Siswa')->schema([
                TextInput::make('nis')->label('NIS')->required()->unique(ignoreRecord: true)->maxLength(50),
                TextInput::make('nisn')->label('NISN')->nullable()->maxLength(50),
                TextInput::make('name')->label('Nama Lengkap')->required()->maxLength(255),
                Select::make('gender')->label('Jenis Kelamin')
                    ->options(collect(Gender::cases())->mapWithKeys(fn ($g) => [$g->value => $g->label()]))->required(),
                TextInput::make('birth_place')->label('Tempat Lahir')->nullable(),
                DatePicker::make('birth_date')->label('Tanggal Lahir')->displayFormat('d/m/Y')->nullable(),
                TextInput::make('religion')->label('Agama')->nullable(),
                Textarea::make('address')->label('Alamat')->rows(2)->nullable()->columnSpanFull(),
            ])->columns(2),
            Section::make('Data Orang Tua / Wali')->schema([
                TextInput::make('parent_name')->label('Nama Orang Tua/Wali')->nullable(),
                TextInput::make('parent_phone')->label('No. HP Orang Tua')->tel()->nullable(),
                TextInput::make('phone')->label('No. HP Siswa')->tel()->nullable(),
            ])->columns(2),
            Section::make('Status & Foto')->schema([
                Select::make('status')->label('Status')
                    ->options(collect(StudentStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()]))->default('aktif')->required(),
                TextInput::make('entry_year')->label('Tahun Masuk')->placeholder('2026')->nullable(),
                Select::make('entry_class_level_id')->label('Tingkat Masuk')
                    ->relationship('entryClassLevel', 'name')->nullable()->preload(),
                FileUpload::make('photo')->label('Foto')->image()->directory('students')->maxSize(2048)->nullable(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')->label('Foto')->circular()
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->name) . '&background=random'),
                TextColumn::make('nis')->label('NIS')->searchable()->sortable(),
                TextColumn::make('name')->label('Nama')->searchable()->sortable()->weight('bold'),
                TextColumn::make('gender')->label('JK')->badge()
                    ->formatStateUsing(fn (Gender $state) => $state->label()),
                TextColumn::make('currentClassroom.classroom.name')->label('Kelas Saat Ini')->placeholder('-'),
                TextColumn::make('status')->label('Status')->badge()
                    ->formatStateUsing(fn (StudentStatus $state) => $state->label())
                    ->color(fn (StudentStatus $state) => $state->color()),
                TextColumn::make('entry_year')->label('Tahun Masuk')->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')
                    ->options(collect(StudentStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])),
                SelectFilter::make('gender')->label('Jenis Kelamin')
                    ->options(collect(Gender::cases())->mapWithKeys(fn ($g) => [$g->value => $g->label()])),
            ])
            ->recordActions([ViewAction::make(), EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return ['index' => ManageStudents::route('/')];
    }
}
