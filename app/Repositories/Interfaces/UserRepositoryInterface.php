<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    /**
     * Get a paginated list of users with optional search filter.
     *
     * @param string|null $search Keyword to search by name or email
     * @return LengthAwarePaginator Paginated list of users
     */
    public function getAll($search = null, $role = null): LengthAwarePaginator;

    /**
     * Find a user by ID.
     *
     * @param int|string $id User ID
     * @return User|null Returns null if the user does not exist
     */
    public function findById(int|string $userId): ?User;

    /**
     * Create a new user record.
     *
     * @param array $data User data
     * @return User Newly created user instance
     */
    public function create(array $data): User;

    /**
     * Update an existing user by ID.
     *
     * @param int|string $id User ID
     * @param array $data Updated user data
     * @return User|null Returns null if the user does not exist
     */
    public function update(int|string $userId, array $data): ?User;

    /**
     * Delete a user by ID.
     *
     * @param int|string $userId  User ID
     * @return bool True if the record was deleted successfully, otherwise false
     */
    public function delete(int|string $userId): bool;

    /**
     * Find a user by email address.
     *
     * @param string $email User email
     * @return User|null Returns null if no user is found
     */
    public function findByEmail(string $email);

    /**
     * Find an active user by email address.
     *
     * @param string $email User email
     * @return User|null Returns null if user not found or not active
     */
    public function findActiveByEmail(string $email);
}
