<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductService;
use App\Models\ProductCategories;
use App\Models\Brand;
use App\Models\Product;


class ProductsController extends Controller
{
    protected $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of products.
     */
    public function index(Request $request)
    {
    $query = Product::query();

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where('product_name', 'LIKE', "%{$search}%");
    }

    $products = $query->with(['category', 'brand'])
                      ->orderBy('product_id', 'desc')
                      ->paginate(10);

    return view('admin.products.index', compact('products'));
    }


    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $categories = ProductCategories::orderBy('category_name')->get();
        $brands = Brand::orderBy('brand_name')->get();
        return view('admin.products.create', compact('categories', 'brands'));
        // hoặc ->with(['categories' => $categories, 'brands' => $brands]);
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request)
    {
        $product = $this->service->createProduct($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified product.
     */
    public function show(string $id)
    {
        $product = $this->service->getProductById($id);

        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(string $id)
    {
        $product = $this->service->getProductById($id);

        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, string $id)
    {
        $this->service->updateProduct($id, $request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified product.
     */
    public function destroy(string $id)
    {
        $this->service->deleteProduct($id);

        return redirect()->route('products.index')
                         ->with('success', 'Product deleted successfully.');
    }
}
