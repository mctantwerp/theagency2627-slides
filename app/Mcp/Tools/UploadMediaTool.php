<?php

namespace App\Mcp\Tools;

use App\Actions\FetchRemoteImage;
use App\Actions\StoreSlideImageContents;
use App\Mcp\Concerns\OnlyForAdmin;
use App\Mcp\Concerns\WorksWithDecks;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;

#[Name('upload-media')]
#[Description('Voeg een afbeelding (jpg, png, webp) toe aan een deck, als base64 of via een https-adres. Geeft de Markdown terug.')]
class UploadMediaTool extends Tool
{
    use OnlyForAdmin;
    use WorksWithDecks;

    public function handle(Request $request, FetchRemoteImage $fetch, StoreSlideImageContents $store): Response
    {
        $deck = $this->deck($request);

        $data = $request->validate([
            'filename' => ['required', 'string', 'max:200'],
            'alt' => ['required', 'string', 'max:255'],
            'data' => ['required_without:url', 'prohibits:url', 'string'],
            'url' => ['required_without:data', 'string', 'max:2000'],
        ]);

        $contents = isset($data['url'])
            ? $fetch->execute($data['url'])
            : $this->decode($data['data']);

        $image = $store->execute($deck, $contents, $data['filename'], $data['alt']);

        return Response::json([
            'name' => $image->name,
            'markdown' => "![{$data['alt']}](media:{$image->name})",
        ]);
    }

    private function decode(string $data): string
    {
        $contents = base64_decode((string) preg_replace('#^data:[^,]*,#', '', $data), true);

        if ($contents === false) {
            throw ValidationException::withMessages(['data' => 'Dit is geen geldige base64.']);
        }

        return $contents;
    }

    /** @return array<string, Type> */
    public function schema(JsonSchema $schema): array
    {
        return [
            'deck' => $schema->string()->description('Slug van het deck.')->required(),
            'filename' => $schema->string()->description('Bestandsnaam, bv. schema-git.png.')->required(),
            'alt' => $schema->string()->description('Beschrijving van wat er te zien is.')->required(),
            'data' => $schema->string()->description('Inhoud als base64. Geef data of url.'),
            'url' => $schema->string()->description('Publiek https-adres. Geef data of url.'),
        ];
    }
}
