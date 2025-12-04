<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function getAll($search = null): LengthAwarePaginator;

    public function findById(int|string $id): ?User;

    public function create(array $data): User;

    public function update(int|string $id, array $data): ?User;

    public function delete(int|string $id): bool;

    public function findByEmail(string $email);
    
    public function findActiveByEmail(string $email);
}
