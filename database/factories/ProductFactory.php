<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = \App\Models\Product::class;

    public function definition()
    {
        // Get random existing IDs for foreign keys
        $shopId = \App\Models\Shop::inRandomOrder()->first()?->id ?? 1;
        $vendorId = \App\Models\Vendor::inRandomOrder()->first()?->id ?? 1;
        $categoryId = \App\Models\Category::inRandomOrder()->first()?->id ?? 1;
        $brandId = \App\Models\Brand::inRandomOrder()->first()?->id ?? null;

        $productName = $this->faker->words(2, true);

        return [
            'shop_id' => $shopId,
            'vendor_id' => $vendorId,
            'slug' => Str::slug($productName) . '-' . $this->faker->unique()->numberBetween(100, 999),
            'category_id' => $categoryId,
            'brand_id' => $brandId,
            'product_type' => $this->faker->randomElement(['physical', 'digital', 'service']),
            'status' => $this->faker->randomElement([0, 1]),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
