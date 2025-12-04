<?php

namespace App\Services\Product;

use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Interfaces\ProductCategoryRepositoryInterface;
use App\Repositories\Interfaces\BrandRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Models\Product;
use Exception;

class ProductService implements ProductServiceInterface
{
    protected ProductRepositoryInterface $productRepository;
    protected ProductCategoryRepositoryInterface $categoryRepository;
    protected BrandRepositoryInterface $brandRepository;

    public function __construct(
        ProductRepositoryInterface $productRepository,
        ProductCategoryRepositoryInterface $categoryRepository,
        BrandRepositoryInterface $brandRepository
    ) {
        $this->productRepository = $productRepository;
        $this->categoryRepository = $categoryRepository;
        $this->brandRepository = $brandRepository;
    }

    public function getAllProducts(?string $search = null, int $perPage = 10): LengthAwarePaginator
    {
        return $this->productRepository->getAll($search, $perPage);
    }

    public function getProductById(int $id): Product
    {
        $product = $this->productRepository->findById($id);

        if (!$product) {
            throw new ModelNotFoundException("Product not found: {$id}");
        }

        return $product;
    }

    public function createProduct(array $data): Product
    {
        try {
            return $this->productRepository->create($data);
        } catch (Exception $e) {
            Log::error("Error creating product: " . $e->getMessage());
            throw new Exception("Cannot create product.");
        }
    }

    public function updateProduct(int $id, array $data): ?Product
    {
        try {
            return $this->productRepository->update($id, $data);
        } catch (Exception $e) {
            Log::error("Error updating product {$id}: " . $e->getMessage());
            throw new Exception("Cannot update product.");
        }
    }

    public function deleteProduct(int $id): bool
    {
        try {
            return $this->productRepository->delete($id);
        } catch (Exception $e) {
            Log::error("Error deleting product {$id}: " . $e->getMessage());
            throw new Exception("Cannot delete product.");
        }
    }

    public function getFormData(): array
    {
        return [
            'categories' => $this->categoryRepository->getAll(),
            'brands' => $this->brandRepository->getAll(),
        ];
    }
}
