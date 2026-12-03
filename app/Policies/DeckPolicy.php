<?php

namespace App\Policies;

use App\Models\Deck;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DeckPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function present(?User $user, Deck $deck): Response
    {
        if ($user?->isAdmin()) {
            return Response::allow();
        }

        return Response::denyAsNotFound();
    }

    public function view(?User $user, Deck $deck): Response
    {
        if ($deck->isPublished()) {
            return Response::allow();
        }

        if ($user?->isAdmin()) {
            return Response::allow();
        }

        return Response::denyAsNotFound();
    }
}
