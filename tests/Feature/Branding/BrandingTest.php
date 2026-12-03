<?php

use App\Filament\Resources\Brandings\Pages\CreateBranding;
use App\Filament\Resources\Brandings\Pages\EditBranding;
use App\Filament\Resources\Courses\Pages\ManageCourses;
use App\Models\Branding;
use App\Models\BrandingColor;
use App\Models\Course;
use App\Models\Deck;
use App\Models\Layout;
use App\Models\Slide;
use App\Models\User;
use App\Support\Branding\BrandingPreview;
use Database\Seeders\BrandingSeeder;
use Database\Seeders\LayoutSeeder;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Livewire\livewire;

function brand(string $name, string $hex, array $attributes = []): Branding
{
    $branding = Branding::factory()->create(['name' => $name, 'header_text' => "Kop {$name}", ...$attributes]);
    BrandingColor::factory()->for($branding)->create(['hex' => $hex]);

    return $branding;
}

function brandedDeck(Course $course, string $layout = 'title'): Deck
{
    $deck = Deck::factory()->published()->for($course)->create();
    Slide::factory()->for($deck)->create([
        'layout_id' => Layout::firstOrCreate(['key' => $layout], ['name' => $layout])->id,
    ]);

    return $deck;
}

function asAdmin(): void
{
    config()->set('admin.email', 'admin@example.com');
    test()->actingAs(User::factory()->create(['email' => 'admin@example.com']));
}

it('seeds the KdG style as the default branding, once', function () {
    $this->seed(BrandingSeeder::class);
    $this->seed(BrandingSeeder::class);

    $kdg = Branding::sole();

    expect($kdg->is_default)->toBeTrue()
        ->and($kdg->header_text)->toBe('Multimedia & Creatieve Technologie')
        ->and($kdg->colors)->toHaveCount(18)
        ->and($kdg->getFirstMedia('logo'))->not->toBeNull()
        ->and($kdg->getFirstMedia('logo_inverse'))->not->toBeNull();
});

it('uses the default branding for a course without a choice', function () {
    brand('Standaard', '#112233', ['is_default' => true, 'watermark_text' => 'STD']);
    $deck = brandedDeck(Course::factory()->create());

    $this->get(route('decks.show', $deck))
        ->assertSee('Kop Standaard · ')
        ->assertSee('--accent: #112233', false)
        ->assertSee('>STD</span>', false);
});

it('uses the branding of the course for all its decks', function () {
    brand('Standaard', '#112233', ['is_default' => true]);
    $gast = brand('Gast', '#ff0000', ['watermark_text' => null]);
    $deck = brandedDeck(Course::factory()->create(['branding_id' => $gast->id]));

    $this->get(route('decks.show', $deck))
        ->assertSee('Kop Gast · ')
        ->assertDontSee('Kop Standaard')
        ->assertSee('--accent: #ff0000', false)
        ->assertDontSee('slide-watermark', false)
        ->assertDontSee('images/kdg/logo-black.png');
});

it('takes the chosen color, and the first one when the choice belongs to another branding', function () {
    $standard = brand('Standaard', '#111111', ['is_default' => true]);
    $second = BrandingColor::factory()->for($standard)->create(['hex' => '#222222', 'position' => 2]);
    $other = brand('Ander', '#999999');

    $course = Course::factory()->create(['branding_color_id' => $second->id]);
    expect($course->accent())->toBe('#222222');

    $course->update(['branding_id' => $other->id]);
    expect($course->fresh()->accent())->toBe('#999999');
});

it('keeps text on the accent color readable', function (string $accent, string $text) {
    expect(BrandingColor::textOn($accent))->toBe($text);
})->with([
    ['#8c82b4', '#000000'],
    ['#cdeb32', '#000000'],
    ['#14213d', '#ffffff'],
    ['#000000', '#ffffff'],
]);

it('loads the uploaded fonts and logos of a branding', function () {
    $branding = brand('Gast', '#ff0000', ['is_default' => true]);
    $branding->addMedia(UploadedFile::fake()->create('titel.woff2', 5))->toMediaCollection('title_font');
    $branding->addMedia(UploadedFile::fake()->image('logo.png', 200, 80))->toMediaCollection('logo');
    $deck = brandedDeck(Course::factory()->create(), 'statement');

    $this->get(route('decks.show', $deck))
        ->assertSee("font-family: 'brand-{$branding->id}-title'", false)
        ->assertSee("--slide-title-font: 'brand-{$branding->id}-title'", false)
        ->assertSee($branding->getFirstMedia('logo')->getUrl())
        ->assertSee('alt="Gast"', false);
});

it('keeps exactly one default', function () {
    $first = brand('Een', '#111111', ['is_default' => true]);
    $second = brand('Twee', '#222222');

    $second->update(['is_default' => true]);

    expect(Branding::where('is_default', true)->pluck('id')->all())->toBe([$second->id])
        ->and($first->fresh()->is_default)->toBeFalse();
});

it('cannot delete the default or a branding in use', function () {
    asAdmin();
    $default = brand('Standaard', '#111111', ['is_default' => true]);
    $used = brand('Gebruikt', '#222222');
    $free = brand('Vrij', '#333333');
    Course::factory()->create(['branding_id' => $used->id]);

    expect($default->canBeDeleted())->toBeFalse()
        ->and($used->canBeDeleted())->toBeFalse()
        ->and($free->canBeDeleted())->toBeTrue();

    livewire(EditBranding::class, ['record' => $used->id])->assertActionHidden(DeleteAction::class);
});

it('creates a branding with colors, logo and font in the admin', function () {
    asAdmin();

    livewire(CreateBranding::class)
        ->fillForm([
            'name' => 'Gastles',
            'header_text' => 'Gastles 2026',
            'watermark_text' => 'GL',
            'colors' => [['name' => 'Nacht', 'hex' => '#14213d']],
            'logo' => UploadedFile::fake()->image('logo.png', 300, 100),
            'title_font' => UploadedFile::fake()->create('titel.woff2', 5),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $branding = Branding::where('name', 'Gastles')->sole();

    expect($branding->colors->pluck('hex')->all())->toBe(['#14213d'])
        ->and($branding->getFirstMedia('logo'))->not->toBeNull()
        ->and($branding->getFirstMedia('title_font')->file_name)->toBe('title_font.woff2');
});

it('stores uploads from the admin where visitors can reach them', function () {
    Storage::fake('local');
    config()->set('filesystems.default', 'local');
    config()->set('filament.default_filesystem_disk', 'local');
    asAdmin();

    livewire(CreateBranding::class)
        ->fillForm([
            'name' => 'Publiek',
            'header_text' => 'x',
            'colors' => [['name' => 'Zwart', 'hex' => '#000000']],
            'logo' => UploadedFile::fake()->image('logo.png', 300, 100),
            'logo_inverse' => UploadedFile::fake()->image('wit.png', 300, 100),
            'title_font' => UploadedFile::fake()->create('titel.ttf', 5),
            'body_font' => UploadedFile::fake()->create('tekst.ttf', 5),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Branding::where('name', 'Publiek')->sole()->media->pluck('disk')->unique()->all())->toBe(['public']);
});

it('refuses unsafe input in the admin', function () {
    asAdmin();

    livewire(CreateBranding::class)
        ->fillForm([
            'name' => 'x',
            'header_text' => 'x',
            'colors' => [['name' => 'Fout', 'hex' => 'red; background:url(//kwaad)']],
            'logo' => UploadedFile::fake()->create('logo.svg', 1, 'image/svg+xml'),
            'body_font' => UploadedFile::fake()->create('font.exe', 5),
        ])
        ->call('create')
        ->assertHasFormErrors(['logo', 'body_font']);

    expect(Branding::count())->toBe(0);
});

it('lets a course pick a branding and one of its colors', function () {
    asAdmin();
    brand('Standaard', '#111111', ['is_default' => true]);
    $other = brand('Ander', '#222222');
    $course = Course::factory()->create();

    livewire(ManageCourses::class)
        ->callAction(TestAction::make(EditAction::class)->table($course), [
            'branding_id' => $other->id,
            'branding_color_id' => $other->colors()->sole()->id,
        ])
        ->assertHasNoFormErrors();

    expect($course->fresh()->accent())->toBe('#222222');
});

it('refuses a color of another branding for a course', function () {
    asAdmin();
    $standard = brand('Standaard', '#111111', ['is_default' => true]);
    $other = brand('Ander', '#222222');
    $course = Course::factory()->create();

    livewire(ManageCourses::class)
        ->callAction(TestAction::make(EditAction::class)->table($course), [
            'branding_id' => $other->id,
            'branding_color_id' => $standard->colors()->sole()->id,
        ])
        ->assertHasFormErrors(['branding_color_id']);
});

it('previews a branding on sample slides', function () {
    $this->seed(LayoutSeeder::class);

    $document = app(BrandingPreview::class)->document(brand('Voorbeeld', '#abcdef'), 'title');

    expect($document)->toContain('Kop Voorbeeld', '--accent: #abcdef')
        ->and(Deck::count())->toBe(0);
});
