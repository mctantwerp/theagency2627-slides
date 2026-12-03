<?php

namespace App\Filament\Resources\Decks\RelationManagers;

use App\Models\Deck;
use App\Models\Slide;
use App\Rules\ValidSlideBody;
use App\Support\Slides\SlidePreview;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class SlidesRelationManager extends RelationManager
{
    protected static string $relationship = 'slides';

    protected static ?string $title = 'Slides';

    public function isReadOnly(): bool
    {
        return false;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Select::make('layout_id')
                    ->label('Layout')
                    ->relationship('layout', 'name', fn ($query) => $query->orderBy('id'))
                    ->required()
                    ->live(),
                TextInput::make('title')
                    ->label('Titel')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true),
                Textarea::make('body')
                    ->label('Inhoud (Markdown)')
                    ->rows(10)
                    ->extraInputAttributes(['style' => 'font-family: monospace'])
                    ->rules([fn (Get $get): ValidSlideBody => new ValidSlideBody((int) $get('layout_id'), $this->deck())])
                    ->live(onBlur: true),
                Textarea::make('notes')
                    ->label('Notities voor de spreker')
                    ->rows(3),
                Html::make(fn (Get $get, ?Slide $record): HtmlString => $this->preview($get, $record)),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->modelLabel('slide')
            ->pluralModelLabel('slides')
            ->reorderable('position')
            ->defaultSort('position')
            ->paginated(false)
            ->columns([
                TextColumn::make('position')->label('#'),
                TextColumn::make('title')->label('Titel'),
                TextColumn::make('layout.name')->label('Layout')->badge(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->modalWidth(Width::FiveExtraLarge)
                    ->mutateDataUsing(fn (array $data): array => [
                        ...$data,
                        'position' => $this->deck()->slides()->max('position') + 1,
                    ]),
            ])
            ->recordActions([
                EditAction::make()->modalWidth(Width::FiveExtraLarge),
                DeleteAction::make(),
            ]);
    }

    private function preview(Get $get, ?Slide $record): HtmlString
    {
        $total = $this->deck()->slides()->count();
        $number = $total + 1;

        if ($record) {
            $number = $this->deck()->slides()->where('position', '<=', $record->position)->count();
        }

        $document = app(SlidePreview::class)->document(
            $this->deck(),
            (int) $get('layout_id'),
            $get('title'),
            $get('body'),
            $number,
            max($total, $number),
        );

        if ($document === '') {
            return new HtmlString('<p>Kies een layout om een voorbeeld te zien.</p>');
        }

        $source = e($document);

        return new HtmlString("<iframe title=\"Voorbeeld\" srcdoc=\"{$source}\" style=\"width: 100%; aspect-ratio: 16 / 9; border: 1px solid #ddd\"></iframe>");
    }

    private function deck(): Deck
    {
        /** @var Deck */
        return $this->getOwnerRecord();
    }
}
