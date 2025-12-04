<?php

namespace App\Services\ProductCategories;

use App\Repositories\Interfaces\ProductCategoryRepositoryInterface;
use App\Services\ProductCategories\ProductCategoryServiceInterface;

class ProductCategoryService implements ProductCategoryServiceInterface
{
    protected ProductCategoryRepositoryInterface $repository;

    public function __construct(ProductCategoryRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function find(int|string $id)
    {
        return $this->repository->findById($id);
    }

    public function store(array $data)
    {
        return $this->repository->create($data);
    }

    public function update(int|string $id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int|string $id): bool
    {
        return $this->repository->delete($id);
    }
}
