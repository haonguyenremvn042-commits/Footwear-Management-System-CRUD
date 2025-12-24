<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Interfaces\ProductImageRepositoryInterface;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;

class ProductImageRepository implements ProductImageRepositoryInterface
{
    /**
     * Create a new product image record.
     *
     * @param array $data Key-value pairs of image attributes.
     * @return ProductImage Newly created product image instance.
     */
    public function create(array $data): ProductImage
    {
        return ProductImage::create($data);
    }

    /**
     * Retrieve all images associated with a given product.
     *
     * @param int $productId Product ID.
     * @return \Illuminate\Support\Collection Collection of product images.
     */
    public function getByProductId(int $productId)
    {
        return ProductImage::where('product_id', $productId)->get();
    }

    /**
     * Delete a product image by ID and remove the file from storage.
     *
     * @param int $id Image ID.
     * @return bool True if deleted, false if not found.
     */
    public function delete(int $id): bool
    {
        $image = ProductImage::find($id);

        if (!$image) {
            return false;
        }

        $wasMain = (int) $image->is_main === 1;
        $productId = $image->product_id;

        // Delete file from storage if exists
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $deleted = $image->delete();

        // If the deleted image was the main image, set another image as main
        if ($deleted && $wasMain) {
            $next = ProductImage::where('product_id', $productId)
                                 ->orderBy('image_id')
                                 ->first();

            if ($next) {
                $next->is_main = 1;
                $next->save();
            }
        }

        return $deleted;
    }

    /**
     * Delete all images of a product, including files on disk.
     *
     * @param int $productId Product ID.
     * @return int Number of deleted image records.
     */
    public function deleteByProductId(int $productId): int
    {
        $images = ProductImage::where('product_id', $productId)->get();

        foreach ($images as $image) {
            if (Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
        }

        return ProductImage::where('product_id', $productId)->delete();
    }
}
