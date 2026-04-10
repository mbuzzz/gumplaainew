<?php

namespace App\Filament\Resources\CurriculumVersions;

use App\Enums\PublishStatus;
use App\Filament\Resources\CurriculumVersions\Pages\ManageCurriculumVersions;
use App\Models\CurriculumVersion;
use App\Services\Curriculum\CurriculumCloneService;
use App\Services\Curriculum\CurriculumPublishService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class CurriculumVersionResource extends Resource
{
    protected static ?string $model = CurriculumVersion::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;
    protected static string|UnitEnum|null $navigationGroup = 'Kurikulum';
    protected static ?string $navigationLabel = 'Versi Kurikulum';
    protected static ?string $modelLabel = 'Versi Kurikulum';
    protected static ?string $pluralModelLabel = 'Versi Kurikulum';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Kurikulum')->schema([
                TextInput::make('name')->label('Nama Kurikulum')->required()->maxLength(255),
                TextInput::make('code')->label('Kode')->required()->maxLength(50),
                TextInput::make('version_number')->label('Nomor Versi')->numeric()->default(1)->required(),
                Select::make('status')->label('Status')
                    ->options(collect(PublishStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()]))
                    ->default('draft')->required(),
                DatePicker::make('effective_date')->label('Tanggal Berlaku')->displayFormat('d/m/Y'),
                Select::make('cloned_from_id')->label('Dikloning Dari')
                    ->relationship('clonedFrom', 'name')->nullable()->searchable()->preload(),
                Textarea::make('description')->label('Deskripsi')->rows(3)->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->sortable()->weight('bold'),
                TextColumn::make('code')->label('Kode')->badge()->color('gray'),
                TextColumn::make('version_number')->label('Versi')->badge()->color('info'),
                TextColumn::make('status')->label('Status')->badge()
                    ->color(fn (PublishStatus $state) => $state->color())
                    ->icon(fn (PublishStatus $state) => $state->icon())
                    ->formatStateUsing(fn (PublishStatus $state) => $state->label()),
                TextColumn::make('effective_date')->label('Tanggal Berlaku')->date('d/m/Y')->placeholder('-'),
                TextColumn::make('clonedFrom.name')->label('Dikloning Dari')->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('publisher.name')->label('Dipublikasikan Oleh')->placeholder('-'),
                TextColumn::make('published_at')->label('Tanggal Publish')->dateTime('d/m/Y')->placeholder('-'),
                TextColumn::make('created_at')->label('Dibuat')->dateTime('d/m/Y')->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')
                    ->options(collect(PublishStatus::cases())->mapWithKeys(fn ($s) => [$s->value => $s->label()])),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn (CurriculumVersion $record) => $record->isDraft()),

                // Publish
                Action::make('publish')
                    ->label('Publikasikan')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Publikasikan Versi Kurikulum?')
                    ->modalDescription('Versi yang saat ini aktif akan diarsipkan. Tindakan ini tidak dapat dibatalkan.')
                    ->visible(fn (CurriculumVersion $record) => !$record->isPublished())
                    ->action(function (CurriculumVersion $record) {
                        try {
                            app(CurriculumPublishService::class)->publish($record);
                            Notification::make()->title("'{$record->name}' berhasil dipublikasikan!")->success()->send();
                        } catch (\Throwable $e) {
                            Notification::make()->title('Gagal: ' . $e->getMessage())->danger()->send();
                        }
                    }),

                // Archive
                Action::make('archive')
                    ->label('Arsipkan')
                    ->icon(Heroicon::OutlinedArchiveBox)
                    ->color('gray')
                    ->requiresConfirmation()
                    ->modalHeading('Arsipkan Versi Kurikulum?')
                    ->visible(fn (CurriculumVersion $record) => !$record->isArchived())
                    ->action(function (CurriculumVersion $record) {
                        try {
                            app(CurriculumPublishService::class)->archive($record);
                            Notification::make()->title("'{$record->name}' diarsipkan.")->success()->send();
                        } catch (\Throwable $e) {
                            Notification::make()->title('Gagal: ' . $e->getMessage())->danger()->send();
                        }
                    }),

                // Clone
                Action::make('clone')
                    ->label('Clone')
                    ->icon(Heroicon::OutlinedDocumentDuplicate)
                    ->color('info')
                    ->form([
                        TextInput::make('name')->label('Nama Versi Baru')->required()->maxLength(255),
                        TextInput::make('code')->label('Kode Versi Baru')->required()->maxLength(50),
                    ])
                    ->fillForm(fn (CurriculumVersion $record) => [
                        'name' => "Salinan dari {$record->name}",
                        'code' => $record->code . '-v' . ($record->version_number + 1),
                    ])
                    ->action(function (CurriculumVersion $record, array $data) {
                        try {
                            $clone = app(CurriculumCloneService::class)->clone($record, [
                                'name' => $data['name'],
                                'code' => $data['code'],
                            ]);
                            Notification::make()
                                ->title("Berhasil dikloning sebagai '{$clone->name}'")
                                ->body('Versi baru dibuat sebagai Draf.')
                                ->success()->send();
                        } catch (\Throwable $e) {
                            Notification::make()->title('Gagal: ' . $e->getMessage())->danger()->send();
                        }
                    }),

                DeleteAction::make()
                    ->visible(fn (CurriculumVersion $record) => $record->isDraft()),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ManageCurriculumVersions::route('/')];
    }
}
