<?php

namespace App\Support;

/**
 * Static lookup table mapping category color keys to Tailwind utility classes.
 *
 * Uses explicit literal class strings because Tailwind CSS v4 scans source files
 * statically and would purge dynamically concatenated class names at build time.
 */
class TableTheme
{
    /** @return array{cloth: string, stats: string, iconBox: string} */
    public static function forColor(string $color): array
    {
        return match ($color) {
            'terracotta' => [
                'cloth' => 'bg-terracotta text-parchment',
                'stats' => 'bg-terracottadark',
                'iconBox' => 'bg-parchment text-terracottadark border-terracottadark',
            ],
            'sage' => [
                'cloth' => 'bg-sage text-parchment',
                'stats' => 'bg-sagedark',
                'iconBox' => 'bg-parchment text-sagedark border-sagedark',
            ],
            'plum' => [
                'cloth' => 'bg-plum text-parchment',
                'stats' => 'bg-plumdark',
                'iconBox' => 'bg-parchment text-plum border-plumdark',
            ],
            'navy' => [
                'cloth' => 'bg-navy text-parchment',
                'stats' => 'bg-navydark',
                'iconBox' => 'bg-parchment text-navy border-navydark',
            ],
            'teal' => [
                'cloth' => 'bg-teal text-parchment',
                'stats' => 'bg-tealdark',
                'iconBox' => 'bg-parchment text-teal border-tealdark',
            ],
            default => [
                'cloth' => 'bg-amberwarm text-parchment',
                'stats' => 'bg-amberdark',
                'iconBox' => 'bg-parchment text-amberdark border-amberdark',
            ],
        };
    }
}
