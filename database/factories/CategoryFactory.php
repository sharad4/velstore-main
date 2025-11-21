<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(asText: true);

        return [
            'slug' => Str::slug($name) . '-' . Str::random(5),
            'parent_category_id' => null, // default: root category
            'status' => $this->faker->boolean(90), // 90% active
        ];
    }

    /**
     * Define the model's state for subcategories.
     */
    public function child(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'parent_category_id' => Category::inRandomOrder()->first()?->id ?? null
            ];
        });
    }
}
