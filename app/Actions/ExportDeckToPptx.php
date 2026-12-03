<?php

namespace App\Actions;

use App\Models\Deck;
use App\Models\Slide;
use App\Support\Export\ExportDocument;
use App\Support\Export\ExportFile;
use App\Support\Export\SlideRenderer;
use PhpOffice\PhpPresentation\DocumentLayout;
use PhpOffice\PhpPresentation\IOFactory;
use PhpOffice\PhpPresentation\PhpPresentation;
use PhpOffice\PhpPresentation\Slide as PresentationSlide;
use RuntimeException;

class ExportDeckToPptx
{
    public function __construct(
        private readonly ExportDocument $document,
        private readonly SlideRenderer $renderer,
    ) {}

    public function execute(Deck $deck): ExportFile
    {
        $presentation = new PhpPresentation;
        $presentation->getLayout()->setDocumentLayout(DocumentLayout::LAYOUT_SCREEN_16X9);
        $presentation->getDocumentProperties()->setTitle($deck->title);
        $files = [];

        try {
            // Five at a time keeps each screenshot within Chrome's and PHP's limits.
            foreach ($this->document->slides($deck)->chunk(5) as $batch) {
                $page = $this->renderer->screenshot($this->document->stack($deck, $batch->values()), 1920, 1080 * $batch->count());

                foreach ($this->cut($page, $batch->count()) as $index => $file) {
                    $files[] = $file;
                    $entry = $batch->values()[$index];
                    $slide = $entry['number'] === 1 ? $presentation->getSlide(0) : $presentation->createSlide();
                    $this->fill($slide, $file, $entry['slide']);
                }
            }

            $path = $this->temporaryFile();
            $files[] = $path;
            IOFactory::createWriter($presentation, 'PowerPoint2007')->save($path);

            return new ExportFile(ExportFile::nameFor($deck, 'pptx'), (string) file_get_contents($path));
        } finally {
            array_map(unlink(...), array_filter($files, is_file(...)));
        }
    }

    private function fill(PresentationSlide $slide, string $picture, Slide $source): void
    {
        $slide->createDrawingShape()
            ->setName($source->title)
            ->setDescription($source->title)
            ->setPath($picture)
            ->setResizeProportional(false)
            ->setWidth(960)
            ->setHeight(540);

        if (blank($source->notes)) {
            return;
        }

        $shape = $slide->getNote()->createRichTextShape()->setWidth(600)->setHeight(400)->setOffsetY(380);

        foreach (preg_split('/\R/', (string) $source->notes) ?: [] as $index => $line) {
            $paragraph = $index === 0 ? $shape->getActiveParagraph() : $shape->createParagraph();
            $paragraph->createTextRun($line);
        }
    }

    /** @return list<string> Paths of one PNG per slide. */
    private function cut(string $page, int $count): array
    {
        $image = imagecreatefromstring($page);

        if (! $image) {
            throw new RuntimeException('De schermafbeelding van de slides is onleesbaar.');
        }

        // The screenshot may have a higher pixel density than asked for.
        $height = intdiv(imagesy($image), $count);
        $paths = [];

        foreach (range(0, $count - 1) as $index) {
            $part = imagecrop($image, ['x' => 0, 'y' => $index * $height, 'width' => imagesx($image), 'height' => $height]);

            if (! $part) {
                throw new RuntimeException('Een slide kon niet uit de schermafbeelding geknipt worden.');
            }

            $path = $this->temporaryFile().'.png';
            imagepng($part, $path);
            $paths[] = $path;
        }

        return $paths;
    }

    private function temporaryFile(): string
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'export');
        unlink($path);

        return $path;
    }
}
