<?php

namespace App\Services\ProductCategories;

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
    public function getAll();

    /**
     * Paginate product categories with optional filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return mixed
     */
    public function paginate(array $filters = [], int $perPage = 10);

    /**
     * Create a new product category.
     *
     * @param array $data  The data used to create the category.
     * @return mixed
     */
    public function store(array $data);

    /**
     * Find a product category by its ID.
     *
     * @param int|string $id  The category ID.
     * @return mixed
     */
    public function find(int|string $id);

    /**
     * Update a product category by its ID.
     *
     * @param int|string $id   The category ID.
     * @param array $data      The data to update.
     * @return mixed
     */
    public function update(int|string $id, array $data);

    /**
     * Delete a product category by its ID.
     *
     * @param string|int $id  The category ID.
     * @return bool
     */
    public function delete(string|int $id): bool;
}
