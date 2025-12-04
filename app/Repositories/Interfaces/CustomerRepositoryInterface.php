<?php

namespace App\Repositories\Interfaces;

use App\Models\Customer;
use Illuminate\Pagination\LengthAwarePaginator;

interface CustomerRepositoryInterface
{
    public function getAll(?string $search = null, int $perPage = 10): LengthAwarePaginator;

    public function findById(int|string $id): ?Customer;

    public function create(array $data): Customer;

    public function update(int|string $id, array $data): ?Customer;

    public function delete(int|string $id): bool;
}
