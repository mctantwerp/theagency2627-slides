<?php

namespace App\Rules;

use App\Models\Deck;
use App\Models\Layout;
use App\Support\Slides\SlideBodyValidator;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidSlideBody implements ValidationRule
{
    /** An empty body must be checked too: some layouts require content. */
    public bool $implicit = true;

    public function __construct(
        private readonly ?int $layoutId,
        private readonly ?Deck $deck = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $layout = Layout::find($this->layoutId);

        if (! $layout) {
            return;
        }

        foreach (app(SlideBodyValidator::class)->validate($layout->key, $value, $this->deck) as $error) {
            $fail($error);
        }
    }
}
