<?php

namespace Database\Seeders;

use App\Models\Branding;
use Illuminate\Database\Seeder;

class BrandingSeeder extends Seeder
{
    public function run(): void
    {
        $branding = Branding::firstOrCreate(['name' => 'Karel de Grote Hogeschool'], [
            'header_text' => 'Multimedia & Creatieve Technologie',
            'watermark_text' => 'KdG',
            'is_default' => ! Branding::where('is_default', true)->exists(),
        ]);

        $position = 0;

        foreach ($this->colors() as $name => $hex) {
            $branding->colors()->firstOrCreate(['name' => $name], ['hex' => $hex, 'position' => ++$position]);
        }

        foreach (['logo' => 'logo-black.png', 'logo_inverse' => 'logo-white.png'] as $collection => $file) {
            if (! $branding->getFirstMedia($collection)) {
                $branding->addMedia(public_path("images/kdg/{$file}"))->preservingOriginal()->toMediaCollection($collection);
            }
        }
    }

    /** @return array<string, string> */
    private function colors(): array
    {
        return [
            'Rood' => '#ff645a',
            'Roze' => '#ff9bd2',
            'Oranje' => '#ff873c',
            'Perzik' => '#ebb991',
            'Limoen' => '#cdeb32',
            'Lichte limoen' => '#dcf0b9',
            'Groen' => '#37be87',
            'Munt' => '#8cdcb9',
            'Petrol' => '#5aaab4',
            'Lichtblauw' => '#8cc8d2',
            'Blauw' => '#6991c8',
            'Maagdenpalm' => '#a0b4dc',
            'Violet' => '#8c82b4',
            'Lavendel' => '#d7bef0',
            'Taupe' => '#b9b4a0',
            'Zand' => '#e1dcc3',
            'Grijs' => '#cdd2d2',
            'IJsblauw' => '#e6f0f0',
        ];
    }
}
