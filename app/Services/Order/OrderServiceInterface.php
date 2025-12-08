<?php

namespace App\Services\Order;

interface OrderServiceInterface
{
    /**
     * Get all orders with optional search filter.
     *
     * @param string|null $search
     * @param int $perPage
     * @return mixed
     */
    public function getAllOrders(?string $search = null, int $perPage = 10);

    /**
     * Retrieve a single order by ID.
     *
     * @param int $id
     * @return mixed
     */
    public function getOrder(int $id);

    /**
     * Create a new order.
     *
     * @param array $data
     * @return mixed
     */
    public function createOrder(array $data);

    /**
     * Update an existing order.
     *
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function updateOrder(int $id, array $data);

    /**
     * Delete an order by ID.
     *
     * @param int $id
     * @return bool
     */
    public function deleteOrder(int $id);
}
