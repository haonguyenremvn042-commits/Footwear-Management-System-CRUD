<?php

namespace App\Services\ProductCategories;

interface ProductCategoryServiceInterface
{
    /**
     * Get all product categories.
     */
    public function getAll();

    /**
     * Store a new product category.
     */
    public function store(array $data);

    /**
     * Find a category by ID.
     */
    public function find(int|string $id);

    /**
     * Update a category by ID.
     */
    public function update(int|string $id, array $data);

    /**
     * Delete a category by ID.
     */
    public function delete(string $id): bool;
}
