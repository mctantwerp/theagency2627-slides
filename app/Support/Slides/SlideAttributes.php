<?php

namespace App\Support\Slides;

use App\Models\Deck;
use App\Models\Layout;
use App\Rules\ValidSlideBody;
use Illuminate\Support\Facades\Validator;

class SlideAttributes
{
    /**
     * @param  array<string, mixed>  $slide
     * @return array{
     *     layout_id: int,
     *     title: string,
     *     body: string|null,
     *     notes: string|null
     * }
     */
    public function validate(Deck $deck, array $slide): array
    {
        $layoutId = Layout::where('key', $slide['layout'] ?? null)->first()?->id;

        $data = Validator::make($slide, [
            'layout' => ['required', 'string', 'exists:layouts,key'],
            'title' => ['required', 'string', 'max:255'],
            'body' => [new ValidSlideBody($layoutId, $deck)],
            'notes' => ['nullable', 'string', 'max:10000'],
        ], [
            'layout.exists' => 'Onbekende layout. Gebruik list-layouts.',
        ])->validate();

        return [
            'layout_id' => Layout::where('key', $data['layout'])->sole()->id,
            'title' => $data['title'],
            'body' => $slide['body'] ?? null,
            'notes' => $slide['notes'] ?? null,
        ];
    }
}
