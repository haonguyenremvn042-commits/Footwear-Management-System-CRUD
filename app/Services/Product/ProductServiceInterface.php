<?php

namespace App\Services\Product;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Product;

interface ProductServiceInterface
{
    public function getAllProducts(?string $search = null, int $perPage = 10): LengthAwarePaginator;

    public function getProductById(int $id): Product;

    public function createProduct(array $data): Product;

    public function updateProduct(int $id, array $data): ?Product;

    public function deleteProduct(int $id): bool;

    public function getFormData(): array;
}
