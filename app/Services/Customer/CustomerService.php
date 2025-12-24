<?php

namespace App\Services\Customer;

use App\Models\Customer;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class CustomerService
 *
 * Handles business logic related to customer management and
 * delegates database operations to the CustomerRepository.
 */
class CustomerService implements CustomerServiceInterface
{
    /**
     * @var CustomerRepositoryInterface
     */
    protected CustomerRepositoryInterface $repository;

    /**
     * CustomerService constructor.
     *
     * @param CustomerRepositoryInterface $repository
     */
    public function __construct(CustomerRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Retrieve a paginated list of customers with optional search.
     *
     * @param string|null $search
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAll(?string $search = null, int $perPage = 10, ?string $gender = null): LengthAwarePaginator
    {
        return $this->repository->getAll($search, $perPage, $gender);
    }

    /**
     * Find a customer by its ID.
     *
     * @param int|string $id
     * @return Customer|null
     */
    public function findById(int|string $id): ?Customer
    {
        return $this->repository->findById($id);
    }

    /**
     * Create a new customer record.
     *
     * @param array $data
     * @return Customer
     */
    public function create(array $data): Customer
    {
        return $this->repository->create($data);
    }

    /**
     * Update an existing customer record.
     *
     * @param int|string $id
     * @param array $data
     * @return Customer|null
     */
    public function update(int|string $id, array $data): ?Customer
    {
        return $this->repository->update($id, $data);
    }

    /**
     * Delete a customer by its ID.
     *
     * @param int|string $id
     * @return bool
     */
    public function delete(int|string $id): bool
    {
        return $this->repository->delete($id);
    }
}
