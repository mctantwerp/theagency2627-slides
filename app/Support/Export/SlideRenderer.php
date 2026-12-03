<?php

namespace App\Support\Export;

interface SlideRenderer
{
    public function pdf(string $html, float $widthMm, float $heightMm): string;

    /** Returns a PNG of the whole page. */
    public function screenshot(string $html, int $width, int $height): string;
}
