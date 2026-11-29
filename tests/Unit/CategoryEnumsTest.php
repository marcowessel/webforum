<?php

use App\Enums\CategoryColor;
use App\Enums\CategoryIcon;
use App\Models\Category;

it('provides complete Tailwind theme tokens for every CategoryColor case', function (CategoryColor $color): void {
    $theme = $color->theme();

    expect($theme)->toHaveKeys(['cloth', 'stats', 'iconBox'])
        ->and($theme['cloth'])->not->toBeEmpty()
        ->and($theme['stats'])->not->toBeEmpty()
        ->and($theme['iconBox'])->not->toBeEmpty();
})->with(CategoryColor::cases());

it('casts category color and icon attributes to backed enums and falls back to amber theme when unset', function (): void {
    $category = new Category([
        'color' => 'sage',
        'icon' => 'teapot',
    ]);

    $uninitializedCategory = new Category;

    expect($category->color)->toBe(CategoryColor::Sage)
        ->and($category->icon)->toBe(CategoryIcon::Teapot)
        ->and($category->theme())->toBe(CategoryColor::Sage->theme())
        ->and($uninitializedCategory->theme())->toBe(CategoryColor::Amber->theme());
});
