<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\AddSlideTool;
use App\Mcp\Tools\BumpVersionTool;
use App\Mcp\Tools\CreateDeckTool;
use App\Mcp\Tools\DeleteSlideTool;
use App\Mcp\Tools\GetDeckTool;
use App\Mcp\Tools\ListCoursesTool;
use App\Mcp\Tools\ListDecksTool;
use App\Mcp\Tools\ListLayoutsTool;
use App\Mcp\Tools\ListTopicsTool;
use App\Mcp\Tools\MoveSlideTool;
use App\Mcp\Tools\PublishDeckTool;
use App\Mcp\Tools\ReplaceSlidesTool;
use App\Mcp\Tools\SearchTool;
use App\Mcp\Tools\UnpublishDeckTool;
use App\Mcp\Tools\UpdateDeckTool;
use App\Mcp\Tools\UpdateSlideTool;
use App\Mcp\Tools\UploadMediaTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Slides')]
#[Version('1.0.0')]
#[Instructions(<<<'TEXT'
De lesdecks van Multimedia & Creatieve Technologie (Karel de Grote Hogeschool). Alle inhoud is in het Nederlands.

Lezen: search om iets op te zoeken, list-courses, list-topics en list-decks om te bladeren, get-deck voor alle slides van een les. Verwijs studenten naar de url van de slide.

Alleen de beheerder ziet ook schrijftools. Werkwijze voor een nieuw deck: list-courses, list-layouts, create-deck, replace-slides.
Begin met de layout "title" en eindig met "closing".
Voor aanpassingen: get-deck, daarna update-slide, add-slide, move-slide of delete-slide, en bump-version.
Nieuwe decks zijn niet gepubliceerd. Publiceer alleen als daar om gevraagd wordt.
TEXT)]
class SlidesServer extends Server
{
    public int $defaultPaginationLength = 50;

    protected bool $isTrusted = false;

    protected array $tools = [
        ListCoursesTool::class,
        ListTopicsTool::class,
        ListDecksTool::class,
        GetDeckTool::class,
        SearchTool::class,
        ListLayoutsTool::class,
        CreateDeckTool::class,
        UpdateDeckTool::class,
        AddSlideTool::class,
        UpdateSlideTool::class,
        DeleteSlideTool::class,
        MoveSlideTool::class,
        ReplaceSlidesTool::class,
        UploadMediaTool::class,
        BumpVersionTool::class,
        PublishDeckTool::class,
        UnpublishDeckTool::class,
    ];

    protected function boot(): void
    {
        // Set on every start, so trust never carries over to a later server.
        app()->instance('mcp.trusted', $this->isTrusted);
    }
}
