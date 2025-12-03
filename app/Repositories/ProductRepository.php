<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductRepository implements ProductRepositoryInterface
{
    protected $model;

    public function __construct(Product $product)
    {
        $this->model = $product;
    }
    
    /**
     * Return all products (no pagination) or paginate when $perPage provided
     */
    public function getAll($perPage = null)
    {
        if ($perPage !== null) {
            return $this->model->paginate($perPage);
        }

        return $this->model->all();
    }

    /**
     * Get all products with pagination
     */
    public function getAllPaginated($perPage = 10)
    {
        return $this->model->paginate($perPage);
    }

    public function findById($id)
    {
        return $this->model->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $product = $this->findById($id);

        if ($product) {
            $product->update($data);
            return $product;
        }

        return null;
    }

    public function delete($id)
    {
        $product = $this->findById($id);

        if ($product) {
            return $product->delete();
        }

        return false;
    }
}
