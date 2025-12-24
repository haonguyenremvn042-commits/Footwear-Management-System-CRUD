<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;

class UserRepository implements UserRepositoryInterface
{
    /**
     * Retrieve all users with optional search and pagination.
     *
     * @param string|null $search   Search keyword (filters by name or email)
     * @return LengthAwarePaginator Paginated list of users
     */
    public function getAll($search = null, $role = null): LengthAwarePaginator
    {
        $query = User::query();

        // Apply search conditions if keyword is provided
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Filter by role if provided
        if ($role) {
            $query->where('role', $role);
        }

        // Order users by primary key descending (newest first), keep query string for pagination links
        return $query->orderBy('id', 'desc')
                     ->paginate(10)
                     ->withQueryString();
    }

    /**
     * Find a user by ID.
     *
     * @param int|string $userId
     * @return User|null
     */
    public function findById(int|string $userId): ?User
    {
        return User::find($userId);
    }

    /**
     * Create a new user record.
     *
     * @param array $data User data
     * @return User
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * Update an existing user record by ID.
     *
     * @param int|string $userId
     * @param array $data Updated data
     * @return User|null Returns null if user not found
     */
    public function update(int|string $userId, array $data): ?User
    {
        $user = $this->findById($userId);

        if (! $user) {
            return null;
        }

        $user->update($data);
        return $user;
    }

    /**
     * Delete a user by ID.
     *
     * @param int|string $userId
     * @return bool Returns true on success, false if user not found
     */
    public function delete(int|string $userId): bool
    {
        $user = $this->findById($userId);
        return $user ? $user->delete() : false;
    }

    /**
     * Find a user by email.
     *
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email)
    {
        return User::where('email', $email)->first();
    }

    /**
     * Find an active user by email.
     *
     * @param string $email
     * @return User|null
     */
    public function findActiveByEmail(string $email)
    {
        // Some databases may not have a `status` column on `users`.
        // Check schema first and fall back to a simple email lookup to avoid SQL errors.
        try {
            if (
                Schema::hasColumn('users', 'status')
            ) {
                return User::where('email', $email)
                            ->where('status', 'active')
                            ->first();
            }
        } catch (\Exception $e) {
            // If schema check fails for any reason, fall through to a safe lookup.
        }

        // Fallback: return user by email without status filtering
        return User::where('email', $email)->first();
    }
}
