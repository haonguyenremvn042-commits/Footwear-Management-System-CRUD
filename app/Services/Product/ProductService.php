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
     * @param array $data Product data including sizes and images
     * @return Product
     */
    public function createProduct(array $data): Product
    {
        return DB::transaction(function () use ($data) {

            $sizes = $data['sizes'] ?? [];
            $images = $data['image'] ?? [];
            unset($data['sizes']);
            unset($data['image']);
            // remove_images is not applicable on create

            // Create product
            $product = $this->productRepository->create($data);

            // Attach sizes (many-to-many relationship)
            if (!empty($sizes)) {
                $product->sizes()->sync($sizes);
            }

            // Upload and attach images
            if (!empty($images)) {
                $isMain = true;

                foreach ($images as $image) {
                    $path = $image->store('products', 'public');

                    $this->imageRepository->create([
                        'product_id' => $product->product_id,
                        'image_path' => $path,
                        'is_main'    => $isMain ? 1 : 0,
                    ]);

                    $isMain = false;
                }
            }

            return $product;
        });
    }

    /**
     * Update an existing product with sizes and images.
     *
     * Handles image uploads and deletions, and updates size associations.
     * Performs a database transaction to ensure data consistency.
     *
     * @param int $id Product ID
     * @param array $data Updated product data
     * @return Product|null
     */
    public function updateProduct(int $id, array $data): ?Product
    {
        $product = $this->productRepository->findById($id);
        if (!$product) return null;

        return DB::transaction(function () use ($id, $data, $product) {

            $sizes = $data['sizes'] ?? [];
            $images = $data['image'] ?? [];
            $removeImages = $data['remove_images'] ?? [];
            unset($data['remove_images']);
            
            unset($data['sizes']);
            unset($data['image']);

            // Update product attributes
            $updatedProduct = $this->productRepository->update($id, $data);

            // Update product sizes
            $product->sizes()->sync($sizes);

            // Remove selected old images
            if (!empty($removeImages)) {
                foreach ($removeImages as $imgId) {
                    $this->imageRepository->delete((int) $imgId);
                }
            }

            // Add new images. If product has no remaining images (after deletions),
            // make the first uploaded image the main image.
            if (!empty($images)) {
                $remaining = $this->imageRepository->getByProductId($id)->count();
                $isMain = ($remaining === 0);

                foreach ($images as $image) {
                    $path = $image->store('products', 'public');

                    $this->imageRepository->create([
                        'product_id' => $id,
                        'image_path' => $path,
                        'is_main' => $isMain ? 1 : 0,
                    ]);

                    // only the very first uploaded should be main when applicable
                    if ($isMain) $isMain = false;
                }
            }

            return $updatedProduct;
        });
    }

    /**
     * Delete a product by its ID.
     *
     * @param int $id
     * @return bool
     */
    public function deleteProduct(int $id): bool
    {
        return $this->productRepository->delete($id);
    }
}
