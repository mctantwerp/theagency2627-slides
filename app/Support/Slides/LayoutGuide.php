<?php

namespace App\Support\Slides;

class LayoutGuide
{
    /**
     * What an AI needs to know to write a body for each layout.
     *
     * @return array<string, array{
     *     purpose: string,
     *     body: string,
     *     example: string|null
     * }>
     */
    public function all(): array
    {
        return [
            'title' => [
                'purpose' => 'De eerste slide van een deck.',
                'body' => 'Eén korte introzin, mag leeg.',
                'example' => 'Een uur leren, jaren gebruiken.',
            ],
            'agenda' => [
                'purpose' => 'Overzicht van de onderdelen.',
                'body' => 'Genummerde lijst van 2 tot 5 punten, elk met een ingesprongen regel uitleg.',
                'example' => "1. Waarom\n   Waar dit vandaan komt\n2. Aan de slag\n   Nu jij",
            ],
            'statement' => [
                'purpose' => 'Eén grote boodschap. De titel is de boodschap.',
                'body' => 'Eén of twee zinnen uitleg.',
                'example' => 'Het vraagt structuur en duidelijke verwachtingen.',
            ],
            'columns' => [
                'purpose' => 'Twee of drie dingen naast elkaar.',
                'body' => 'Optioneel een introzin, daarna 2 of 3 column-blokken met een kop en hoogstens 5 korte bullets.',
                'example' => "::: column Voor\n- Snel\n- Simpel\n:::\n\n::: column Tegen\n- Beperkt\n:::",
            ],
            'callout' => [
                'purpose' => 'Iets dat moet opvallen.',
                'body' => 'Eén of twee callout-blokken met een kop.',
                'example' => "::: callout Let op\nSla eerst op.\n:::",
            ],
            'section' => [
                'purpose' => 'Begin van een nieuw hoofdstuk. Het nummer komt automatisch.',
                'body' => 'Eén korte zin.',
                'example' => 'Hoe we met elkaar omgaan.',
            ],
            'cards' => [
                'purpose' => 'Stappen of principes.',
                'body' => '2 tot 6 card-blokken met een kop en één korte zin. Het nummer komt automatisch.',
                'example' => "::: card Plan\nSchrijf op wat je wil.\n:::\n\n::: card Bouw\nIn kleine stappen.\n:::",
            ],
            'media' => [
                'purpose' => 'Een afbeelding of video met uitleg ernaast.',
                'body' => 'Eerst een afbeelding uit upload-media of een embed-blok (YouTube, Vimeo of CodePen via https), daarna één korte alinea.',
                'example' => "![Schema](media:schema.png)\n\nBekijk het schema.",
            ],
            'code' => [
                'purpose' => 'Code tonen.',
                'body' => 'Een codeblok met taal, hoogstens 12 regels van hoogstens 70 tekens. Eventueel één zin erbij.',
                'example' => "```php\nRoute::view('/', 'home')->name('home');\n```",
            ],
            'page' => [
                'purpose' => 'Een geïmporteerde pagina, schermvullend. Gebruik dit niet voor nieuwe slides.',
                'body' => 'Precies één afbeelding en niets anders.',
                'example' => '![Pagina](media:schema.png)',
            ],
            'closing' => [
                'purpose' => 'De laatste slide.',
                'body' => 'Eén of twee korte zinnen, mag leeg.',
                'example' => 'Vragen zijn welkom.',
            ],
        ];
    }
}
