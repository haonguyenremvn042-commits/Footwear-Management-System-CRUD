<?php

namespace App\Services\ProductCategories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\ProductCategory;

/**
 * Interface ProductCategoryServiceInterface
 *
 * Defines the service operations for managing product categories.
 */
interface ProductCategoryServiceInterface
{
    /**
     * Retrieve all product categories.
     *
     * @return mixed
     */
    public function getAll():Collection;

    /**
     * Paginate product categories with optional filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator;

    /**
     * Create a new product category.
     *
     * @param array $data  The data used to create the category.
     * @return mixed
     */
    public function store(array $categoryData): ?ProductCategory;

    /**
     * Find a product category by its ID.
     *
     * @param int|string $id  The category ID.
     * @return mixed
     */
    public function find(int|string $categoryId): ?ProductCategory;

    /**
     * Update a product category by its ID.
     *
     * @param int|string $id   The category ID.
     * @param array $data      The data to update.
     * @return mixed
     */
    public function update(int|string $categoryId, array $categoryData): ?ProductCategory;

    /**
     * Delete a product category by its ID.
     *
     * @param string|int $id  The category ID.
     * @return bool
     */
    public function delete(int|string $categoryId): bool;
}
