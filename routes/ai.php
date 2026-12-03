<?php

use App\Mcp\Servers\SlidesServer;
use Laravel\Mcp\Facades\Mcp;

Mcp::web('mcp', SlidesServer::class)
    ->middleware(['auth:sanctum', 'can:manageSlides', 'throttle:120,1'])
    ->name('mcp.slides');

// Runs as a local process on the machine that holds the database, so it needs no token.
Mcp::local('slides', SlidesServer::class);
