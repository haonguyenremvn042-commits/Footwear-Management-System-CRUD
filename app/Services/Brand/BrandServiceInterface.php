<?php

namespace App\Services\Brand;

interface BrandServiceInterface
{
    public function getAll();
    public function find(int|string $id);
    public function store(array $data);
    public function update(int|string $id, array $data);
    public function delete(int|string $id);
}
