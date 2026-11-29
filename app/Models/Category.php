<?php

namespace App\Models;

use App\Enums\CategoryColor;
use App\Enums\CategoryIcon;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Represents a themed discussion table ("Plaudertisch") in the forum.
 *
 * Separates the full welcoming title (`name`) from a concise split-tag label
 * (`tag`) used in compact topic badges so multi-word table names do not wrap
 * card metadata onto extra lines.
 */
#[Fillable(['name', 'slug', 'tag', 'color', 'icon', 'description', 'sort_order'])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'color' => CategoryColor::class,
            'icon' => CategoryIcon::class,
        ];
    }

    /**
     * Resolve the table's Tailwind theme classes from its color token, defaulting to amber.
     *
     * @return array{cloth: string, stats: string, iconBox: string}
     */
    public function theme(): array
    {
        return ($this->color ?? CategoryColor::Amber)->theme();
    }

    /**
     * Bind routes by slug so table URLs stay readable and avoid exposing sequential IDs.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** @return HasMany<Topic, $this> */
    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }

    /** @return HasManyThrough<Post, Topic, $this> */
    public function posts(): HasManyThrough
    {
        return $this->hasManyThrough(Post::class, Topic::class);
    }

    /**
     * Resolve the latest topic by reply/creation activity rather than creation date
     * so start-page table cards highlight active conversations.
     *
     * @return HasOne<Topic, $this>
     */
    public function latestTopic(): HasOne
    {
        return $this->hasOne(Topic::class)->latestOfMany('last_activity_at');
    }
}
