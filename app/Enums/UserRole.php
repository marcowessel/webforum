<?php

namespace App\Enums;

/**
 * Three-tier RBAC roles stored as lowercase strings on `users.role`.
 *
 * Moderators ("Gute Seele") and Admins share content-moderation privileges via
 * `isStaff()` while preserving role separation for future administrative controls.
 */
enum UserRole: string
{
    case User = 'user';
    case Moderator = 'moderator';
    case Admin = 'admin';

    public function isStaff(): bool
    {
        return match ($this) {
            self::Moderator, self::Admin => true,
            self::User => false,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::User => 'Stübchen-Mitglied',
            self::Moderator => 'Gute Seele des Stübchens',
            self::Admin => 'Stübchen-Verwaltung',
        };
    }
}
