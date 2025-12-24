<?php

namespace App\Repositories\Eloquent;

use App\Models\ProductCategory;
use App\Repositories\Interfaces\ProductCategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductCategoryRepository implements ProductCategoryRepositoryInterface
{
    /**
     * Retrieve all product categories.
     *
     * This method fetches all product categories without pagination.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll(): Collection
    {
        return ProductCategory::all();
    }

    /**
     * Paginate product categories, supporting a simple search filter.
     *
     * @param array $filters
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = ProductCategory::query();

        if (!empty($filters['search'])) {
            $searchTerm = $filters['search'];
            $query->where('category_name', 'like', "%{$searchTerm}%");
        }

        // Order by the model's primary key name (may not be `id`) to avoid SQL errors
        $productCategoryModel = new ProductCategory();

        return $query->orderBy($productCategoryModel->getKeyName(), 'desc')->paginate($perPage)->withQueryString();
    }

    /**
     * Find a product category by its ID.
     *
     * Returns the category model if found, otherwise null.
     *
     * @param int|string $categoryId
     * @return ProductCategory|null
     */
    public function findById(int|string $categoryId): ?ProductCategory
    {
        return ProductCategory::find($categoryId);
    }

    /**
     * Create a new product category.
     *
     * Accepts an array of attributes and returns the created model instance.
     *
     * @param array $categoryData
     * @return ProductCategory
     */
    public function create(array $categoryData): ProductCategory
    {
        return ProductCategory::create($categoryData);
    }

    /**
     * Update an existing product category.
     *
     * Finds the category by ID and updates its attributes.
     * Returns null if no category is found.
     *
     * @param int|string $categoryId
     * @param array $categoryData
     * @return ProductCategory|null
     */
    public function update(int|string $categoryId, array $categoryData): ?ProductCategory
    {
        $foundCategory = ProductCategory::find($categoryId);

        if (!$foundCategory) {
            return null;
        }

        $foundCategory->update($categoryData);

        return $foundCategory;
    }

    /**
     * Delete a product category by ID.
     *
     * Returns true if deletion is successful, otherwise false.
     *
     * @param int|string $categoryId
     * @return bool
     */
    public function delete(int|string $categoryId): bool
    {
        $foundCategory = ProductCategory::find($categoryId);

        if (!$foundCategory) {
            return false;
        }

        return (bool) $foundCategory->delete();
    }
}
