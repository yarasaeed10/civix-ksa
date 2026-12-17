<?php

namespace App\Models;

use App\Enums\AuthorityType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['city_id', 'name_ar', 'name_en', 'type'])]
class Authority extends Model
{
    protected function casts(): array
    {
        return [
            'type' => AuthorityType::class,
        ];
    }

    /**
     * The authority that handles a category in a city (automatic routing).
     */
    public static function responsibleFor(int $cityId, int $categoryId): ?self
    {
        return static::query()
            ->whereHas('categories', fn ($q) => $q
                ->where('categories.id', $categoryId)
                ->where('authority_category.city_id', $cityId))
            ->first();
    }

    /** @return BelongsTo<City, $this> */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    /** @return BelongsToMany<Category, $this> */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)
            ->withPivot('city_id')
            ->withTimestamps();
    }

    /** @return HasMany<Report, $this> */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    /** @return HasMany<User, $this> */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
