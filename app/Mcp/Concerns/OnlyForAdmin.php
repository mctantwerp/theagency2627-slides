<?php

namespace App\Mcp\Concerns;

use App\Mcp\McpViewer;

trait OnlyForAdmin
{
    /**
     * An unregistered tool can neither be listed nor called.
     */
    public function shouldRegister(): bool
    {
        return McpViewer::canManage();
    }
}
