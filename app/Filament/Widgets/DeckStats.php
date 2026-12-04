<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Decks\DeckResource;
use App\Models\Deck;
use App\Models\Slide;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeckStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $url = DeckResource::getUrl();

        return [
            Stat::make('Gepubliceerd', Deck::published()->count())
                ->description('Zichtbaar voor studenten')
                ->url($url),
            Stat::make('Concepten', Deck::draft()->count())
                ->description('Alleen zichtbaar voor jou')
                ->url($url),
            Stat::make('Slides', Slide::count())
                ->description('Over alle decks samen'),
        ];
    }
}
