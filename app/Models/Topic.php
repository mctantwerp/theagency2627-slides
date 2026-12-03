<?php

namespace App\Models;

use Database\Factories\TopicFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'slug', 'description'])]
class Topic extends Model
{
    /** @use HasFactory<TopicFactory> */
    use HasFactory;

    /** @return BelongsToMany<Deck, $this> */
    public function decks(): BelongsToMany
    {
        return $this->belongsToMany(Deck::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
