<?php

namespace App\Actions;

use App\Models\Course;
use App\Models\Deck;
use App\Models\Layout;
use App\Support\Import\PdfPage;
use App\Support\Import\PdfReader;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class ImportPdfAsDeck
{
    public function __construct(
        private readonly PdfReader $reader,
        private readonly StoreSlideImage $storeImage,
    ) {}

    public function execute(string $pdf, string $filename, Course $course): Deck
    {
        $directory = sys_get_temp_dir().'/import-'.Str::random(16);
        File::makeDirectory($directory);

        try {
            $pages = $this->reader->read($pdf, $directory);
            $title = Str::limit(trim(str_replace('_', ' ', pathinfo($filename, PATHINFO_FILENAME))), 200, '') ?: 'Import';

            $deck = Deck::create([
                'course_id' => $course->id,
                'title' => $title,
                'slug' => Deck::freeSlug($title),
            ]);

            try {
                $this->addSlides($deck, $pages);
            } catch (Throwable $exception) {
                // Half a presentation is worse than none; deleting also removes the pictures.
                $deck->delete();

                throw $exception;
            }

            return $deck;
        } finally {
            File::deleteDirectory($directory);
        }
    }

    /** @param list<PdfPage> $pages */
    private function addSlides(Deck $deck, array $pages): void
    {
        $layout = Layout::firstOrCreate(['key' => 'page'], ['name' => 'Pagina (import)']);

        foreach ($pages as $index => $page) {
            $number = $index + 1;
            $title = $this->title($page->text) ?: "Pagina {$number}";
            $text = $this->plainText($page->text) ?: $title;
            $image = $this->storeImage->execute($deck, $page->imagePath, "pagina-{$number}.jpg", Str::limit($text, 250, ''));

            $deck->slides()->create([
                'layout_id' => $layout->id,
                'position' => $number,
                'title' => $title,
                'body' => "![{$text}](media:{$image->name})",
            ]);
        }
    }

    private function title(string $text): string
    {
        $firstLine = Str::of($text)->explode("\n")->map(fn (string $line): string => Str::squish($line))->first(fn (string $line): bool => $line !== '');

        return Str::limit((string) $firstLine, 120, '');
    }

    /** The page text becomes the alt text, so it may not contain anything Markdown reads as syntax. */
    private function plainText(string $text): string
    {
        $clean = str_replace(['[', ']', '\\', '`', '<', '>'], ' ', mb_scrub($text));

        return Str::limit(Str::squish($clean), 2000, '');
    }
}
