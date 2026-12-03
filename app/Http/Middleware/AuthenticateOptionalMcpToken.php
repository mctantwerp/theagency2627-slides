<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateOptionalMcpToken
{
    /**
     * Without a token you may read. A token that is sent must be the admin's, never silently ignored.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->headers->has('Authorization')) {
            return $next($request);
        }

        $user = Auth::guard('sanctum')->user();

        abort_unless($user instanceof User, 401, 'Unauthenticated.');
        abort_unless($user->isAdmin(), 403);

        Auth::shouldUse('sanctum');

        return $next($request);
    }
}
