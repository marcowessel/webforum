<?php

namespace App\Enums;

/**
 * Semantic color tokens stored on `categories.color` for discussion tables ("Plaudertische").
 *
 * Maps each persisted token to explicit literal Tailwind utility classes so Tailwind CSS v4
 * static source scanning never purges theme styles at build time.
 */
enum CategoryColor: string
{
    case Amber = 'amber';
    case Terracotta = 'terracotta';
    case Sage = 'sage';
    case Plum = 'plum';
    case Navy = 'navy';
    case Teal = 'teal';

    /** @return array{cloth: string, stats: string, iconBox: string} */
    public function theme(): array
    {
        return match ($this) {
            self::Terracotta => [
                'cloth' => 'bg-terracotta text-parchment',
                'stats' => 'bg-terracottadark',
                'iconBox' => 'bg-parchment text-terracottadark border-terracottadark',
            ],
            self::Sage => [
                'cloth' => 'bg-sage text-parchment',
                'stats' => 'bg-sagedark',
                'iconBox' => 'bg-parchment text-sagedark border-sagedark',
            ],
            self::Plum => [
                'cloth' => 'bg-plum text-parchment',
                'stats' => 'bg-plumdark',
                'iconBox' => 'bg-parchment text-plum border-plumdark',
            ],
            self::Navy => [
                'cloth' => 'bg-navy text-parchment',
                'stats' => 'bg-navydark',
                'iconBox' => 'bg-parchment text-navy border-navydark',
            ],
            self::Teal => [
                'cloth' => 'bg-teal text-parchment',
                'stats' => 'bg-tealdark',
                'iconBox' => 'bg-parchment text-teal border-tealdark',
            ],
            self::Amber => [
                'cloth' => 'bg-amberwarm text-parchment',
                'stats' => 'bg-amberdark',
                'iconBox' => 'bg-parchment text-amberdark border-amberdark',
            ],
        };
    }
}
