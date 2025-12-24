<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories.Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categoryId = ProductCategory::inRandomOrder()->value('category_id')
            ?? ProductCategory::factory()->create()->category_id;

        $brandId = Brand::inRandomOrder()->value('brand_id')
            ?? Brand::factory()->create()->brand_id;

        $baseName = ucfirst($this->faker->unique()->words(3, true));

        return [
            'product_name' => $baseName,
            'sku'          => strtoupper(Str::slug($baseName, '-')) . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'category_id'  => $categoryId,
            'brand_id'     => $brandId,
            'stock'        => $this->faker->numberBetween(10, 200),
            'price'        => $this->faker->randomFloat(2, 100, 1500),
            'import_price' => $this->faker->randomFloat(2, 50, 800),
            'color'        => $this->faker->safeColorName(),
            'size'         => null,
            'description'  => $this->faker->sentence(12),
        ];
    }
}
