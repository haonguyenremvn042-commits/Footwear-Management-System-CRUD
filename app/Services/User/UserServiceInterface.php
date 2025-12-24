<?php

namespace App\Services\User;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Interface UserServiceInterface
 *
 * Defines all service-level operations related to user management.
 */
interface UserServiceInterface
{
    /**
     * Retrieve all users with optional search filter.
     *
     * @param string|null $search  Optional search keyword.
     * @return LengthAwarePaginator
     */
    public function getAll(?string $search = null, ?string $role = null): LengthAwarePaginator;

    /**
     * Find a user by their ID.
     *
     * @param int|string $userId  The user ID.
     * @return User|null
     */
    public function findById(int|string $userId): ?User;

    /**
     * Create a new user.
     *
     * @param array $data  User data to be created.
     * @return User
     */
    public function create(array $data): User;

    /**
     * Update an existing user.
     *
     * @param int|string $userId  The user ID.
     * @param array $data      Updated user data.
     * @return User|null
     */
    public function update(int|string $userId, array $data): ?User;

    /**
     * Delete a user by ID.
     *
     * @param int|string $userId  The user ID.
     * @return bool
     */
    public function delete(int|string $userId): bool;
}
