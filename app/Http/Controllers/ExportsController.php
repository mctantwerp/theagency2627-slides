<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportsController
{
    public function show(string $file): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists("exports/{$file}"), 404);

        return Storage::disk('local')->download("exports/{$file}");
    }
}
