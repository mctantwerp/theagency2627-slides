<?php

use App\Http\Middleware\AuthenticateOptionalMcpToken;
use App\Mcp\Servers\LocalSlidesServer;
use App\Mcp\Servers\SlidesServer;
use Laravel\Mcp\Facades\Mcp;

// Anyone may read. Managing needs the admin's token.
Mcp::web('mcp', SlidesServer::class)
    ->middleware([AuthenticateOptionalMcpToken::class, 'throttle:mcp'])
    ->name('mcp.slides');

Mcp::local('slides', LocalSlidesServer::class);
