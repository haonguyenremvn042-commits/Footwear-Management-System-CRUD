<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories.Factory<\App\Models\ProductImage>
 */
class ProductImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $productId = Product::inRandomOrder()->value('product_id')
            ?? Product::factory()->create()->product_id;

        return [
            'product_id' => $productId,
            'image_path' => 'products/demo-' . Str::random(10) . '.jpg',
            'is_main'    => 0,
        ];
    }
}
