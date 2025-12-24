<?php

namespace App\Repositories\Interfaces;

use App\Models\Customer;
use Illuminate\Pagination\LengthAwarePaginator;

interface CustomerRepositoryInterface
{
    /**
     * Get all customers with optional search and pagination.
     *
     * @param string|null $search Search keyword for name or email
     * @param int $perPage Number of items per page
     * @return LengthAwarePaginator Paginated list of customers
     */
    public function getAll(?string $search = null, int $perPage = 10, ?string $gender = null): LengthAwarePaginator;

    /**
     * Find a customer by ID.
     *
     * @param int|string $id Customer ID
     * @return Customer|null Returns null if not found
     */
    public function findById(int|string $id): ?Customer;

    /**
     * Create a new customer record.
     *
     * @param array $data Customer data
     * @return Customer Newly created customer instance
     */
    public function create(array $data): Customer;

    /**
     * Update an existing customer record.
     *
     * @param int|string $id Customer ID
     * @param array $data Updated customer data
     * @return Customer|null Returns null if the customer is not found
     */
    public function update(int|string $id, array $data): ?Customer;

    /**
     * Delete a customer by ID.
     *
     * @param int|string $id Customer ID
     * @return bool True if deleted, false if customer not found
     */
    public function delete(int|string $id): bool;
}
