<?php

namespace App\Repositories\Eloquent;

use App\Models\Order;
use App\Repositories\Interfaces\OrderRepositoryInterface;

class OrderRepository implements OrderRepositoryInterface
{
    /**
     * Retrieve all orders, optionally filtered by search keyword.
     *
     * @param string|null $search
     * @param int $perPage
     * @return mixed
     */
    public function getAll(?string $search = null, int $perPage = 10)
    {
        return Order::when($search, function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%");
            })
            ->orderByDesc('order_id')
            ->paginate($perPage);
    }

    /**
     * Find a specific order by ID.
     *
     * @param int $id
     * @return Order|null
     */
    public function findById(int $id)
    {
        return Order::find($id);
    }

    /**
     * Create a new order record.
     *
     * @param array $data
     * @return Order
     */
    public function create(array $data)
    {
        return Order::create($data);
    }

    /**
     * Update an existing order record.
     *
     * @param int $id
     * @param array $data
     * @return Order
     */
    public function update(int $id, array $data)
    {
        $order = Order::findOrFail($id);
        $order->update($data);

        return $order;
    }

    /**
     * Delete an order by its ID.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id)
    {
        $order = Order::findOrFail($id);
        return $order->delete();
    }
}
