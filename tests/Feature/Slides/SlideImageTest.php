<?php

use App\Actions\StoreSlideImage;
use App\Filament\Resources\Decks\Pages\EditDeck;
use App\Filament\Resources\Decks\RelationManagers\ImagesRelationManager;
use App\Models\Deck;
use App\Models\User;
use App\Support\Slides\SlideBodyValidator;
use App\Support\Slides\SlideMarkdown;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

use function Pest\Livewire\livewire;

beforeEach(function () {
    Storage::fake('public');
});

function storeImage(Deck $deck, string $filename = 'Schema Git.png', int $width = 2400, string $alt = 'Schema van Git'): Media
{
    $file = UploadedFile::fake()->image($filename, $width, (int) ($width / 2));

    return app(StoreSlideImage::class)->execute($deck, $file->getPathname(), $filename, $alt);
}

it('stores an image with a stable name and responsive webp versions', function () {
    $image = storeImage(Deck::factory()->create());

    expect($image->name)->toBe('schema-git.png')
        ->and($image->getCustomProperty('width'))->toBe(2400)
        ->and($image->getUrl('web'))->toEndWith('.webp')
        ->and($image->getSrcset('web'))->toContain('.webp 1920w');

    Storage::disk('public')->assertExists($image->getPathRelativeToRoot('web'));
});

it('never scales a small image up', function () {
    preg_match_all('/ (\d+)w/', storeImage(Deck::factory()->create(), width: 900)->getSrcset('web'), $matches);

    expect(max($matches[1]))->toEqual(900);
});

it('does not expose the numeric id in the file path', function () {
    $image = storeImage(Deck::factory()->create());

    expect($image->getPathRelativeToRoot())->toBe("media/{$image->uuid}/schema-git.png");
});

it('keeps names unique within a deck', function () {
    $deck = Deck::factory()->create();

    expect(storeImage($deck)->name)->toBe('schema-git.png')
        ->and(storeImage($deck)->name)->toBe('schema-git-2.png')
        ->and(storeImage(Deck::factory()->create())->name)->toBe('schema-git.png');
});

it('requires an alt text', function () {
    storeImage(Deck::factory()->create(), alt: ' ');
})->throws(InvalidArgumentException::class);

it('removes the files together with the image or its deck', function (string $target) {
    $deck = Deck::factory()->create();
    $image = storeImage($deck);

    $target === 'deck' ? $deck->delete() : $image->delete();

    expect(Storage::disk('public')->allFiles())->toBe([])
        ->and(Media::count())->toBe(0);
})->with(['image', 'deck']);

it('turns a media reference into a responsive image', function () {
    $deck = Deck::factory()->create();
    storeImage($deck);

    $html = app(SlideMarkdown::class)->toHtml('![](media:schema-git.png)', $deck);

    expect($html)->toContain('alt="Schema van Git"', '.webp 1920w', 'width="2400"', 'height="1200"')
        ->not->toContain('media:');
});

it('prefers the alt text written in the slide', function () {
    $deck = Deck::factory()->create();
    storeImage($deck);

    expect(app(SlideMarkdown::class)->toHtml('![Eigen "tekst"](media:schema-git.png)', $deck))
        ->toContain('alt="Eigen &quot;tekst&quot;"');
});

it('never resolves the image of another deck', function () {
    $deck = Deck::factory()->create();
    storeImage($deck);
    $other = Deck::factory()->create();

    app(SlideMarkdown::class)->toHtml('![a](media:schema-git.png)', $deck);

    expect(app(SlideMarkdown::class)->toHtml('![a](media:schema-git.png)', $other))
        ->toContain('Afbeelding niet gevonden: schema-git.png')
        ->not->toContain('<img');
});

it('validates image references against the deck', function () {
    $deck = Deck::factory()->create();
    storeImage($deck);
    $validator = app(SlideBodyValidator::class);

    expect($validator->validate('media', '![](media:schema-git.png)', $deck))->toBe([])
        ->and($validator->validate('media', '![a](media:weg.png)', $deck))->toBe(['De afbeelding "weg.png" bestaat niet in dit deck.'])
        ->and($validator->validate('media', '![](https://example.com/a.png)', $deck))->toBe(['Elke afbeelding heeft een alt-tekst nodig.']);
});

it('uploads an image in the admin', function () {
    config()->set('admin.email', 'admin@example.com');
    $this->actingAs(User::factory()->create(['email' => 'admin@example.com']));
    $deck = Deck::factory()->create();

    livewire(ImagesRelationManager::class, ['ownerRecord' => $deck, 'pageClass' => EditDeck::class])
        ->callAction(TestAction::make(CreateAction::class)->table(), [
            'file' => UploadedFile::fake()->image('foto.jpg', 800, 600),
            'alt' => 'Een foto',
        ])
        ->assertHasNoFormErrors();

    expect($deck->images()->sole()->name)->toBe('foto.jpg');
});

it('changes the alt text in the admin', function () {
    config()->set('admin.email', 'admin@example.com');
    $this->actingAs(User::factory()->create(['email' => 'admin@example.com']));
    $deck = Deck::factory()->create();
    $image = storeImage($deck);

    livewire(ImagesRelationManager::class, ['ownerRecord' => $deck, 'pageClass' => EditDeck::class])
        ->callAction(TestAction::make(EditAction::class)->table($image), ['alt' => 'Nieuw'])
        ->assertHasNoFormErrors();

    expect($image->fresh()->getCustomProperty('alt'))->toBe('Nieuw')
        ->and($image->fresh()->getCustomProperty('width'))->toBe(2400);
});

it('refuses an upload without alt text or of the wrong type', function () {
    config()->set('admin.email', 'admin@example.com');
    $this->actingAs(User::factory()->create(['email' => 'admin@example.com']));

    livewire(ImagesRelationManager::class, ['ownerRecord' => Deck::factory()->create(), 'pageClass' => EditDeck::class])
        ->callAction(TestAction::make(CreateAction::class)->table(), [
            'file' => UploadedFile::fake()->create('x.svg', 1, 'image/svg+xml'),
            'alt' => '',
        ])
        ->assertHasFormErrors(['file', 'alt']);
});
