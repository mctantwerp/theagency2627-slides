<?php

namespace App\Support\Import;

use App\Support\GhostscriptBinary;
use Illuminate\Support\Facades\Process;
use RuntimeException;

class PdfReader
{
    private int $maxPages = 150;

    /**
     * Renders every page as a 1920 by 1080 picture and extracts its text.
     *
     * @return list<PdfPage>
     */
    public function read(string $pdf, string $directory): array
    {
        // Ghostscript would run a PostScript file as a program, so only real PDFs get through.
        if (file_get_contents($pdf, length: 5) !== '%PDF-') {
            throw new RuntimeException('Dit is geen PDF-bestand.');
        }

        // Other proportions are fitted whole, with white borders.
        $this->ghostscript($pdf, ['-sDEVICE=jpeg', '-dJPEGQ=92', '-g1920x1080', '-dPDFFitPage', '-dUseCropBox', '-dTextAlphaBits=4', '-dGraphicsAlphaBits=4', "-sOutputFile={$directory}/page-%d.jpg"]);

        $count = count(glob("{$directory}/page-*.jpg") ?: []);

        if ($count === 0) {
            throw new RuntimeException('In deze PDF is geen enkele pagina gevonden. Is het bestand beschadigd?');
        }

        if ($count > $this->maxPages) {
            throw new RuntimeException("Meer dan {$this->maxPages} pagina's. Splits de PDF eerst op.");
        }

        $this->ghostscript($pdf, ['-sDEVICE=txtwrite', "-sOutputFile={$directory}/text-%d.txt"]);

        return array_map(function (int $number) use ($directory): PdfPage {
            $text = "{$directory}/text-{$number}.txt";

            return new PdfPage("{$directory}/page-{$number}.jpg", is_file($text) ? (string) file_get_contents($text) : '');
        }, range(1, $count));
    }

    /** @param list<string> $options */
    private function ghostscript(string $pdf, array $options): void
    {
        // One page past the limit is enough to know the file is too long.
        $result = Process::timeout(600)->run([
            (new GhostscriptBinary)->path(),
            '-dSAFER', '-dBATCH', '-dNOPAUSE', '-q',
            // Ghostscript 10.00 garbles embedded fonts with its new PDF reader. Later versions only warn about this flag.
            '-dNEWPDF=false',
            '-dLastPage='.($this->maxPages + 1),
            ...$options,
            $pdf,
        ]);

        $output = $result->output().$result->errorOutput();

        if (str_contains(strtolower($output), 'password')) {
            throw new RuntimeException('Deze PDF is met een wachtwoord beveiligd.');
        }

        if ($result->failed()) {
            throw new RuntimeException('Ghostscript kon deze PDF niet lezen.');
        }
    }
}
