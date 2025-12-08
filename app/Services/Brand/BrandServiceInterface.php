<?php

namespace App\Services\Brand;

/**
 * Interface BrandServiceInterface
 *
 * Contract for brand-related business logic.
 */
interface BrandServiceInterface
{
    /**
     * Paginate brands with optional filters and search.
     *
     * @param array $filters
     * @param int $perPage
     * @return mixed
     */
    public function paginate(array $filters = [], int $perPage = 10);

    /**
     * Retrieve all brands (optional search with pagination).
     *
     * @param string|null $search
     * @param int $perPage
     * @return mixed
     */
    public function getAll(?string $search = null, int $perPage = 10);

    /**
     * Find a brand by its ID.
     *
     * @param int $id
     * @return mixed|null
     */
    public function find(int $id);

    /**
     * Create a new brand.
     *
     * @param array $data
     * @return mixed
     */
    public function create(array $data);

    /**
     * Update a brand by ID.
     *
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function update(int $id, array $data);

    /**
     * Delete a brand by ID.
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool;
}
