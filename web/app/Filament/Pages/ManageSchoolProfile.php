<?php

namespace App\Filament\Pages;

use App\Models\SchoolProfile;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSchoolProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = Heroicon::OutlinedBuildingOffice2;
    protected static string | \UnitEnum | null $navigationGroup = 'Pengaturan Sekolah';
    protected static ?string $navigationLabel = 'Profil Sekolah';
    protected static ?string $title = 'Profil Sekolah';
    protected static ?int $navigationSort = 1;
    protected string $view = 'filament.pages.manage-school-profile';

    public ?array $data = [];
    public ?SchoolProfile $record = null;

    public static function canAccess(): bool
    {
        return auth()->user()->can('view_any_school_profile');
    }

    public function mount(): void
    {
        $this->record = SchoolProfile::firstOrNew();
        $this->data = $this->record->toArray();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Identitas Sekolah')
                    ->schema([
                        TextInput::make('school_name')
                            ->label('Nama Sekolah')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('school_npsn')
                            ->label('NPSN')
                            ->maxLength(20),
                        Textarea::make('school_address')
                            ->label('Alamat Sekolah')
                            ->rows(3),
                        TextInput::make('school_phone')
                            ->label('Telepon')
                            ->tel()
                            ->maxLength(20),
                        TextInput::make('school_email')
                            ->label('Email Sekolah')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('website')
                            ->label('Website')
                            ->url()
                            ->maxLength(255),
                    ])->columns(2),
                Section::make('Pejabat Sekolah')
                    ->schema([
                        TextInput::make('principal_name')
                            ->label('Nama Kepala Sekolah')
                            ->maxLength(255),
                        TextInput::make('vice_curriculum_name')
                            ->label('Nama Waka Kurikulum')
                            ->maxLength(255),
                    ])->columns(2),
                Section::make('Logo')
                    ->schema([
                        FileUpload::make('logo_path')
                            ->label('Logo Sekolah')
                            ->image()
                            ->directory('school-logos')
                            ->maxSize(2048),
                    ]),
            ]);
    }

    public function save(): void
    {
        if (!auth()->user()->can('update_school_profile')) {
            Notification::make()->title('Akses ditolak')->danger()->send();
            return;
        }

        $data = $this->form->getState();
        $this->record->fill($data);
        $this->record->save();
        
        Notification::make()
            ->title('Profil Sekolah berhasil disimpan!')
            ->success()
            ->send();
    }
}
