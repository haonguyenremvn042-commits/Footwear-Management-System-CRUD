<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

/**
 * Class UserService
 *
 * Handles all business logic related to User management.
 */
class UserService implements UserServiceInterface
{
    /**
     * The user repository instance.
     *
     * @var UserRepositoryInterface
     */
    protected UserRepositoryInterface $repository;

    /**
     * UserService constructor.
     *
     * @param UserRepositoryInterface $repository  The repository used for data operations.
     */
    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Retrieve all users with optional search.
     *
     * @param string|null $search  Optional search keyword.
     * @return LengthAwarePaginator
     */
    public function getAll(?string $search = null, ?string $role = null): LengthAwarePaginator
    {
        return $this->repository->getAll($search, $role);
    }

    /**
     * Create a new user with optional password hashing.
     *
     * @param array $data  User data to be stored.
     * @return User
     */
    public function create(array $data): User
    {
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $this->repository->create($data);
    }

    /**
     * Update an existing user with optional password hashing.
     *
     * @param int|string $id   The ID of the user to update.
     * @param array $data      Updated user data.
     * @return User|null
     */
    public function update(int|string $id, array $data): ?User
    {
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $this->repository->update($id, $data);
    }

    /**
     * Delete a user by ID.
     *
     * @param int|string $id  The ID of the user to delete.
     * @return bool
     */
    public function delete(int|string $id): bool
    {
        return $this->repository->delete($id);
    }

    /**
     * Find a user by ID.
     *
     * @param int|string $id  The ID of the user.
     * @return User|null
     */
    public function findById(int|string $id): ?User
    {
        return $this->repository->findById($id);
    }
}
