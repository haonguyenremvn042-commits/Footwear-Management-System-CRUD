<?php

namespace App\Services\Customer;

use App\Models\Customer;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Interface CustomerServiceInterface
 *
 * Defines the service-layer contract for managing customers.
 */
interface CustomerServiceInterface
{
    /**
     * Retrieve a paginated list of customers with optional search.
     *
     * @param string|null $search Search keyword for filtering customers.
     * @param int $perPage Number of items per page.
     * @return LengthAwarePaginator
     */
    public function getAll(?string $search = null, int $perPage = 10, ?string $gender = null): LengthAwarePaginator;

    /**
     * Find a customer by its ID.
     *
     * @param int|string $id Customer primary key.
     * @return Customer|null
     */
    public function findById(int|string $id): ?Customer;

    /**
     * Create a new customer record.
     *
     * @param array $data Customer data.
     * @return Customer
     */
    public function create(array $data): Customer;

    /**
     * Update an existing customer record by ID.
     *
     * @param int|string $id Customer primary key.
     * @param array $data Fields to update.
     * @return Customer|null
     */
    public function update(int|string $id, array $data): ?Customer;

    /**
     * Delete a customer by its ID.
     *
     * @param int|string $id Customer primary key.
     * @return bool
     */
    public function delete(int|string $id): bool;
}
