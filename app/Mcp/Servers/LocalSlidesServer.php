<?php

namespace App\Mcp\Servers;

/**
 * Runs as a process on the machine that holds the database, so whoever starts it is the admin.
 */
class LocalSlidesServer extends SlidesServer
{
    protected bool $isTrusted = true;
}
