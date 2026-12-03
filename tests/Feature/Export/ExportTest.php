<?php

use App\Actions\ExportDecksToZip;
use App\Actions\ExportDeckToPdf;
use App\Actions\ExportDeckToPptx;
use App\Filament\Resources\Decks\Pages\EditDeck;
use App\Filament\Resources\Decks\Pages\ListDecks;
use App\Jobs\ExportDecksJob;
use App\Models\Course;
use App\Models\Deck;
use App\Models\Layout;
use App\Models\Slide;
use App\Models\User;
use App\Support\Export\ExportDocument;
use App\Support\Export\SlideRenderer;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpPresentation\IOFactory;

use function Pest\Livewire\livewire;

class FakeRenderer implements SlideRenderer
{
    public array $documents = [];

    public ?string $failOn = null;

    public function pdf(string $html, float $widthMm, float $heightMm): string
    {
        $this->remember($html);

        return "%PDF-fake {$widthMm}x{$heightMm}";
    }

    public function screenshot(string $html, int $width, int $height): string
    {
        $this->remember($html);

        $image = imagecreatetruecolor($width, $height);
        ob_start();
        imagepng($image);

        return (string) ob_get_clean();
    }

    private function remember(string $html): void
    {
        if ($this->failOn && str_contains($html, $this->failOn)) {
            throw new RuntimeException('Chrome crashed');
        }

        $this->documents[] = $html;
    }
}

beforeEach(function () {
    Storage::fake('local');
    config()->set('admin.email', 'admin@example.com');
    $this->admin = User::factory()->create(['email' => 'admin@example.com']);
    $this->renderer = new FakeRenderer;
    app()->instance(SlideRenderer::class, $this->renderer);
    $this->layout = Layout::firstOrCreate(['key' => 'statement'], ['name' => 'Statement']);
});

function exportDeck(string $slug, int $slides = 2, array $attributes = []): Deck
{
    $deck = Deck::factory()->create(['slug' => $slug, ...$attributes]);

    foreach (range(1, $slides) as $position) {
        if ($slides === 0) {
            break;
        }

        Slide::factory()->for($deck)->for(test()->layout)->create([
            'position' => $position,
            'title' => "Titel {$position} van {$slug}",
            'notes' => "Notitie {$position}\nTweede regel",
        ]);
    }

    return $deck;
}

function zipEntries(string $path): array
{
    $zip = new ZipArchive;
    $zip->open($path);
    $names = array_map(fn (int $index): string => $zip->getNameIndex($index), range(0, $zip->numFiles - 1));
    $zip->close();
    sort($names);

    return $names;
}

it('builds a self contained document with every slide', function () {
    $html = app(ExportDocument::class)->pdf(exportDeck('demo'), withNotes: false);

    expect($html)->toContain('Titel 1 van demo', 'Titel 2 van demo', 'data:font/woff', 'data:image/png;base64,')
        ->not->toContain('Notitie 1', 'url(/build/', 'src="'.config('app.url'));
});

it('puts the notes under the slides on request', function () {
    expect(app(ExportDocument::class)->pdf(exportDeck('demo'), withNotes: true))->toContain('Notitie 1', 'Notitie 2');
});

it('turns videos into a link', function () {
    $deck = exportDeck('demo', 1);
    $deck->slides()->update(['body' => '::: embed https://www.youtube.com/watch?v=aqz-KE-bpKQ'."\n:::"]);

    expect(app(ExportDocument::class)->pdf($deck, withNotes: false))
        ->toContain('href="https://youtu.be/aqz-KE-bpKQ"')
        ->not->toContain('<iframe');
});

it('exports a 16:9 pdf named after slug and version', function () {
    $file = app(ExportDeckToPdf::class)->execute(exportDeck('demo', attributes: ['version_patch' => 3]));

    expect($file->name)->toBe('demo-v1.0.3.pdf')
        ->and($file->contents)->toStartWith('%PDF-fake 338.67x190.5');
});

it('exports a pptx with one picture per slide and the notes', function () {
    $file = app(ExportDeckToPptx::class)->execute(exportDeck('demo', 7));
    $path = tempnam(sys_get_temp_dir(), 'pptx');
    file_put_contents($path, $file->contents);

    $presentation = IOFactory::createReader('PowerPoint2007')->load($path);
    $slides = $presentation->getAllSlides();

    // The library's reader skips note placeholders, so the notes are checked in the file itself.
    $zip = new ZipArchive;
    $zip->open($path);
    $lastNote = (string) $zip->getFromName('ppt/notesSlides/notesSlide7.xml');
    $zip->close();

    expect($file->name)->toBe('demo-v1.0.0.pptx')
        ->and($slides)->toHaveCount(7)
        ->and($slides[0]->getShapeCollection())->toHaveCount(1)
        ->and($lastNote)->toContain('Notitie 7', 'Tweede regel')
        // seven slides are captured in two batches
        ->and($this->renderer->documents)->toHaveCount(2);

    unlink($path);
});

it('refuses to export a deck without slides', function () {
    app(ExportDeckToPdf::class)->execute(Deck::factory()->create());
})->throws(RuntimeException::class);

it('zips every deck per course, drafts included', function () {
    $course = Course::factory()->create(['code' => '2.1', 'name' => 'Web / productie']);
    exportDeck('een', attributes: ['course_id' => $course->id]);
    exportDeck('twee', attributes: ['course_id' => $course->id, 'published_at' => now()]);

    $result = app(ExportDecksToZip::class)->execute(Deck::all());

    expect($result->failures)->toBe([])
        ->and(zipEntries(Storage::disk('local')->path($result->path)))->toBe([
            '2.1 Web - productie/een-v1.0.0-notities.pdf',
            '2.1 Web - productie/een-v1.0.0.pptx',
            '2.1 Web - productie/twee-v1.0.0-notities.pdf',
            '2.1 Web - productie/twee-v1.0.0.pptx',
        ]);
});

it('keeps going when one deck fails, and says so', function () {
    exportDeck('goed');
    exportDeck('kapot');
    Deck::factory()->create(['slug' => 'leeg']);
    $this->renderer->failOn = 'van kapot';

    $result = app(ExportDecksToZip::class)->execute(Deck::all());
    $entries = zipEntries(Storage::disk('local')->path($result->path));

    expect(array_keys($result->failures))->toBe(['kapot'])
        ->and(implode(' ', $entries))->toContain('goed-v1.0.0-notities.pdf', 'FOUTEN.txt')
        ->not->toContain('kapot-v', 'leeg-v');
});

it('downloads a single deck from the admin', function (string $action, string $name) {
    $this->actingAs($this->admin);
    $deck = exportDeck('demo');

    livewire(EditDeck::class, ['record' => $deck->slug])
        ->callAction($action)
        ->assertFileDownloaded($name);
})->with([
    ['exportPdf', 'demo-v1.0.0.pdf'],
    ['exportPdfWithNotes', 'demo-v1.0.0-notities.pdf'],
    ['exportPptx', 'demo-v1.0.0.pptx'],
]);

it('queues the export of everything or of a selection', function () {
    Queue::fake();
    $this->actingAs($this->admin);
    $deck = exportDeck('demo');

    livewire(ListDecks::class)->callAction('exportAll');
    livewire(ListDecks::class)->selectTableRecords([$deck])->callAction(TestAction::make('exportSelection')->table()->bulk());

    Queue::assertPushed(ExportDecksJob::class, 2);
});

it('tells the admin when the zip is ready', function () {
    exportDeck('demo');

    (new ExportDecksJob($this->admin->id))->handle(app(ExportDecksToZip::class));

    $notification = $this->admin->notifications()->sole();

    expect(json_encode($notification->data))->toContain('Export klaar', 'exports\/lessen-');
});

it('only lets the admin download a zip', function () {
    Storage::disk('local')->put('exports/lessen-test.zip', 'zip');
    $url = route('exports.show', 'lessen-test.zip');

    $this->get($url)->assertForbidden();
    $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    $this->actingAs($this->admin)->get($url)->assertOk()->assertDownload('lessen-test.zip');
    $this->actingAs($this->admin)->get(route('exports.show', 'weg.zip'))->assertNotFound();
    $this->actingAs($this->admin)->get('exports/..%2F..%2F.env')->assertNotFound();
});

it('exports from the command line', function () {
    exportDeck('demo');

    $this->artisan('decks:export')->expectsOutputToContain('demo')->assertSuccessful();

    expect(Storage::disk('local')->files('exports'))->toHaveCount(1);
});

it('reports failures from the command line', function () {
    exportDeck('kapot');
    $this->renderer->failOn = 'van kapot';

    $this->artisan('decks:export')->assertFailed();
});
