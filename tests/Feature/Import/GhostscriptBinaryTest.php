<?php

use App\Support\GhostscriptBinary;

it('finds ghostscript without any configuration', function () {
    $directory = sys_get_temp_dir().'/gs-'.uniqid();
    mkdir($directory);
    file_put_contents("{$directory}/gs", "#!/bin/sh\n");
    chmod("{$directory}/gs", 0755);

    expect((new GhostscriptBinary(searchPath: $directory, systemDirectories: []))->path())->toBe("{$directory}/gs")
        ->and((new GhostscriptBinary(searchPath: '', systemDirectories: [$directory]))->path())->toBe("{$directory}/gs");
});

it('explains what to install when it is missing', function () {
    (new GhostscriptBinary(searchPath: '', systemDirectories: []))->path();
})->throws(RuntimeException::class, 'Ghostscript');
