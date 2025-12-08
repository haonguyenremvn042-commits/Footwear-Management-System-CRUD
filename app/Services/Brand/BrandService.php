<?php

namespace App\Services\Brand;

use App\Repositories\Interfaces\BrandRepositoryInterface;

/**
 * BrandService
 * 
 * Handles all business logic related to brands.
 * Acts as an intermediary between controllers and repositories.
 */
class BrandService implements BrandServiceInterface
{
    /**
     * The brand repository instance.
     *
     * @var BrandRepositoryInterface
     */
    protected BrandRepositoryInterface $brandRepository;

    /**
     * BrandService constructor.
     *
     * @param BrandRepositoryInterface $brandRepository
     */
    public function __construct(BrandRepositoryInterface $brandRepository)
    {
        $this->brandRepository = $brandRepository;
    }

    /**
     * Retrieve all brands with optional search and pagination.
     *
     * @param string|null $search   Optional search keyword
     * @param int         $perPage  Number of records per page
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAll(?string $search = null, int $perPage = 10)
    {
        return $this->brandRepository->getAll($search, $perPage);
    }

    /**
     * Paginate brands with optional filters.
     *
     * Converts filter array to search parameter and delegates to repository.
     *
     * @param array $filters  Filter array (supports 'search' key)
     * @param int   $perPage  Number of records per page
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(array $filters = [], int $perPage = 10)
    {
        $search = $filters['search'] ?? null;
        return $this->brandRepository->getAll($search, $perPage);
    }

    /**
     * Find a brand by its ID.
     *
     * @param int $id
     * @return \App\Models\Brand|null
     */
    public function find(int $id)
    {
        return $this->brandRepository->findById($id);
    }

    /**
     * Create a new brand.
     *
     * @param array $data
     * @return \App\Models\Brand
     */
    public function create(array $data)
    {
        return $this->brandRepository->create($data);
    }

    /**
     * Update an existing brand.
     *
     * @param int   $id
     * @param array $data
     * @return \App\Models\Brand|null
     */
    public function update(int $id, array $data)
    {
        return $this->brandRepository->update($id, $data);
    }

    /**
     * Delete a brand by its ID.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        return $this->brandRepository->delete($id);
    }
}
