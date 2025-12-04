<?php

namespace App\Repositories\Eloquent;

use App\Models\ProductCategory;
use App\Repositories\Interfaces\ProductCategoryRepositoryInterface;

class ProductCategoryRepository implements ProductCategoryRepositoryInterface
{
    public function getAll()
    {
        return ProductCategory::all();
    }

    public function findById(int|string $id): ?ProductCategory
    {
        return ProductCategory::find($id);
    }

    public function create(array $attributes): ProductCategory
    {
        return ProductCategory::create($attributes);
    }

    public function update(int|string $id, array $attributes): ?ProductCategory
    {
        $category = ProductCategory::find($id);

        if (!$category) {
            return null;
        }

        $category->update($attributes);
        return $category;
    }

    public function delete(int|string $id): bool
    {
        $category = ProductCategory::find($id);

        if (!$category) {
            return false;
        }

        return (bool) $category->delete();
    }
}
