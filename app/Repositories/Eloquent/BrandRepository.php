<?php

namespace App\Repositories\Eloquent;

use App\Models\Brand;
use App\Repositories\Interfaces\BrandRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BrandRepository implements BrandRepositoryInterface
{
    protected Brand $model;

    public function __construct(Brand $brand)
    {
        $this->model = $brand;
    }

    public function getAll(): LengthAwarePaginator
    {
        return $this->model->orderBy('brand_id', 'desc')->paginate(10);
    }

    public function findById(int|string $id): ?Brand
    {
        return $this->model->find($id);
    }

    public function create(array $data): Brand
    {
        return $this->model->create($data);
    }

    public function update(int|string $id, array $data): ?Brand
    {
        $brand = $this->findById($id);

        if (!$brand) {
            return null;
        }

        $brand->update($data);
        return $brand;
    }

    public function delete(int|string $id): bool
    {
        $brand = $this->findById($id);

        if (!$brand) {
            return false;
        }

        return (bool) $brand->delete();
    }
}
