<?php

namespace App\Services\Customer;

use App\Models\Customer;
use Illuminate\Pagination\LengthAwarePaginator;

interface CustomerServiceInterface
{
    public function getAll(?string $search = null, int $perPage = 10): LengthAwarePaginator;

    public function findById(int|string $id): ?Customer;

    public function create(array $data): Customer;

    public function update(int|string $id, array $data): ?Customer;

    public function delete(int|string $id): bool;
}
