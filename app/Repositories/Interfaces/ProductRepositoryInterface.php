<?php

namespace App\Repositories\Interfaces;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    /**
     * Lấy danh sách sản phẩm (tìm kiếm + phân trang).
     */
    public function getAll(?string $search = null, int $perPage = 10): LengthAwarePaginator;

    /**
     * Lấy sản phẩm theo ID.
     */
    public function findById(int $id): ?Product;

    /**
     * Tạo sản phẩm.
     */
    public function create(array $data): Product;

    /**
     * Cập nhật sản phẩm theo ID.
     */
    public function update(int $id, array $data): ?Product;

    /**
     * Xóa sản phẩm theo ID.
     */
    public function delete(int $id): bool;
}
