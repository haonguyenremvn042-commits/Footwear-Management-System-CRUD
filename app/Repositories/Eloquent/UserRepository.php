<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserRepository implements UserRepositoryInterface
{
    public function getAll($search = null): LengthAwarePaginator
    {
        $query = User::query();
        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }
        return $query->paginate(10);
    }

    public function findById(int|string $id): ?User
    {
        return User::find($id);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(int|string $id, array $data): ?User
    {
        $user = $this->findById($id);
        if (! $user) return null;
        $user->update($data);
        return $user;
    }

    public function delete(int|string $id): bool
    {
        $user = $this->findById($id);
        return $user ? $user->delete() : false;
    }

    public function findByEmail(string $email)
    {
        return User::where('email', $email)->first();
    }

    public function findActiveByEmail(string $email)
    {
        return User::where('email', $email)->where('status', 'active')->first();
    }
}
