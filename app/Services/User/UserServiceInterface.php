<?php

namespace App\Services\User;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserServiceInterface
{
    public function getAll(?string $search = null): LengthAwarePaginator;

    public function findById(int|string $id): ?User;

    public function create(array $data): User;

    public function update(int|string $id, array $data): ?User;

    public function delete(int|string $id): bool;
}
