<?php

namespace App\Repositories\Eloquent;

use App\Models\Customer;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerRepository implements CustomerRepositoryInterface
{
    protected Customer $model;

    public function __construct(Customer $model)
    {
        $this->model = $model;
    }

    public function getAll(?string $search = null, int $perPage = 10): LengthAwarePaginator
    {
        return $this->model
            ->when($search, function ($query) use ($search) {
                $query->where('customer_name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->orderBy('customer_id', 'DESC')
            ->paginate($perPage);
    }

    public function findById(int|string $id): ?Customer
    {
        return $this->model->find($id);
    }

    public function create(array $data): Customer
    {
        return $this->model->create($data);
    }

    public function update(int|string $id, array $data): ?Customer
    {
        $customer = $this->model->find($id);

        if (!$customer) {
            return null;
        }

        $customer->update($data);

        return $customer;
    }

    public function delete(int|string $id): bool
    {
        $customer = $this->model->find($id);

        if (!$customer) {
            return false;
        }

        return (bool) $customer->delete();
    }
}
