<?php

namespace App\Filament\Resources\SystemSettings;

use App\Filament\Resources\SystemSettings\Pages\ManageSystemSettings;
use App\Models\SystemSetting;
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

class SystemSettingResource extends Resource
{
    protected static ?string $model = SystemSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string | NITENUM | NULL $NAVIGATIONGROUP = 'Pengaturan Sekolah';

    protected static ?string $navigationLabel = 'Pengaturan Sistem';

    protected static ?string $modelLabel = 'Pengaturan Sistem';

    protected static ?string $pluralModelLabel = 'Pengaturan Sistem';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Pengaturan')
                    ->schema([
                        TextInput::make('key')
                            ->label('Kunci')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->disabled(fn (string $operation): bool => $operation === 'edit')
                            ->dehydrated(),
                        Textarea::make('value')
                            ->label('Nilai')
                            ->rows(3),
                        Select::make('type')
                            ->label('Tipe Data')
                            ->options([
                                'text' => 'Teks',
                                'number' => 'Angka',
                                'boolean' => 'Ya/Tidak',
                                'json' => 'JSON',
                            ])
                            ->required()
                            ->default('text'),
                        TextInput::make('group_name')
                            ->label('Nama Grup')
                            ->maxLength(255),
                        Toggle::make('is_public')
                            ->label('Publik')
                            ->helperText('Apakah setting ini bisa diakses secara publik'),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(2),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')
                    ->label('Kunci')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable(),
                TextColumn::make('value')
                    ->label('Nilai')
                    ->searchable()
                    ->limit(50),
                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'text' => 'info',
                        'number' => 'success',
                        'boolean' => 'warning',
                        'json' => 'primary',
                        default => 'gray',
                    }),
                TextColumn::make('group_name')
                    ->label('Grup')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->placeholder('-'),
                IconColumn::make('is_public')
                    ->label('Publik')
                    ->boolean(),
                TextColumn::make('updater.name')
                    ->label('Diubah Oleh')
                    ->placeholder('-'),
                TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('group_name')
                    ->label('Grup')
                    ->options(
                        SystemSetting::query()
                            ->whereNotNull('group_name')
                            ->distinct()
                            ->pluck('group_name', 'group_name')
                            ->toArray()
                    ),
                SelectFilter::make('type')
                    ->label('Tipe')
                    ->options([
                        'text' => 'Teks',
                        'number' => 'Angka',
                        'boolean' => 'Ya/Tidak',
                        'json' => 'JSON',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('group_name');
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSystemSettings::route('/'),
        ];
    }
}
