<?php

namespace App\Repositories\Eloquent;

use App\Models\Brand;
use App\Repositories\Interfaces\BrandRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BrandRepository implements BrandRepositoryInterface
{
    /**
     * Brand model instance.
     *
     * @var Brand
     */
    protected Brand $model;

    /**
     * BrandRepository constructor.
     *
     * @param Brand $brand
     */
    public function __construct(Brand $brand)
    {
        $this->model = $brand;
    }

    /**
     * Retrieve all brands with optional search and pagination.
     *
     * @param string|null $search Search keyword for brand_name
     * @param int $perPage Number of records per page
     * @return LengthAwarePaginator
     */
    public function getAll(?string $search = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->model->orderBy('brand_id', 'desc');

        if (!empty($search)) {
            $query->where('brand_name', 'LIKE', "%{$search}%");
        }

        return $query->paginate($perPage);
    }

    /**
     * Find a brand by its ID.
     *
     * @param int $id
     * @return Brand|null
     */
    public function findById(int $id): ?Brand
    {
        return $this->model->find($id);
    }

    /**
     * Create a new brand record.
     *
     * @param array $data
     * @return Brand
     */
    public function create(array $data): Brand
    {
        return $this->model->create($data);
    }

    /**
     * Update an existing brand by ID.
     *
     * @param int $id
     * @param array $data
     * @return Brand|null
     */
    public function update(int $id, array $data): ?Brand
    {
        $brand = $this->findById($id);

        if (!$brand) {
            return null;
        }

        $brand->update($data);
        return $brand;
    }

    /**
     * Delete a brand by its ID.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $brand = $this->findById($id);

        if (!$brand) {
            return false;
        }

        return (bool) $brand->delete();
    }
}
