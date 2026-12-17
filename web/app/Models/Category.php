<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'name_ar', 'name_en', 'icon'])]
class Category extends Model
{
    public const NO_ISSUE = 'no_issue';

    /** @return BelongsToMany<Authority, $this> */
    public function authorities(): BelongsToMany
    {
        return $this->belongsToMany(Authority::class)
            ->withPivot('city_id')
            ->withTimestamps();
    }

    /** @return HasMany<Report, $this> */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
}
