<?php

namespace App\Support;

class KdgColors
{
    /**
     * The names match the --color-kdg-* tokens in app.css.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            'red' => 'Rood',
            'pink' => 'Roze',
            'orange' => 'Oranje',
            'peach' => 'Perzik',
            'lime' => 'Limoen',
            'mint-light' => 'Lichte limoen',
            'green' => 'Groen',
            'mint' => 'Munt',
            'teal' => 'Petrol',
            'sky' => 'Lichtblauw',
            'blue' => 'Blauw',
            'periwinkle' => 'Maagdenpalm',
            'violet' => 'Violet',
            'lavender' => 'Lavendel',
            'taupe' => 'Taupe',
            'sand' => 'Zand',
            'grey' => 'Grijs',
            'ice' => 'IJsblauw',
        ];
    }
}
