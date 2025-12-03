<?php

namespace App\Services\User;

use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserService implements UserServiceInterface
{
    protected $repository;

    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAll($search = null)
    {
        return $this->repository->getAll($search);
    }

    public function create(array $data)
    {
        if (!empty($data['password'])) {
            // giữ nguyên hash từ service
        } else {
            unset($data['password']);
        }

    }

    public function update($id, array $data)
    {
        if(isset($data['password']) && $data['password']){
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $this->repository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }

    public function findById($id)
    {
        return $this->repository->findById($id);
    }
}
