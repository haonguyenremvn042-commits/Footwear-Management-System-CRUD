<?php

namespace App\Repositories\Interfaces;

use App\Models\Brand;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BrandRepositoryInterface
{
    /**
     * Retrieve all brands with optional search and pagination.
     *
     * @param string|null $search
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAll(?string $search = null, int $perPage = 10): LengthAwarePaginator;

    /**
     * Find a brand by its ID.
     *
     * @param int $id
     * @return Brand|null
     */
    public function findById(int $id): ?Brand;

    /**
     * Create a new brand.
     *
     * @param array $data
     * @return Brand
     */
    public function create(array $data): Brand;

    /**
     * Update an existing brand by ID.
     *
     * @param int $id
     * @param array $data
     * @return Brand|null
     */
    public function update(int $id, array $data): ?Brand;

    /**
     * Delete a brand by its ID.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool;
}
