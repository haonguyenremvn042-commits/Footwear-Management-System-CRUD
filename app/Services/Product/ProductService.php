<?php

namespace App\Services\Product;

use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Interfaces\ProductImageRepositoryInterface;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * ProductService
 * 
 * Handles all business logic related to product management.
 * Manages product CRUD operations, image handling, and size associations.
 */
class ProductService implements ProductServiceInterface
{
    /**
     * Product repository instance.
     *
     * @var ProductRepositoryInterface
     */
    protected ProductRepositoryInterface $productRepository;

    /**
     * Product image repository instance.
     *
     * @var ProductImageRepositoryInterface
     */
    protected ProductImageRepositoryInterface $imageRepository;

    /**
     * ProductService constructor.
     *
     * @param ProductRepositoryInterface $productRepository
     * @param ProductImageRepositoryInterface $imageRepository
     */
    public function __construct(
        ProductRepositoryInterface $productRepository,
        ProductImageRepositoryInterface $imageRepository
    ) {
        $this->productRepository = $productRepository;
        $this->imageRepository = $imageRepository;
    }

    /**
     * Retrieve all products with optional search and filtering.
     *
     * @param string|null $search   Optional search keyword
     * @param int         $perPage  Number of records per page
     * @param array|null  $filters  Optional filters (category_id, brand_id, etc.)
     * @return LengthAwarePaginator
     */
    public function getAllProducts(?string $search = null, int $perPage = 10, ?array $filters = null): LengthAwarePaginator
    {
        return $this->productRepository->getAll($search, $perPage, $filters);
    }

    /**
     * Get a product by ID.
     *
     * @param int $id
     * @return Product|null
     */
    public function getProductById(int $id): ?Product
    {
        return $this->productRepository->findById($id);
    }

    /**
     * Find a product by ID (alias for getProductById).
     *
     * @param int $id
     * @return Product|null
     */
    public function find(int $id): ?Product
    {
        return $this->productRepository->findById($id);
    }

    /**
     * Get form data including categories, brands, and sizes.
     *
     * @param int|null $id Optional product ID to fetch product details
     * @return array
     */
    public function getFormData(?int $id = null): array
    {
        return [
            'product'     => $id ? $this->productRepository->findById($id) : null,
            'categories'  => $this->productRepository->getCategories(),
            'brands'      => $this->productRepository->getBrands(),
            'sizes'       => Size::all(),
        ];
    }

    /**
     * Create a new product with associated sizes and images.
     *
     * Performs a database transaction to ensure data consistency.
     *
     * @param array $productData Product data including sizes and images
     * @return Product
     */
    public function createProduct(array $productData): Product
    {
        return DB::transaction(function () use ($productData) {

            $selectedSizes = $productData['sizes'] ?? [];
            $uploadedImages = $productData['image'] ?? [];
            unset($productData['sizes']);
            unset($productData['image']);

            // Create product
            $createdProduct = $this->productRepository->create($productData);

            // Attach sizes (many-to-many relationship)
            if (!empty($selectedSizes)) {
                $createdProduct->sizes()->sync($selectedSizes);
            }

            // Upload and attach images
            if (!empty($uploadedImages)) {
                $isMainImage = true;

                foreach ($uploadedImages as $imageFile) {
                    $storedImagePath = $imageFile->store('products', 'public');

                    $this->imageRepository->create([
                        'product_id' => $createdProduct->product_id,
                        'image_path' => $storedImagePath,
                        'is_main'    => $isMainImage ? 1 : 0,
                    ]);

                    $isMainImage = false;
                }
            }

            return $createdProduct;
        });
    }

    /**
     * Update an existing product with sizes and images.
     *
     * Handles image uploads and deletions, and updates size associations.
     * Performs a database transaction to ensure data consistency.
     *
     * @param int $productId Product ID
     * @param array $productData Updated product data
     * @return Product|null
     */
    public function updateProduct(int $productId, array $productData): ?Product
    {
        $foundProduct = $this->productRepository->findById($productId);
        if (!$foundProduct) {
            return null;
        }

        return DB::transaction(function () use ($productId, $productData, $foundProduct) {

            $selectedSizes = $productData['sizes'] ?? [];
            $uploadedImages = $productData['image'] ?? [];
            $imagesToRemove = $productData['remove_images'] ?? [];
            unset($productData['remove_images']);
            unset($productData['sizes']);
            unset($productData['image']);

            // Update product attributes
            $updatedProduct = $this->productRepository->update($productId, $productData);

            // Update product sizes
            $foundProduct->sizes()->sync($selectedSizes);

            // Remove selected old images
            if (!empty($imagesToRemove)) {
                foreach ($imagesToRemove as $imageIdToRemove) {
                    $this->imageRepository->delete((int) $imageIdToRemove);
                }
            }

            // Add new images. If product has no remaining images (after deletions),
            // make the first uploaded image the main image.
            if (!empty($uploadedImages)) {
                $remainingImageCount = $this->imageRepository->getByProductId($productId)->count();
                $isMainImage = ($remainingImageCount === 0);

                foreach ($uploadedImages as $imageFile) {
                    $storedImagePath = $imageFile->store('products', 'public');

                    $this->imageRepository->create([
                        'product_id' => $productId,
                        'image_path' => $storedImagePath,
                        'is_main'    => $isMainImage ? 1 : 0,
                    ]);

                    $isMainImage = false;
                }
            }

            return $updatedProduct;
        });
    }

    /**
     * Delete a product by its ID.
     *
     * @param int|string $productId
     * @return bool
     */
    public function deleteProduct(int|string $productId): bool
    {
        return $this->productRepository->delete($productId);
    }
}
