<?php

namespace Database\Factories;

use App\Enums\CategoryColor;
use App\Enums\CategoryIcon;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'tag' => 'Gemütlicher Tisch',
            'color' => fake()->randomElement(CategoryColor::cases()),
            'icon' => CategoryIcon::Coffee,
            'description' => fake()->sentence(12),
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }
}
