<?php

namespace App\Services\Customer;

use App\Models\Customer;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerService implements CustomerServiceInterface
{
    protected CustomerRepositoryInterface $repository;

    public function __construct(CustomerRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(?string $search = null, int $perPage = 10): LengthAwarePaginator
    {
        return $this->repository->getAll($search, $perPage);
    }

    public function findById(int|string $id): ?Customer
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Customer
    {
        return $this->repository->create($data);
    }

    public function update(int|string $id, array $data): ?Customer
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int|string $id): bool
    {
        return $this->repository->delete($id);
    }
}
