<?php

namespace App\Services\Brand;

use App\Repositories\Interfaces\BrandRepositoryInterface;
use App\Services\Brand\BrandServiceInterface;

class BrandService implements BrandServiceInterface
{
    protected BrandRepositoryInterface $brandRepository;

    public function __construct(BrandRepositoryInterface $brandRepository)
    {
        $this->brandRepository = $brandRepository;
    }

    public function getAll()
    {
        return $this->brandRepository->getAll();
    }

    public function find(int|string $id)
    {
        return $this->brandRepository->findById($id);
    }

    public function store(array $data)
    {
        return $this->brandRepository->create($data);
    }

    public function update(int|string $id, array $data)
    {
        return $this->brandRepository->update($id, $data);
    }

    public function delete(int|string $id): bool
    {
        return $this->brandRepository->delete($id);
    }
}
