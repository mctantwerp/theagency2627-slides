<?php

namespace App\Models;

use Database\Factories\BrandingColorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['branding_id', 'name', 'hex', 'position'])]
class BrandingColor extends Model
{
    /** @use HasFactory<BrandingColorFactory> */
    use HasFactory;

    /**
     * Black or white, whichever contrasts most with the background (WCAG relative luminance).
     */
    public static function textOn(string $hex): string
    {
        [$red, $green, $blue] = array_map(function (string $channel): float {
            $value = hexdec($channel) / 255;

            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, str_split(ltrim($hex, '#'), 2));

        $luminance = 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;

        return $luminance > 0.179 ? '#000000' : '#ffffff';
    }

    /** @return BelongsTo<Branding, $this> */
    public function branding(): BelongsTo
    {
        return $this->belongsTo(Branding::class);
    }
}
