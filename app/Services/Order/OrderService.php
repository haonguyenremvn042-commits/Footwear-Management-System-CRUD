<?php

namespace App\Services\Order;

use App\Repositories\Interfaces\OrderRepositoryInterface;

class OrderService implements OrderServiceInterface
{
    /**
     * Repository instance handling order data.
     *
     * @var OrderRepositoryInterface
     */
    protected $orderRepository;

    /**
     * Inject OrderRepositoryInterface.
     *
     * @param OrderRepositoryInterface $orderRepository
     */
    public function __construct(OrderRepositoryInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    /**
     * Get list of orders with optional search.
     *
     * @param string|null $search
     * @param int $perPage
     * @return mixed
     */
    public function getAllOrders(?string $search = null, int $perPage = 10)
    {
        return $this->orderRepository->getAll($search, $perPage);
    }

    /**
     * Get specific order by ID.
     *
     * @param int $id
     * @return mixed
     */
    public function getOrder(int $id)
    {
        return $this->orderRepository->findById($id);
    }

    /**
     * Create a new order.
     *
     * @param array $data
     * @return mixed
     */
    public function createOrder(array $data)
    {
        return $this->orderRepository->create($data);
    }

    /**
     * Update an existing order record.
     *
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function updateOrder(int $id, array $data)
    {
        return $this->orderRepository->update($id, $data);
    }

    /**
     * Delete an order.
     *
     * @param int $id
     * @return bool
     */
    public function deleteOrder(int $id)
    {
        return $this->orderRepository->delete($id);
    }
}
