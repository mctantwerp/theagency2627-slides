<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Deck;
use App\Models\Layout;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class ExampleDeckSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::where('slug', 'general')->sole();

        $deck = Deck::firstOrCreate(['slug' => 'voorbeeld-alle-layouts'], [
            'course_id' => $course->id,
            'title' => 'Voorbeeld van alle layouts',
            'label' => 'MCT',
            'intro' => 'Een deck met van elke layout één slide.',
            'published_at' => now(),
        ]);

        $topic = Topic::firstOrCreate(['slug' => 'huisstijl'], [
            'name' => 'huisstijl',
            'description' => 'Alles over de vormgeving van de slides.',
        ]);

        $deck->topics()->syncWithoutDetaching($topic);

        $layoutIds = Layout::pluck('id', 'key');

        foreach ($this->slides() as $index => $slide) {
            $deck->slides()->updateOrCreate(['position' => $index + 1], [
                'layout_id' => $layoutIds[$slide['layout']],
                'title' => $slide['title'],
                'body' => $slide['body'],
                'notes' => $slide['notes'],
            ]);
        }
    }

    /** @return list<array{
        layout: string,
        title: string,
        body: string,
        notes: string|null
    }> */
    private function slides(): array
    {
        return [
            [
                'layout' => 'title',
                'title' => 'Voorbeeld van alle layouts',
                'body' => 'Een deck met van elke layout één slide.',
                'notes' => 'Welkom iedereen en leg kort uit waar dit deck voor dient.',
            ],
            [
                'layout' => 'agenda',
                'title' => 'Agenda',
                'body' => <<<'MARKDOWN'
                1. Waarom
                   Waar dit vandaan komt
                2. In de praktijk
                   Voorbeelden uit de les
                3. Aan de slag
                   Nu jij
                MARKDOWN,
                'notes' => null,
            ],
            [
                'layout' => 'statement',
                'title' => 'Goed groepswerk gebeurt niet toevallig',
                'body' => 'Het vraagt structuur, begeleiding en duidelijke verwachtingen.',
                'notes' => null,
            ],
            [
                'layout' => 'columns',
                'title' => 'Waarom deze afspraken',
                'body' => <<<'MARKDOWN'
                ::: column Ze zijn gebaseerd op
                - Signalen van studenten en docenten
                - Feedback uit opleidingsreviews
                :::

                ::: column Wat heb jij eraan?
                - Een duidelijkere leeromgeving
                - Betere samenwerking
                :::
                MARKDOWN,
                'notes' => null,
            ],
            [
                'layout' => 'callout',
                'title' => 'Een vertrekpunt',
                'body' => <<<'MARKDOWN'
                ::: callout Dit is versie 1
                We sturen bij op basis van feedback. Loopt er iets niet, zeg het dan.
                :::
                MARKDOWN,
                'notes' => null,
            ],
            [
                'layout' => 'section',
                'title' => 'Klasafspraken',
                'body' => 'Hoe we met elkaar omgaan en hoe je in de les zit.',
                'notes' => null,
            ],
            [
                'layout' => 'cards',
                'title' => 'Hoe het werkt',
                'body' => <<<'MARKDOWN'
                ::: card Maak teamafspraken
                Wie doet wat, en wat als het misloopt?
                :::

                ::: card Deel de verantwoordelijkheid
                Niemand draagt de hele groep.
                :::

                ::: card Vraag vroeg om hulp
                Wacht niet tot het escaleert.
                :::
                MARKDOWN,
                'notes' => null,
            ],
            [
                'layout' => 'media',
                'title' => 'Zo ziet dat eruit',
                'body' => <<<'MARKDOWN'
                ::: embed https://www.youtube.com/watch?v=aqz-KE-bpKQ
                :::

                Bekijk het voorbeeld en noteer wat je opvalt.
                MARKDOWN,
                'notes' => null,
            ],
            [
                'layout' => 'code',
                'title' => 'Je eerste route',
                'body' => <<<'MARKDOWN'
                ```php
                Route::view('/', 'home')->name('home');
                ```
                MARKDOWN,
                'notes' => null,
            ],
            [
                'layout' => 'closing',
                'title' => 'Vragen, opmerkingen, chaos?',
                'body' => 'Vragen zijn welkom. Twijfels ook.',
                'notes' => null,
            ],
        ];
    }
}
