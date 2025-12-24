<?php

namespace App\Repositories\Interfaces;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProductRepositoryInterface
{
    /**
     * Get a list of products with optional search and pagination.
     *
     * @param string|null $search Search keyword for product name or SKU
     * @param int $perPage Number of items per page
     * @return LengthAwarePaginator Paginated list of products
     */
    public function getAll(?string $search = null, int $perPage = 10, ?array $filters = null): LengthAwarePaginator;

    /**
     * Find a product by its ID.
     *
     * @param int $id Product ID
     * @return Product|null Returns null if no product is found
     */
    public function findById(int $id): ?Product;

    /**
     * Create a new product record.
     *
     * @param array $data Product data
     * @return Product Newly created product instance
     */
    public function create(array $data): Product;

    /**
     * Update an existing product by ID.
     *
     * @param int $id Product ID
     * @param array $data Updated product data
     * @return Product|null Returns null if product does not exist
     */
    public function update(int $id, array $data): ?Product;

    /**
     * Delete a product by its ID.
     *
     * @param int $id Product ID
     * @return bool True if deleted successfully, false otherwise
     */
    public function delete(int $id): bool;

    /**
     * Retrieve all product categories.
     *
     * Returns a collection of all categories with only essential fields
     * for use in forms or dropdown lists.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getCategories(): Collection;

    /**
     * Retrieve all product brands.
     *
     * Returns a collection of all brands typically used for populating
     * brand selectors in product forms.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getBrands(): Collection;

    /**
     * Retrieve all available product sizes.
     *
     * Returns a collection of all sizes ordered by size value.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAllSizes();
}
