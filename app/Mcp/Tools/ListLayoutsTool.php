<?php

namespace App\Mcp\Tools;

use App\Mcp\Concerns\OnlyForAdmin;
use App\Support\Slides\LayoutGuide;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('list-layouts')]
#[Description('Alle layouts met de verwachte Markdown en een voorbeeld. Lees dit voor je slides schrijft.')]
#[IsReadOnly]
class ListLayoutsTool extends Tool
{
    use OnlyForAdmin;

    public function handle(LayoutGuide $guide): Response
    {
        return Response::json([
            'rules' => 'Slides hebben een vast formaat en snijden te lange inhoud af: houd teksten kort en splits liever in meer slides. Ruwe HTML wordt verwijderd.',
            'layouts' => $guide->all(),
        ]);
    }
}
