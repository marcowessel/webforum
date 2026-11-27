<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

/**
 * Represents a registered forum member.
 *
 * Registration intentionally completes in one step without requiring an email
 * address or verification flow to keep onboarding barrier-free for older adults.
 */
#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    /** @return HasMany<Topic, $this> */
    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }

    /** @return HasMany<Post, $this> */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /** @return HasMany<PostVote, $this> */
    public function postVotes(): HasMany
    {
        return $this->hasMany(PostVote::class);
    }

    /**
     * Default to regular member privileges if `role` is unset to prevent accidental
     * privilege escalation on uninitialized models.
     */
    public function isStaff(): bool
    {
        return ($this->role ?? UserRole::User)->isStaff();
    }

    public function isAdmin(): bool
    {
        return ($this->role ?? UserRole::User) === UserRole::Admin;
    }

    /**
     * Derive two-letter avatar initials from the member's nickname, supporting
     * CamelCase, whitespace/underscore separators, German umlauts, and single-word
     * names. Falls back to "SM" (Stübchen-Mitglied) if the name is empty.
     */
    public function initials(): string
    {
        $name = trim($this->name);
        if ($name === '') {
            return 'SM';
        }

        $parts = preg_split('/(?<=[\p{Ll}\p{Nd}])(?=\p{Lu})|[\s_]+/u', $name) ?: [];
        $parts = array_values(array_filter($parts, static fn (string $part): bool => $part !== ''));

        if (count($parts) >= 2) {
            return Str::upper(Str::substr($parts[0], 0, 1).Str::substr($parts[1], 0, 1));
        }

        return Str::upper(Str::substr($name, 0, 2));
    }
}
