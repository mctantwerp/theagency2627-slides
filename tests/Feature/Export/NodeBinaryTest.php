<?php

use App\Support\NodeBinary;

function fakeHome(string ...$binaries): string
{
    $home = sys_get_temp_dir().'/home-'.uniqid();

    foreach ($binaries as $binary) {
        mkdir(dirname("{$home}/{$binary}"), 0777, true);
        file_put_contents("{$home}/{$binary}", "#!/bin/sh\n");
        chmod("{$home}/{$binary}", 0755);
    }

    return $home;
}

it('prefers a configured binary', function () {
    config()->set('services.node.binary', '/custom/node');

    expect((new NodeBinary(searchPath: '', home: '/nowhere'))->path())->toBe('/custom/node');
});

it('uses node from the path without any configuration', function () {
    config()->set('services.node.binary', null);
    $home = fakeHome('bin/node');

    expect((new NodeBinary(searchPath: "{$home}/bin", home: '/nowhere'))->path())->toBe("{$home}/bin/node");
});

it('finds the newest node of Herd or nvm when php has no path to it', function (string $directory) {
    config()->set('services.node.binary', null);
    $home = fakeHome("{$directory}/v9.0.0/bin/node", "{$directory}/v24.1.0/bin/node");

    expect((new NodeBinary(searchPath: '', home: $home, systemDirectories: []))->path())->toBe("{$home}/{$directory}/v24.1.0/bin/node");
})->with(['Library/Application Support/Herd/config/nvm/versions/node', '.nvm/versions/node']);

it('falls back to plain node', function () {
    config()->set('services.node.binary', null);

    expect((new NodeBinary(searchPath: '', home: '/nowhere', systemDirectories: []))->path())->toBe('node');
});
