<?php

namespace App\Services\Order;

use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Models\Order;
use App\Models\Discount;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderService implements OrderServiceInterface
{
    /**
     * Repository instance handling order data.
     *
     * @var OrderRepositoryInterface
     */
    protected OrderRepositoryInterface $orderRepository;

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
     * @param string|null $searchKeyword
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllOrders(?string $searchKeyword = null, int $perPage = 10): LengthAwarePaginator
    {
        return $this->orderRepository->getAll($searchKeyword, $perPage);
    }

    /**
     * Get specific order by ID.
     *
     * @param int $orderId
     * @return Order|null
     */
    public function getOrder(int $orderId): ?Order
    {
        return $this->orderRepository->findById($orderId);
    }

    /**
     * Create a new order with products and calculate total.
     *
     * @param array $orderData
     * @return Order
     */
    public function createOrder(array $orderData): Order
    {
        return DB::transaction(function () use ($orderData) {
            $productsData = $orderData['products'] ?? [];
            $discountId = $orderData['discount_id'] ?? null;

            $this->assertAndReserveStock($productsData);

            // Calculate subtotal from products
            $subtotal = $this->calculateSubtotal($productsData);

            // Calculate discount if provided
            $discountAmount = 0;
            if ($discountId) {
                $discount = Discount::find($discountId);
                if ($discount) {
                    $discountAmount = $discount->calculateDiscountAmount($subtotal);
                }
            }

            $totalAmount = max(0, $subtotal - $discountAmount);

            // Prepare order data without products array
            $orderToCreate = [
                'customer_name'    => $orderData['customer_name'],
                'customer_phone'   => $orderData['customer_phone'] ?? null,
                'customer_address' => $orderData['customer_address'] ?? null,
                'status'           => $orderData['status'],
                'payment_method'   => $orderData['payment_method'],
                'total_amount'     => $totalAmount,
                'discount_id'      => $discountId,
            ];

            $createdOrder = $this->orderRepository->create($orderToCreate);

            // Attach order items
            foreach ($productsData as $product) {
                $createdOrder->orderItems()->create([
                    'variant_id' => $product['variant_id'],
                    'size_id'    => $product['size_id'] ?? null,
                    'quantity'   => $product['quantity'],
                    'price'      => $product['price'],
                ]);
            }

            return $createdOrder;
        });
    }

    /**
     * Update an existing order record.
     *
     * @param int $orderId
     * @param array $orderData
     * @return Order
     */
    public function updateOrder(int $orderId, array $orderData): Order
    {
        return DB::transaction(function () use ($orderId, $orderData) {
            $productsData = $orderData['products'] ?? [];
            $discountId = $orderData['discount_id'] ?? null;

            $orderWithItems = Order::with('orderItems')->findOrFail($orderId);

            // Restore previous stock first, then reserve the requested quantities
            $this->restoreStockForItems($orderWithItems->orderItems);
            $this->assertAndReserveStock($productsData);

            // Calculate subtotal from products
            $subtotal = $this->calculateSubtotal($productsData);

            // Calculate discount if provided
            $discountAmount = 0;
            if ($discountId) {
                $discount = Discount::find($discountId);
                if ($discount) {
                    $discountAmount = $discount->calculateDiscountAmount($subtotal);
                }
            }

            $totalAmount = max(0, $subtotal - $discountAmount);

            // Prepare order data without products array
            $orderToUpdate = [
                'customer_name'    => $orderData['customer_name'],
                'customer_phone'   => $orderData['customer_phone'] ?? null,
                'customer_address' => $orderData['customer_address'] ?? null,
                'status'           => $orderData['status'],
                'payment_method'   => $orderData['payment_method'],
                'total_amount'     => $totalAmount,
                'discount_id'      => $discountId,
            ];

            $foundOrder = $this->orderRepository->update($orderId, $orderToUpdate);

            // Remove old order items and attach new ones
            $foundOrder->orderItems()->delete();
            foreach ($productsData as $product) {
                $foundOrder->orderItems()->create([
                    'variant_id' => $product['variant_id'],
                    'size_id'    => $product['size_id'] ?? null,
                    'quantity'   => $product['quantity'],
                    'price'      => $product['price'],
                ]);
            }

            return $foundOrder;
        });
    }

    /**
     * Delete an order.
     *
     * @param int $orderId
     * @return bool
     */
    public function deleteOrder(int $orderId): bool
    {
        return $this->orderRepository->delete($orderId);
    }

    /**
     * Calculate subtotal from products array.
     *
     * @param array $productsData
     * @return float
     */
    private function calculateSubtotal(array $productsData): float
    {
        $subtotal = 0;
        foreach ($productsData as $product) {
            $subtotal += ($product['price'] ?? 0) * ($product['quantity'] ?? 0);
        }

        return $subtotal;
    }

    /**
     * Ensure requested quantities are available and reserve stock atomically.
     *
     * @param array $productsData
     * @return void
     */
    private function assertAndReserveStock(array $productsData): void
    {
        foreach ($productsData as $product) {
            $variantId = $product['variant_id'] ?? null;
            $quantity = (int) ($product['quantity'] ?? 0);

            if (!$variantId || $quantity < 1) {
                throw new RuntimeException('Thông tin sản phẩm không hợp lệ.');
            }

            $productModel = Product::where('product_id', $variantId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($productModel->stock < $quantity) {
                throw new RuntimeException("Sản phẩm {$productModel->product_name} chỉ còn {$productModel->stock} trong kho.");
            }

            $productModel->decrement('stock', $quantity);
        }
    }

    /**
     * Return stock to inventory for the provided order items.
     *
     * @param iterable $items
     * @return void
     */
    private function restoreStockForItems(iterable $items): void
    {
        foreach ($items as $item) {
            $productModel = Product::where('product_id', $item->variant_id)
                ->lockForUpdate()
                ->first();

            if ($productModel) {
                $productModel->increment('stock', $item->quantity);
            }
        }
    }
}
