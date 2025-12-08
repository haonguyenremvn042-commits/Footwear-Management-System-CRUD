<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Brand;
use App\Models\Size;
use Illuminate\Support\Collection;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    /**
     * The Product model instance used by the repository.
     *
     * @var Product
     */
    protected Product $model;

    /**
     * Inject the Product model into the repository.
     *
     * @param Product $product
     */
    public function __construct(Product $product)
    {
        $this->model = $product;
    }

    /**
     * Retrieve all products with optional search and pagination.
     *
     * This method allows filtering by product name or SKU,
     * and automatically loads related category and brand data.
     *
     * @param string|null $search   Optional search keyword.
     * @param int         $perPage  Number of results per page.
     * @return LengthAwarePaginator
     */
    public function getAll(?string $search = null, int $perPage = 10, ?array $filters = null): LengthAwarePaginator
    {
        $query = $this->model->with(['category', 'brand', 'mainImage', 'sizes'])
                             ->orderBy('product_id', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%");
            });
        }

        // Apply filters if provided
        if (!empty($filters)) {
            if (!empty($filters['category_id'])) {
                $query->where('category_id', $filters['category_id']);
            }

            if (!empty($filters['brand_id'])) {
                $query->where('brand_id', $filters['brand_id']);
            }
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Find a product by its ID and load related category + brand.
     *
     * @param int|string $id
     * @return Product|null
     */
    public function findById(int|string $id): ?Product
    {
        return $this->model->with(['category', 'brand', 'sizes'])->find($id);
    }

    /**
     * Create a new product record.
     *
     * Accepts an array of validated data and returns the created product.
     *
     * @param array $data
     * @return Product
     */
    public function create(array $data): Product
    {
        return $this->model->create($data);
    }

    /**
     * Update an existing product by ID.
     *
     * Returns null if no product is found.
     *
     * @param int|string $id
     * @param array      $data
     * @return Product|null
     */
    public function update(int|string $id, array $data): ?Product
    {
        $product = $this->findById($id);

        if (!$product) {
            return null;
        }

        $product->update($data);

        return $product;
    }

    /**
     * Delete a product by its ID.
     *
     * Returns true on successful deletion, false if the product does not exist.
     *
     * @param int|string $id
     * @return bool
     */
    public function delete(int|string $id): bool
    {
        $product = $this->findById($id);

        if (!$product) {
            return false;
        }

        return (bool) $product->delete();
    }

    /**
     * Retrieve all product categories.
     *
     * This method returns a collection of all categories,
     * selecting only the essential fields (category_id, category_name)
     * needed for forms or dropdown lists.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getCategories(): Collection
    {
        return ProductCategory::select('category_id', 'category_name')->get();
    }

    /**
     * Retrieve all product brands.
     *
     * This method returns a collection containing all brands,
     * typically used for populating brand selectors in product forms.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getBrands(): Collection
    {
        return Brand::select('brand_id', 'brand_name')->get();
    }

    /**
     * Retrieve all available sizes.
     *
     * Returns a collection of all sizes ordered by size_value.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAllSizes(): Collection
    {
        return Size::orderBy('size_value')->get();
    }
}