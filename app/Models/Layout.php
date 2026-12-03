<?php

namespace App\Models;

use Database\Factories\LayoutFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['key', 'name'])]
class Layout extends Model
{
    /** @use HasFactory<LayoutFactory> */
    use HasFactory;

    /** @return HasMany<Slide, $this> */
    public function slides(): HasMany
    {
        return $this->hasMany(Slide::class);
    }
}
