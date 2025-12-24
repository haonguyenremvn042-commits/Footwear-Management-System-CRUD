<?php

namespace App\Services\Order;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface OrderServiceInterface
{
    /**
     * Get all orders with optional search filter.
     *
     * @param string|null $search
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllOrders(?string $search = null, int $perPage = 10): LengthAwarePaginator;

    /**
     * Retrieve a single order by ID.
     *
     * @param int $orderId
     * @return Order|null
     */
    public function getOrder(int $orderId): ?Order;

    /**
     * Create a new order.
     *
     * @param array $orderData
     * @return Order
     */
    public function createOrder(array $orderData): Order;

    /**
     * Update an existing order.
     *
     * @param int $orderId
     * @param array $orderData
     * @return Order
     */
    public function updateOrder(int $orderId, array $orderData): Order;

    /**
     * Delete an order by ID.
     *
     * @param int $orderId
     * @return bool
     */
    public function deleteOrder(int $orderId): bool;
}
