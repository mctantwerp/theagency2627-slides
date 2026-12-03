<?php

namespace App\Support\Branding;

use App\Models\Branding;
use App\Models\Course;
use App\Models\Deck;
use App\Models\Layout;
use App\Support\Slides\SlidePreview;

class BrandingPreview
{
    public function __construct(
        private readonly SlidePreview $slidePreview,
    ) {}

    /** A sample slide in this branding. Nothing is saved. */
    public function document(Branding $branding, string $layout): string
    {
        $course = new Course(['code' => '0.0', 'name' => 'Voorbeeldvak']);
        $course->setRelation('branding', $branding->load(['colors', 'media']));

        $deck = new Deck(['title' => 'Voorbeeld']);
        $deck->setRelation('course', $course);

        return $this->slidePreview->document(
            $deck,
            Layout::where('key', $layout)->first()?->id,
            $branding->name,
            'Zo zien de slides in deze branding eruit.',
            1,
            1,
        );
    }
}
