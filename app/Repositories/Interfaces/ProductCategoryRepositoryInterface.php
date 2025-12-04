<?php

namespace App\Repositories\Interfaces;

use App\Models\ProductCategory;

interface ProductCategoryRepositoryInterface
{
    public function getAll();

    public function findById(int|string $id): ?ProductCategory;

    public function create(array $data): ProductCategory;

    public function update(int|string $id, array $data): ?ProductCategory;

    public function delete(int|string $id): bool;
}
