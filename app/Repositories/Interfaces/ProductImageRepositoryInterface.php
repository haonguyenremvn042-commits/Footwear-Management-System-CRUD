<?php

namespace App\Repositories\Interfaces;

use App\Models\ProductImage;

interface ProductImageRepositoryInterface
{
    /**
     * Create a new product image record.
     *
     * @param array $data Key-value pairs of image attributes.
     * @return ProductImage Newly created product image instance.
     */
    public function create(array $data): ProductImage;

    /**
     * Retrieve all images belonging to a specific product.
     *
     * @param int $productId Product ID.
     * @return \Illuminate\Support\Collection List of images.
     */
    public function getByProductId(int $productId);

    /**
     * Delete a product image by its ID.
     *
     * @param int $id Image ID.
     * @return bool True on success, false otherwise.
     */
    public function delete(int $id): bool;

    /**
     * Delete all images belonging to a product.
     *
     * @param int $productId Product ID.
     * @return int Number of deleted records.
     */
    public function deleteByProductId(int $productId): int;
}
