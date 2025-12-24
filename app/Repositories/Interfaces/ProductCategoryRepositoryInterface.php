<?php

namespace App\Repositories\Interfaces;

use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductCategoryRepositoryInterface
{
    /**
     * Get all product categories.
     *
     * @return \Illuminate\Database\Eloquent\Collection A collection of all product categories
     */
    public function getAll(): Collection;

    /**
     * Paginate product categories with optional filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(array $filters = [], int $perPage = 10):LengthAwarePaginator;

    /**
     * Find a product category by its ID.
     *
     * @param int|string $categoryId The product category ID
     * @return ProductCategory|null Returns null if not found
     */
    public function findById(int|string $categoryId): ?ProductCategory;

    /**
     * Create a new product category.
     *
     * @param array $categoryData Product category data
     * @return ProductCategory Newly created category instance
     */
    public function create(array $categoryData): ProductCategory;

    /**
     * Update an existing product category.
     *
     * @param int|string $categoryId The product category ID
     * @param array $categoryData Updated product category data
     * @return ProductCategory|null Returns null if category not found
     */
    public function update(int|string $categoryId, array $categoryData): ?ProductCategory;

    /**
     * Delete a product category by ID.
     *
     * @param int|string $categoryId The product category ID
     * @return bool True if deleted successfully, false otherwise
     */
    public function delete(int|string $categoryId): bool;
}
