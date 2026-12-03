<?php

namespace App\Mcp;

use App\Models\User;

class McpViewer
{
    /**
     * Closed by default: only the admin's token or the local server may manage.
     */
    public static function canManage(): bool
    {
        if (app()->bound('mcp.trusted')) {
            if (app('mcp.trusted') === true) {
                return true;
            }
        }

        $user = auth()->user();

        return $user instanceof User && $user->isAdmin();
    }
}
