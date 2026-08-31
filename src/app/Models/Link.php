<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;


#[Fillable(['original_url', 'short_code', 'user_id'])]
class Link extends Model
{
    protected function shortUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => route('links.redirect', ['shortCode' => $this->short_code]),
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class);
    }
}
