<?php

namespace App\Filament\Resources\Decks\RelationManagers;

use App\Actions\StoreSlideImage;
use App\Models\Deck;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ImagesRelationManager extends RelationManager
{
    protected static string $relationship = 'images';

    protected static ?string $title = 'Afbeeldingen';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                FileUpload::make('file')
                    ->label('Bestand (jpg, png of webp)')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(10240)
                    ->rules(['dimensions:max_width=6000,max_height=6000'])
                    ->storeFiles(false)
                    ->required()
                    ->visibleOn('create'),
                TextInput::make('alt')
                    ->label('Alt-tekst')
                    ->helperText('Beschrijf wat er te zien is.')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->modelLabel('afbeelding')
            ->pluralModelLabel('afbeeldingen')
            ->columns([
                ImageColumn::make('preview')
                    ->label('')
                    ->state(fn (Media $record): string => $record->getUrl('web'))
                    ->checkFileExistence(false),
                TextColumn::make('name')->label('Naam')->searchable(),
                TextColumn::make('markdown')
                    ->label('Markdown (klik om te kopiëren)')
                    ->state(fn (Media $record): string => "![{$record->getCustomProperty('alt')}](media:{$record->name})")
                    ->fontFamily('mono')
                    ->copyable()
                    ->wrap(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Afbeelding uploaden')
                    ->using(function (array $data): Media {
                        /** @var TemporaryUploadedFile $file */
                        $file = $data['file'];

                        /** @var Deck $deck */
                        $deck = $this->getOwnerRecord();

                        return app(StoreSlideImage::class)->execute($deck, $file->getRealPath(), $file->getClientOriginalName(), $data['alt']);
                    }),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateRecordDataUsing(fn (array $data, Media $record): array => ['alt' => $record->getCustomProperty('alt')])
                    ->using(function (Media $record, array $data): Media {
                        $record->setCustomProperty('alt', $data['alt'])->save();

                        return $record;
                    }),
                DeleteAction::make(),
            ]);
    }
}
