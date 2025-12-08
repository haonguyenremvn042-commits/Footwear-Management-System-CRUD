<?php

namespace App\Repositories\Eloquent;

use App\Models\ProductCategory;
use App\Repositories\Interfaces\ProductCategoryRepositoryInterface;

class ProductCategoryRepository implements ProductCategoryRepositoryInterface
{
    /**
     * Retrieve all product categories.
     *
     * This method fetches all product categories without pagination.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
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
    public function paginate(array $filters = [], int $perPage = 10)
    {
        $query = ProductCategory::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where('category_name', 'like', "%{$search}%");
        }

        // Order by the model's primary key name (may not be `id`) to avoid SQL errors
        $model = new ProductCategory();
        return $query->orderBy($model->getKeyName(), 'desc')->paginate($perPage)->withQueryString();
    }

    /**
     * Find a product category by its ID.
     *
     * Returns the category model if found, otherwise null.
     *
     * @param int|string $id
     * @return ProductCategory|null
     */
    public function findById(int|string $id): ?ProductCategory
    {
        return ProductCategory::find($id);
    }

    /**
     * Create a new product category.
     *
     * Accepts an array of attributes and returns the created model instance.
     *
     * @param array $attributes
     * @return ProductCategory
     */
    public function create(array $attributes): ProductCategory
    {
        return ProductCategory::create($attributes);
    }

    /**
     * Update an existing product category.
     *
     * Finds the category by ID and updates its attributes.
     * Returns null if no category is found.
     *
     * @param int|string $id
     * @param array      $attributes
     * @return ProductCategory|null
     */
    public function update(int|string $id, array $attributes): ?ProductCategory
    {
        $category = ProductCategory::find($id);

        if (!$category) {
            return null;
        }

        $category->update($attributes);
        return $category;
    }

    /**
     * Delete a product category by ID.
     *
     * Returns true if deletion is successful, otherwise false.
     *
     * @param int|string $id
     * @return bool
     */
    public function delete(int|string $id): bool
    {
        $category = ProductCategory::find($id);

        if (!$category) {
            return false;
        }

        return (bool) $category->delete();
    }
}
