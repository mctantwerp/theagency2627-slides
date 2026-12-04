<?php

namespace Database\Seeders;

use App\Models\Layout;
use Illuminate\Database\Seeder;

class LayoutSeeder extends Seeder
{
    public function run(): void
    {
        $layouts = [
            'title' => 'Titel',
            'agenda' => 'Agenda',
            'statement' => 'Statement',
            'columns' => 'Kolommen',
            'callout' => 'Info-blok',
            'section' => 'Sectiescheiding',
            'cards' => 'Kaarten',
            'media' => 'Media',
            'code' => 'Code',
            'closing' => 'Afsluiter',
            'page' => 'Pagina (import)',
        ];

        foreach ($layouts as $key => $name) {
            Layout::updateOrCreate(['key' => $key], ['name' => $name]);
        }
    }
}
