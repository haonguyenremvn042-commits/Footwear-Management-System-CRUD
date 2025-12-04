<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Product\ProductService;
use App\Http\Requests\ProductStoreRequest;
// use App\Http\Requests\ProductUpdateRequest;

class ProductsController extends Controller
{
    protected ProductService $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of products.
     */
    public function index(Request $request)
    {
        $products = $this->service->getAllProducts($request->get('search'));

        return view('admin.products.index', ['products' => $products]);
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $data = $this->service->getFormData();

        return view('admin.products.create', $data);
    }

    /**
     * Store a newly created product.
     */
    public function store(ProductStoreRequest $request)
    {
        $this->service->createProduct($request->validated());

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified product.
     */
    public function show(string $id)
    {
        $product = $this->service->getProductById($id);

        return view('admin.products.show', ['product' => $product]);
    }

    /**
     * Show the form for editing the specified product.
     */
    // public function edit(string $id)
    // {
    //     $data = $this->service->getEditData($id);

    //     return view('admin.products.edit', $data);
    // }

    // /**
    //  * Update the specified product.
    //  */
    // public function update(ProductUpdateRequest $request, string $id)
    // {
    //     $this->service->updateProduct($id, $request->validated());

    //     return redirect()->route('products.index')
    //         ->with('success', 'Product updated successfully.');
    // }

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
