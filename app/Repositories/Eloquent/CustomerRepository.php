<?php

namespace App\Repositories\Eloquent;

use App\Models\Customer;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerRepository implements CustomerRepositoryInterface
{
    /**
     * The Customer model instance.
     *
     * @var Customer
     */
    protected Customer $model;

    /**
     * CustomerRepository constructor.
     *
     * Injects the Customer model for performing Eloquent operations.
     *
     * @param Customer $model
     */
    public function __construct(Customer $model)
    {
        $this->model = $model;
    }

    /**
     * Get all customers with optional search filtering.
     *
     * This method retrieves a paginated list of customers.
     * If a search term is provided, it matches customer_name or email.
     *
     * @param string|null $search  Optional search keyword.
     * @param int         $perPage Number of results per page.
     *
     * @return LengthAwarePaginator
     */
    public function getAll(?string $search = null, int $perPage = 10, ?string $gender = null): LengthAwarePaginator
    {
        return $this->model
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                });
            })
            ->when($gender, function ($query) use ($gender) {
                // Allow both localized and standard values to work by mapping common Vietnamese terms
                $map = [
                    'nam' => 'male',
                    'nữ' => 'female',
                    'nu' => 'female',
                    'khác' => 'other',
                    'khac' => 'other',
                ];

                $filter = $map[$gender] ?? $gender;
                $query->where('gender', $filter);
            })
            ->orderBy('customer_id', 'DESC')
            ->paginate($perPage);
    }

    /**
     * Find a customer by ID.
     *
     * Returns the customer if found, otherwise null.
     *
     * @param int|string $id
     * @return Customer|null
     */
    public function findById(int|string $id): ?Customer
    {
        return $this->model->find($id);
    }

    /**
     * Create a new customer record.
     *
     * Accepts customer attributes and returns the created customer.
     *
     * @param array $data
     * @return Customer
     */
    public function create(array $data): Customer
    {
        return $this->model->create($data);
    }

    /**
     * Update an existing customer.
     *
     * Finds the customer by ID and updates its attributes.
     * Returns null if the customer cannot be found.
     *
     * @param int|string $id
     * @param array      $data
     *
     * @return Customer|null
     */
    public function update(int|string $id, array $data): ?Customer
    {
        $customer = $this->model->find($id);

        if (!$customer) {
            return null;
        }

        $customer->update($data);

        return $customer;
    }

    /**
     * Delete a customer by ID.
     *
     * Returns true if deletion was successful, false otherwise.
     *
     * @param int|string $id
     * @return bool
     */
    public function delete(int|string $id): bool
    {
        $customer = $this->model->find($id);

        if (!$customer) {
            return false;
        }

        return (bool) $customer->delete();
    }
}
