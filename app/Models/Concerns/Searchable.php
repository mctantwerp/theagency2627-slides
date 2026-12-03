<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait Searchable
{
    /**
     * Matches the word literally in any of the columns: % and _ carry no special meaning.
     *
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  list<string>  $columns
     */
    protected function orWhereContains(Builder $query, array $columns, string $word): void
    {
        $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $word).'%';

        foreach ($columns as $column) {
            $query->orWhereRaw("{$query->qualifyColumn($column)} like ? escape '!'", [$pattern]);
        }
    }
}
