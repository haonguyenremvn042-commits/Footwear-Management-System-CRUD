<?php

namespace App\Repositories\Interfaces;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    /**
     * Get all orders with optional search and pagination.
     *
     * @param string|null $searchKeyword
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAll(?string $searchKeyword = null, int $perPage = 10): LengthAwarePaginator;

    /**
     * Find an order by its ID.
     *
     * @param int $orderId
     * @return Order|null
     */
    public function findById(int $orderId): ?Order;

    /**
     * Create a new order.
     *
     * @param array $orderData
     * @return Order
     */
    public function create(array $orderData): Order;

    /**
     * Update an existing order.
     *
     * @param int $orderId
     * @param array $orderData
     * @return Order
     */
    public function update(int $orderId, array $orderData): Order;

    /**
     * Delete an order by ID.
     *
     * @param int $orderId
     * @return bool
     */
    public function delete(int $orderId): bool;
}
