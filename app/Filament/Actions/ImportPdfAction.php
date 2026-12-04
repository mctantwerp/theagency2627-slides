<?php

namespace App\Filament\Actions;

use App\Jobs\ImportPdfJob;
use App\Models\Course;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;

class ImportPdfAction
{
    public static function make(): Action
    {
        return Action::make('importPdf')
            ->label('PDF importeren')
            ->color('gray')
            ->modalDescription('Elke pagina wordt een slide die er exact zo uitziet. PowerPoint bewaar je eerst als PDF.')
            ->schema([
                Select::make('course_id')
                    ->label('Vak')
                    ->options(fn (): array => Course::orderBy('position')->get()->mapWithKeys(fn (Course $course): array => [$course->id => "{$course->code} {$course->name}"])->all())
                    ->required(),
                FileUpload::make('files')
                    ->label('PDF-bestanden (max. 50 MB per stuk)')
                    ->multiple()
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(51200)
                    ->disk('local')
                    ->directory('imports')
                    ->visibility('private')
                    ->storeFileNamesIn('names')
                    ->required(),
            ])
            ->action(function (array $data): void {
                foreach ($data['files'] as $path) {
                    ImportPdfJob::dispatch((int) auth()->id(), $path, $data['names'][$path] ?? basename($path), (int) $data['course_id']);
                }

                Notification::make()
                    ->title('Import gestart')
                    ->body('Je krijgt per bestand een melding als het deck klaarstaat.')
                    ->success()
                    ->send();
            });
    }
}
