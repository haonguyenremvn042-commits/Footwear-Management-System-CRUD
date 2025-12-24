<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductCollection;
use App\Http\Resources\ProductResource;
use App\Services\Product\ProductServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductServiceInterface $productService,
    ) {
    }

    /**
     * List products with optional search and filters.
     */
    public function index(Request $request): ProductCollection
    {
        $search = $request->string('search')->toString();
        $perPage = $this->resolvePerPage($request->integer('per_page', 10));

        $filters = array_filter([
            'category_id' => $request->integer('category_id'),
            'brand_id'    => $request->integer('brand_id'),
        ]);

        $products = $this->productService->getAllProducts($search, $perPage, $filters);

        return new ProductCollection($products);
    }

    /**
     * Show product details.
     */
    public function show(int $productId): ProductResource|JsonResponse
    {
        $product = $this->productService->getProductById($productId);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $product->loadMissing(['category', 'brand', 'sizes', 'images', 'mainImage']);

        return new ProductResource($product);
    }

    private function resolvePerPage(int $perPage): int
    {
        return max(1, min($perPage, 100));
    }
}
