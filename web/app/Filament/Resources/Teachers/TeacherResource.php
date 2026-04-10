<?php

namespace App\Filament\Resources\Teachers;

use App\Enums\Gender;
use App\Enums\TeacherStatus;
use App\Filament\Resources\Teachers\Pages\ManageTeachers;
use App\Models\TeacherProfile;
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

class TeacherResource extends Resource
{
    protected static ?string $model = TeacherProfile::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;
    protected static string|UnitEnum|null $navigationGroup = 'Master Data';
    protected static ?string $navigationLabel = 'Data Guru';
    protected static ?string $modelLabel = 'Guru';
    protected static ?string $pluralModelLabel = 'Guru';
    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Akun Pengguna')->schema([
                Select::make('user_id')->label('Akun User')
                    ->relationship('user', 'name')
                    ->required()
                    ->preload()
                    ->searchable()
                    ->createOptionForm([
                        TextInput::make('name')->label('Nama')->required()->maxLength(255),
                        TextInput::make('username')->label('Username')->required()->unique('users', 'username'),
                        TextInput::make('email')->label('Email')->email()->required()->unique('users', 'email'),
                        TextInput::make('password')->label('Password')->password()->required()->minLength(8),
                    ])
                    ->createOptionUsing(function (array $data) {
                        $data['password'] = bcrypt($data['password']);
                        $data['is_active'] = true;
                        $user = \App\Models\User::create($data);
                        $user->assignRole('Guru');
                        return $user->id;
                    }),
            ]),
            Section::make('Data Guru')->schema([
                TextInput::make('nip')->label('NIP/NIK')->nullable()->maxLength(50),
                Select::make('gender')->label('Jenis Kelamin')
                    ->options(collect(Gender::cases())->mapWithKeys(fn ($g) => [$g->value => $g->label()]))->required(),
                TextInput::make('phone')->label('No. HP')->tel()->nullable(),
                TextInput::make('birth_place')->label('Tempat Lahir')->nullable(),
                DatePicker::make('birth_date')->label('Tanggal Lahir')->displayFormat('d/m/Y')->nullable(),
                TextInput::make('education')->label('Pendidikan Terakhir')->nullable(),
                Select::make('status')->label('Status')
                    ->options(collect(TeacherStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()]))->default('aktif')->required(),
                DatePicker::make('joined_at')->label('Tanggal Bergabung')->displayFormat('d/m/Y')->nullable(),
                Textarea::make('address')->label('Alamat')->rows(2)->nullable()->columnSpanFull(),
                FileUpload::make('photo')->label('Foto')->image()->directory('teachers')->maxSize(2048)->nullable(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')->label('Foto')->circular()
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->user->name ?? 'G') . '&background=random'),
                TextColumn::make('user.name')->label('Nama')->searchable()->sortable()->weight('bold'),
                TextColumn::make('nip')->label('NIP')->searchable()->placeholder('-'),
                TextColumn::make('user.email')->label('Email')->searchable(),
                TextColumn::make('gender')->label('JK')->badge()
                    ->formatStateUsing(fn (Gender $state) => $state->label()),
                TextColumn::make('user.roles.name')->label('Role')->badge()->separator(', '),
                TextColumn::make('status')->label('Status')->badge()
                    ->formatStateUsing(fn (TeacherStatus $state) => $state->label())
                    ->color(fn (TeacherStatus $state) => $state->color()),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')
                    ->options(collect(TeacherStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])),
                SelectFilter::make('gender')->label('JK')
                    ->options(collect(Gender::cases())->mapWithKeys(fn ($g) => [$g->value => $g->label()])),
            ])
            ->recordActions([ViewAction::make(), EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('user.name');
    }

    public static function getPages(): array
    {
        return ['index' => ManageTeachers::route('/')];
    }
}
