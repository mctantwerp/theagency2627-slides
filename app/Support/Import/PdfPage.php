<?php

namespace App\Support\Import;

class PdfPage
{
    public function __construct(
        public readonly string $imagePath,
        public readonly string $text,
    ) {}
}
