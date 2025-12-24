<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Size;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure supporting data exists
        if (Size::count() === 0) {
            $this->call(SizeSeeder::class);
        }

        // Create products
        Product::factory()
            ->count(20)
            ->create()
            ->each(function (Product $product) {
                // Attach random sizes
                $sizeIds = Size::inRandomOrder()
                    ->take(rand(2, 4))
                    ->pluck('size_id')
                    ->all();
                $product->sizes()->sync($sizeIds);

                // Add main image + a second gallery image
                ProductImage::factory()->create([
                    'product_id' => $product->product_id,
                    'is_main'    => 1,
                ]);

                ProductImage::factory()->create([
                    'product_id' => $product->product_id,
                    'is_main'    => 0,
                ]);
            });
    }
}
