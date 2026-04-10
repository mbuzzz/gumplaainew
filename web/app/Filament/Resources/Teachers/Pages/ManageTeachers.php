<?php

namespace App\Filament\Resources\Teachers\Pages;

use App\Exports\TeachersExport;
use App\Filament\Resources\Teachers\TeacherResource;
use App\Imports\TeachersImport;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Maatwebsite\Excel\Facades\Excel;

class ManageTeachers extends ManageRecords
{
    protected static string $resource = TeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),

            Action::make('importTeachers')
                ->label('Import Excel')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->form([
                    FileUpload::make('file')
                        ->label('File Excel')
                        ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel', 'text/csv'])
                        ->required()
                        ->directory('imports'),
                ])
                ->action(function (array $data) {
                    try {
                        Excel::import(new TeachersImport(), storage_path('app/public/' . $data['file']));
                        Notification::make()
                            ->title('Import guru berhasil!')
                            ->success()
                            ->send();
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Import gagal')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('exportTeachers')
                ->label('Export Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('info')
                ->action(function () {
                    return Excel::download(new TeachersExport(), 'data-guru-' . now()->format('Y-m-d') . '.xlsx');
                }),
        ];
    }
}
