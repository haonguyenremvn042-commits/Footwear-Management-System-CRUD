<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    protected Product $model;

    public function __construct(Product $product)
    {
        $this->model = $product;
    }

    /**
     * Get all products with optional search + pagination.
     */
    public function getAll(?string $search = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->model->with(['category', 'brand'])
                             ->orderBy('product_id', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }

    /**
     * Find product by ID.
     */
    public function findById(int|string $id): ?Product
    {
        return $this->model->with(['category', 'brand'])->find($id);
    }

    /**
     * Create a new product record.
     */
    public function create(array $data): Product
    {
        return $this->model->create($data);
    }

    /**
     * Update a product by ID.
     */
    public function update(int|string $id, array $data): ?Product
    {
        $product = $this->findById($id);

        if (!$product) {
            return null;
        }

        $product->update($data);

        return $product;
    }

    /**
     * Delete a product by ID.
     */
    public function delete(int|string $id): bool
    {
        $product = $this->findById($id);

        if (!$product) {
            return false;
        }

        return (bool) $product->delete();
    }
}
