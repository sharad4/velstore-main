<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\Brand>
 */
class BrandFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->company();
        return [
            'slug' => Str::slug($name) . '-' . Str::random(5),
            'logo_url' => $this->faker->optional()->imageUrl(300, 300, 'brand', true),
            'status' => $this->faker->randomElement(['active', 'inactive', 'discontinued']),
        ];
    }
}
