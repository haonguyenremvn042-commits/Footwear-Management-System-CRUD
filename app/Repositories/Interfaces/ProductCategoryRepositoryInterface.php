<?php

namespace App\Repositories\Interfaces;

use App\Models\ProductCategory;

interface ProductCategoryRepositoryInterface
{
    /**
     * Get all product categories.
     *
     * @return mixed A collection of all product categories
     */
    public function getAll();

    /**
     * Paginate product categories with optional filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(array $filters = [], int $perPage = 10);

    /**
     * Find a product category by its ID.
     *
     * @param int|string $id Category ID
     * @return ProductCategory|null Returns null if not found
     */
    public function findById(int|string $id): ?ProductCategory;

    /**
     * Create a new product category.
     *
     * @param array $data Category data
     * @return ProductCategory Newly created category instance
     */
    public function create(array $data): ProductCategory;

    /**
     * Update an existing product category.
     *
     * @param int|string $id Category ID
     * @param array $data Updated category data
     * @return ProductCategory|null Returns null if category not found
     */
    public function update(int|string $id, array $data): ?ProductCategory;

    /**
     * Delete a product category by ID.
     *
     * @param int|string $id Category ID
     * @return bool True if deleted successfully, false otherwise
     */
    public function delete(int|string $id): bool;
}
