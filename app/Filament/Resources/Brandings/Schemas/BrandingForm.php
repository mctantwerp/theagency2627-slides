<?php

namespace App\Filament\Resources\Brandings\Schemas;

use App\Models\Branding;
use App\Support\Branding\BrandingPreview;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class BrandingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Algemeen')->columns(2)->components([
                    TextInput::make('name')->label('Naam')->required()->maxLength(100),
                    TextInput::make('header_text')->label('Kopregel op elke slide')->required()->maxLength(100),
                    TextInput::make('watermark_text')->label('Watermerk (titel en afsluiter)')->maxLength(6),
                    Toggle::make('is_default')
                        ->label('Standaardbranding')
                        ->helperText('Geldt voor elk vak zonder eigen keuze.')
                        ->disabled(fn (?Branding $record): bool => (bool) $record?->is_default)
                        ->dehydrated(),
                ]),
                Section::make('Kleuren')->components([
                    Repeater::make('colors')
                        ->hiddenLabel()
                        ->relationship('colors')
                        ->orderColumn('position')
                        ->columns(2)
                        ->minItems(1)
                        ->defaultItems(1)
                        ->addActionLabel('Kleur toevoegen')
                        ->schema([
                            TextInput::make('name')->label('Naam')->required()->maxLength(50),
                            ColorPicker::make('hex')->label('Kleur')->required()->regex('/^#[0-9a-fA-F]{6}$/'),
                        ]),
                ]),
                Section::make('Logo en fonts')->columns(2)->components([
                    self::logo('logo', 'Logo op lichte achtergrond'),
                    self::logo('logo_inverse', 'Logo op donkere achtergrond'),
                    self::font('title_font', 'Titelfont'),
                    self::font('body_font', 'Tekstfont'),
                ]),
                Section::make('Voorbeeld')
                    ->description('Toont de bewaarde versie.')
                    ->visibleOn('edit')
                    ->columns(2)
                    ->components([
                        self::preview('title'),
                        self::preview('section'),
                    ]),
            ]);
    }

    private static function logo(string $collection, string $label): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make($collection)
            ->label("{$label} (png of webp)")
            ->collection($collection)
            ->disk(config('media-library.disk_name'))
            // Filament defaults to the private disk, which visitors cannot read.
            ->disk('public')
            ->visibility('public')
            ->acceptedFileTypes(['image/png', 'image/webp'])
            ->maxSize(4096);
    }

    private static function font(string $collection, string $label): SpatieMediaLibraryFileUpload
    {
        // Browsers report font types inconsistently, so the extension decides.
        return SpatieMediaLibraryFileUpload::make($collection)
            ->label("{$label} (woff2, woff, ttf of otf)")
            ->collection($collection)
            ->disk(config('media-library.disk_name'))
            // Filament defaults to the private disk, which visitors cannot read.
            ->disk('public')
            ->visibility('public')
            ->rules(['extensions:woff2,woff,ttf,otf'])
            ->maxSize(2048)
            ->getUploadedFileNameForStorageUsing(fn (TemporaryUploadedFile $file): string => $collection.'.'.strtolower($file->getClientOriginalExtension()));
    }

    private static function preview(string $layout): Html
    {
        return Html::make(function (?Branding $record) use ($layout): HtmlString {
            if (! $record) {
                return new HtmlString('');
            }

            $source = e(app(BrandingPreview::class)->document($record->fresh() ?? $record, $layout));

            return new HtmlString("<iframe title=\"Voorbeeld\" srcdoc=\"{$source}\" style=\"width: 100%; aspect-ratio: 16 / 9; border: 1px solid #ddd\"></iframe>");
        });
    }
}
