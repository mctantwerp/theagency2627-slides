<?php

namespace App\Actions;

use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class FetchRemoteImage
{
    private int $maxBytes = 10 * 1024 * 1024;

    /**
     * The address is checked and pinned, so a URL can never reach the local network.
     */
    public function execute(string $url): string
    {
        $parts = parse_url($url);

        if (($parts['scheme'] ?? null) !== 'https' || ($parts['port'] ?? 443) !== 443) {
            $this->refuse('Alleen https-adressen op de standaardpoort zijn toegelaten.');
        }

        $host = $parts['host'] ?? '';
        $addresses = gethostbynamel($host) ?: [];

        if ($addresses === []) {
            $this->refuse('Dit adres kan niet gevonden worden.');
        }

        foreach ($addresses as $address) {
            if (! filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                $this->refuse('Dit adres wijst naar een intern netwerk.');
            }
        }

        $response = Http::timeout(15)
            ->withOptions([
                'allow_redirects' => false,
                'curl' => [CURLOPT_RESOLVE => ["{$host}:443:{$addresses[0]}"]],
                'progress' => function (int $total, int $downloaded): void {
                    if ($downloaded > $this->maxBytes) {
                        throw new RuntimeException('Download too large.');
                    }
                },
            ])
            ->get($url);

        if ($response->status() !== 200) {
            $this->refuse("Downloaden mislukt (status {$response->status()}). Doorverwijzingen worden niet gevolgd.");
        }

        return $response->body();
    }

    private function refuse(string $message): never
    {
        throw ValidationException::withMessages(['url' => $message]);
    }
}
