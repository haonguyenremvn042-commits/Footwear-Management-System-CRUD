<?php

namespace App\Repositories\Interfaces;

interface OrderRepositoryInterface
{
    /**
     * Get all orders with optional search and pagination.
     *
     * @param string|null $search
     * @param int $perPage
     * @return mixed
     */
    public function getAll(?string $search = null, int $perPage = 10);

    /**
     * Find an order by its ID.
     *
     * @param int $id
     * @return mixed
     */
    public function findById(int $id);

    /**
     * Create a new order.
     *
     * @param array $data
     * @return mixed
     */
    public function create(array $data);

    /**
     * Update an existing order.
     *
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function update(int $id, array $data);

    /**
     * Delete an order by ID.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id);
}
