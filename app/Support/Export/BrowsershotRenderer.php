<?php

namespace App\Support\Export;

use App\Support\NodeBinary;
use Spatie\Browsershot\Browsershot;

class BrowsershotRenderer implements SlideRenderer
{
    public function pdf(string $html, float $widthMm, float $heightMm): string
    {
        return $this->browser($html)
            ->paperSize($widthMm, $heightMm)
            ->margins(0, 0, 0, 0)
            ->showBackground()
            ->pdf();
    }

    public function screenshot(string $html, int $width, int $height): string
    {
        return $this->browser($html)
            ->windowSize($width, $height)
            ->screenshot();
    }

    private function browser(string $html): Browsershot
    {
        // The document is self contained and needs no scripts.
        $browser = Browsershot::html($html)
            ->setNodeModulePath(base_path('node_modules'))
            ->disableJavascript()
            ->waitUntilNetworkIdle()
            ->timeout(180);

        $browser->setNodeBinary((new NodeBinary)->path());

        if ($chrome = config('services.chrome.path')) {
            $browser->setChromePath($chrome);
        }

        return $browser;
    }
}
