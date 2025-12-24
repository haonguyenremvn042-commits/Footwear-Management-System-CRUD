<?php

namespace App\Repositories\Eloquent;

use App\Models\Order;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrderRepository implements OrderRepositoryInterface
{
    /**
     * Retrieve all orders, optionally filtered by search keyword.
     *
     * @param string|null $searchKeyword
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAll(?string $searchKeyword = null, int $perPage = 10): LengthAwarePaginator
    {
        return Order::when($searchKeyword, function ($q) use ($searchKeyword) {
                $q->where('customer_name', 'like', "%{$searchKeyword}%");
            })
            ->orderByDesc('order_id')
            ->paginate($perPage);
    }

    /**
     * Find a specific order by ID.
     *
     * @param int $orderId
     * @return Order|null
     */
    public function findById(int $orderId): ?Order
    {
        return Order::find($orderId);
    }

    /**
     * Create a new order record.
     *
     * @param array $orderData
     * @return Order
     */
    public function create(array $orderData): Order
    {
        return Order::create($orderData);
    }

    /**
     * Update an existing order record.
     *
     * @param int $orderId
     * @param array $orderData
     * @return Order
     */
    public function update(int $orderId, array $orderData): Order
    {
        $foundOrder = Order::findOrFail($orderId);
        $foundOrder->update($orderData);

        return $foundOrder;
    }

    /**
     * Delete an order by its ID.
     *
     * @param int $orderId
     * @return bool
     */
    public function delete(int $orderId): bool
    {
        $foundOrder = Order::findOrFail($orderId);

        return $foundOrder->delete();
    }
}
