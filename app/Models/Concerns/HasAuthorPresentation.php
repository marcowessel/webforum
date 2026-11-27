<?php

namespace App\Models\Concerns;

use App\Models\User;

/**
 * Shared author presentation helpers for forum content (`Topic` and `Post`),
 * providing DSGVO-compliant fallbacks when an author account has been deleted
 * (`user_id = null`).
 *
 * @property-read User|null $user
 */
trait HasAuthorPresentation
{
    /**
     * Fall back to a neutral label when `user_id` is null after DSGVO account deletion
     * so existing threads and replies stay readable without retaining personal data.
     */
    public function authorDisplayName(): string
    {
        return $this->user?->name ?? 'Ehemaliges Stübchen-Mitglied';
    }

    /**
     * Derive two-letter avatar initials, falling back to a neutral symbol for
     * anonymized (`null`) authors.
     */
    public function authorInitials(): string
    {
        return $this->user?->initials() ?? '🕊️';
    }
}
