<?php

namespace App\Services\ProductCategories;

use App\Repositories\Interfaces\ProductCategoryRepositoryInterface;
use App\Services\ProductCategories\ProductCategoryServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\ProductCategory;
/**
 * Class ProductCategoryService
 *
 * Handles business logic related to product categories.
 */
class ProductCategoryService implements ProductCategoryServiceInterface
{
    protected ProductCategoryRepositoryInterface $repository;

    /**
     * ProductCategoryService constructor.
     *
     * @param ProductCategoryRepositoryInterface $repository
     */
    public function __construct(ProductCategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Retrieve all product categories.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }

    /**
     * Paginate product categories with optional filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

    /**
     * Find a specific product category by ID.
     *
     * @param int|string $categoryId
     * @return \App\Models\ProductCategory|null
     */
    public function find(int|string $categoryId): ?ProductCategory
    {
        return $this->repository->findById($categoryId);
    }

    /**
     * Create a new product category.
     *
     * @param array $categoryData
     * @return \App\Models\ProductCategory
     */
    public function store(array $categoryData): ?ProductCategory
    {
        return $this->repository->create($categoryData);
    }

    /**
     * Update an existing product category by ID.
     *
     * @param int|string $categoryId
     * @param array $categoryData
     * @return \App\Models\ProductCategory|null
     */
    public function update(int|string $categoryId, array $categoryData): ?ProductCategory
    {
        return $this->repository->update($categoryId, $categoryData);
    }

    /**
     * Delete a product category by ID.
     *
     * @param int|string $categoryId
     * @return bool
     */
    public function delete(int|string $categoryId): bool
    {
        return $this->repository->delete($categoryId);
    }
}
