<?php

namespace App\Repositories\Interfaces;

use App\Models\Brand;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BrandRepositoryInterface
{
    public function getAll(): LengthAwarePaginator;

    public function findById(int|string $id): ?Brand;

    public function create(array $data): Brand;

    public function update(int|string $id, array $data): ?Brand;

    public function delete(int|string $id): bool;
}
