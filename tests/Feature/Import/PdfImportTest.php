<?php

use App\Actions\ImportPdfAsDeck;
use App\Filament\Resources\Decks\Pages\ListDecks;
use App\Jobs\ImportPdfJob;
use App\Models\Course;
use App\Models\Deck;
use App\Models\User;
use App\Support\Search\DeckSearch;
use App\Support\Slides\SlideBodyValidator;
use Database\Seeders\LayoutSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

use function Pest\Livewire\livewire;

/**
 * A small but real PDF, one string of text per page.
 *
 * @param  list<string>  $pages
 */
function makePdf(array $pages, int $width = 960, int $height = 540): string
{
    $objects = [1 => '<< /Type /Catalog /Pages 2 0 R >>', 3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>'];
    $kids = [];
    $next = 4;

    foreach ($pages as $text) {
        $page = $next++;
        $content = $next++;
        $kids[] = "{$page} 0 R";
        $lines = '';

        foreach (explode("\n", $text) as $index => $line) {
            $lines .= 'BT /F1 40 Tf 60 '.($height - 100 - $index * 60).' Td ('.addcslashes($line, '()\\').') Tj ET ';
        }

        $objects[$page] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$width} {$height}] /Resources << /Font << /F1 3 0 R >> >> /Contents {$content} 0 R >>";
        $objects[$content] = '<< /Length '.strlen($lines)." >>\nstream\n{$lines}\nendstream";
    }

    $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.count($pages).' >>';
    ksort($objects);
    $pdf = "%PDF-1.4\n";
    $offsets = [];

    foreach ($objects as $number => $object) {
        $offsets[] = strlen($pdf);
        $pdf .= "{$number} 0 obj\n{$object}\nendobj\n";
    }

    $start = strlen($pdf);
    $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";

    foreach ($offsets as $offset) {
        $pdf .= sprintf("%010d 00000 n \n", $offset);
    }

    return $pdf.'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$start}\n%%EOF";
}

function pdfFile(string $contents): string
{
    $path = (string) tempnam(sys_get_temp_dir(), 'pdf');
    file_put_contents($path, $contents);

    return $path;
}

function import(array $pages, string $name = 'Mijn les.pdf', ...$size): Deck
{
    return app(ImportPdfAsDeck::class)->execute(pdfFile(makePdf($pages, ...$size)), $name, Course::factory()->create());
}

beforeEach(function () {
    Storage::fake('public');
    Storage::fake('local');
    $this->seed(LayoutSeeder::class);
    config()->set('admin.email', 'admin@example.com');
    $this->admin = User::factory()->create(['email' => 'admin@example.com']);
});

it('turns every page into a full picture slide of an unpublished deck', function () {
    $deck = import(["Git voor starters\nEen eerste les", 'Commits (en meer)']);
    $slides = $deck->slides()->with('layout')->get();

    expect($deck->title)->toBe('Mijn les')
        ->and($deck->isPublished())->toBeFalse()
        ->and($slides->pluck('layout.key')->unique()->all())->toBe(['page'])
        ->and($slides->pluck('title')->all())->toBe(['Git voor starters', 'Commits (en meer)'])
        ->and($slides[0]->body)->toBe('![Git voor starters Een eerste les](media:pagina-1.jpg)')
        ->and($deck->images()->count())->toBe(2)
        ->and($deck->images()->first()->getCustomProperty('width'))->toBe(1920);

    foreach ($slides as $slide) {
        expect(app(SlideBodyValidator::class)->validate('page', $slide->body, $deck))->toBe([]);
    }
});

it('keeps other proportions whole inside a 16:9 slide', function () {
    $image = import(['Staand'], 'a4.pdf', 595, 842)->images()->sole();
    [$width, $height] = getimagesize($image->getPath());
    $picture = imagecreatefromjpeg($image->getPath());

    expect([$width, $height])->toBe([1920, 1080])
        // white borders left and right, so nothing was cut off or stretched
        ->and(imagecolorat($picture, 10, 540))->toBe(0xFFFFFF);
});

it('gives a page without text a numbered title and still an alt text', function () {
    $slide = import(['Een', ''])->slides()->get()[1];

    expect($slide->title)->toBe('Pagina 2')
        ->and($slide->body)->toBe('![Pagina 2](media:pagina-2.jpg)');
});

it('keeps page text from breaking the markdown', function () {
    $deck = import(['Lijst [1] <b> `code` ](https://kwaad.example)']);
    $slide = $deck->slides()->sole();

    $html = $this->actingAs($this->admin)->get(route('decks.show', $deck))->assertOk()->getContent();

    expect($slide->body)->toEndWith('](media:pagina-1.jpg)')
        ->and(substr_count($slide->body, ']('))->toBe(1)
        ->and($html)->not->toContain('href="https://kwaad.example"');
});

it('shows the page without header, logo or footer', function () {
    $deck = import(['Alleen de pagina']);

    $this->actingAs($this->admin)->get(route('decks.show', $deck))
        ->assertSee('slide layout-page', false)
        ->assertDontSee('slide-header', false)
        ->assertDontSee('slide-footer', false)
        ->assertSee('sizes="100vw"', false);
});

it('makes the text of imported pages searchable', function () {
    import(["Titel\nHier staat rebase"])->publish();

    expect(app(DeckSearch::class)->search('rebase')->slides)->toHaveCount(1);
});

it('never reuses a slug', function () {
    expect(import(['a'])->slug)->toBe('mijn-les')
        ->and(import(['b'])->slug)->toBe('mijn-les-2');
});

it('refuses a file that is not a pdf, without running it', function (string $contents) {
    Process::fake();

    expect(fn () => app(ImportPdfAsDeck::class)->execute(pdfFile($contents), 'x.pdf', Course::factory()->create()))
        ->toThrow(RuntimeException::class, 'Dit is geen PDF-bestand.');

    Process::assertNothingRan();
})->with(['gewone tekst', "%!PS-Adobe-3.0\nshowpage"]);

it('leaves nothing behind when a pdf is broken', function () {
    expect(fn () => app(ImportPdfAsDeck::class)->execute(pdfFile("%PDF-1.4\nrommel"), 'x.pdf', Course::factory()->create()))
        ->toThrow(RuntimeException::class);

    expect(Deck::count())->toBe(0)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
});

it('says that a password protected pdf cannot be read', function () {
    $source = pdfFile(makePdf(['Geheim']));
    $locked = "{$source}-locked.pdf";
    Process::run(['gs', '-q', '-dBATCH', '-dNOPAUSE', '-sDEVICE=pdfwrite', '-sOwnerPassword=baas', '-sUserPassword=geheim', '-dEncryptionR=3', '-dKeyLength=128', "-sOutputFile={$locked}", $source])->throw();

    app(ImportPdfAsDeck::class)->execute($locked, 'x.pdf', Course::factory()->create());
})->throws(RuntimeException::class, 'Deze PDF is met een wachtwoord beveiligd.');

it('refuses more than 150 pages', function () {
    import(array_fill(0, 151, ''));
})->throws(RuntimeException::class, 'Meer dan 150 pagina');

it('queues one import per uploaded file', function () {
    Queue::fake();
    $this->actingAs($this->admin);
    $course = Course::factory()->create();

    livewire(ListDecks::class)
        ->callAction('importPdf', [
            'course_id' => $course->id,
            'files' => [
                UploadedFile::fake()->createWithContent('Eerste.pdf', makePdf(['a'])),
                UploadedFile::fake()->createWithContent('Tweede.pdf', makePdf(['b'])),
            ],
        ])
        ->assertHasNoFormErrors();

    Queue::assertPushed(ImportPdfJob::class, 2);
    Queue::assertPushed(ImportPdfJob::class, fn (ImportPdfJob $job) => $job->filename === 'Eerste.pdf' && Storage::disk('local')->exists($job->path));
});

it('imports in the job, tells the admin and removes the upload', function () {
    Storage::disk('local')->put('imports/upload.pdf', makePdf(['Hallo']));

    (new ImportPdfJob($this->admin->id, 'imports/upload.pdf', 'Hallo.pdf', Course::factory()->create()->id))->handle(app(ImportPdfAsDeck::class));

    expect(Deck::sole()->title)->toBe('Hallo')
        ->and(json_encode($this->admin->notifications()->sole()->data))->toContain('Import klaar', 'edit')
        ->and(Storage::disk('local')->exists('imports/upload.pdf'))->toBeFalse();
});

it('reports a failed import and removes the upload too', function () {
    Storage::disk('local')->put('imports/kapot.pdf', 'geen pdf');

    (new ImportPdfJob($this->admin->id, 'imports/kapot.pdf', 'Kapot.pdf', Course::factory()->create()->id))->handle(app(ImportPdfAsDeck::class));

    expect(Deck::count())->toBe(0)
        ->and(json_encode($this->admin->notifications()->sole()->data))->toContain('Import mislukt', 'Kapot.pdf', 'Dit is geen PDF-bestand.')
        ->and(Storage::disk('local')->exists('imports/kapot.pdf'))->toBeFalse();
});
