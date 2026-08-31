<?php

namespace App\Services;

use Illuminate\Support\Str;


class ShortCodeService
{
    public function generate(): string
    {
        return Str::random(
            config('shortener.short_code_length')
        );
    }
}
