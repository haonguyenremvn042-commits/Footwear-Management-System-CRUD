<?php

namespace App\Services\Product;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Product;

/**
 * Interface ProductServiceInterface
 *
 * Defines the contract for product-related business logic.
 */
interface ProductServiceInterface
{
    /**
     * Retrieve a paginated list of products with optional search.
     *
     * @param string|null $search Keyword filter.
     * @param int $perPage Number of items per page.
     * @return LengthAwarePaginator
     */
    public function getAllProducts(?string $search = null, int $perPage = 10, ?array $filters = null): LengthAwarePaginator;

    /**
     * Retrieve a single product by its ID.
     *
     * @param int $id Product ID.
     * @return Product
     */
    public function getProductById(int $id): ?Product;

    /**
     * Create a new product record.
     *
     * @param array $data Product data.
     * @return Product
     */
    public function createProduct(array $data): Product;

    /**
     * Update an existing product by ID.
     *
     * @param int $id Product ID.
     * @param array $data Updated product fields.
     * @return Product|null
     */
    public function updateProduct(int $id, array $data): ?Product;

    /**
     * Delete a product by its ID.
     *
     * @param int $id Product ID.
     * @return bool
     */
    public function deleteProduct(int $id): bool;

    /**
     * Retrieve form-related data such as categories and brands.
     *
     * @param int|null $id Optional product id to include product data
     * @return array
     */
    public function getFormData(?int $id = null): array;
}
