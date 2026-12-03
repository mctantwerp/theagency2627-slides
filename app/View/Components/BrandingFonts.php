<?php

namespace App\View\Components;

use App\Models\Branding;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BrandingFonts extends Component
{
    public function render(): View
    {
        $faces = [];

        foreach (Branding::whereHas('media')->with('media')->get() as $branding) {
            foreach (['title_font', 'body_font'] as $collection) {
                $family = $branding->fontFamily($collection);

                if ($family) {
                    $faces[$family] = $branding->getFirstMedia($collection)?->getUrl();
                }
            }
        }

        return view('components.branding-fonts', ['faces' => $faces]);
    }
}
