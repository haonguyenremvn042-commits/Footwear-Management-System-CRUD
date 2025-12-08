<?php

namespace App\Services\ProductCategories;

use App\Repositories\Interfaces\ProductCategoryRepositoryInterface;
use App\Services\ProductCategories\ProductCategoryServiceInterface;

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
     * @return mixed
     */
    public function getAll()
    {
        return $this->repository->getAll();
    }

    /**
     * Paginate product categories with optional filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return mixed
     */
    public function paginate(array $filters = [], int $perPage = 10)
    {
        return $this->repository->paginate($filters, $perPage);
    }

    /**
     * Find a specific product category by ID.
     *
     * @param int|string $id
     * @return mixed
     */
    public function find(int|string $id)
    {
        return $this->repository->findById($id);
    }

    /**
     * Create a new product category.
     *
     * @param array $data
     * @return mixed
     */
    public function store(array $data)
    {
        return $this->repository->create($data);
    }

    /**
     * Update an existing product category by ID.
     *
     * @param int|string $id
     * @param array $data
     * @return mixed
     */
    public function update(int|string $id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    /**
     * Delete a product category by ID.
     *
     * @param int|string $id
     * @return bool
     */
    public function delete(int|string $id): bool
    {
        return $this->repository->delete($id);
    }
}
