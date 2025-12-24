<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Product\ProductServiceInterface;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductsController extends Controller
{
    /**
     * The product service instance responsible for handling
     * all business logic related to products.
     */
    protected ProductServiceInterface $service;

    /**
     * Inject the product service into the controller.
     *
     * @param ProductServiceInterface $service
     */
    public function __construct(ProductServiceInterface $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of products with optional search and filtering.
     *
     * Retrieves filters (search keyword, category, and brand) from the request,
     * prepares filter conditions, and delegates product retrieval to the service layer.
     * Also loads additional form data such as categories and brands.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request):View
    {
        $searchKeyword = $request->get('search');
        $filterCategoryId = $request->get('category_id');
        $filterBrandId = $request->get('brand_id');

        $filters = [];
        if ($filterCategoryId) {
            $filters['category_id'] = $filterCategoryId;
        }
        if ($filterBrandId) {
            $filters['brand_id'] = $filterBrandId;
        }

        $paginatedProducts = $this->service->getAllProducts($searchKeyword, 10, $filters);

        // Additional data for category/brand filter dropdowns
        $formData = $this->service->getFormData();

        return view(
            'admin.products.index',
            array_merge(['products' => $paginatedProducts], $formData)
        );
    }

    /**
     * Show the form for creating a new product.
     *
     * Loads category, brand, and size data needed for the form.
     *
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        $formData = $this->service->getFormData();

        return view('admin.products.create', $formData);
    }

    /**
     * Store a newly created product in storage.
     *
     * Uses a validated request and forwards all relevant data (including uploaded images)
     * to the service layer for creation.
     *
     * @param ProductStoreRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(ProductStoreRequest $request): RedirectResponse
    {
        $validatedData = $request->validated();

        // Attach uploaded images to the payload
        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image');
        }

        $this->service->createProduct($validatedData);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified product.
     *
     * @param int|string $productId
     * @return \Illuminate\View\View
     */
    public function show(int|string $productId): View
    {
        $product = $this->service->getProductById($productId);

        return view('admin.products.show', ['product' => $product]);
    }

    /**
     * Show the form for editing the specified product.
     *
     * Loads form data including category/brand/size lists and the product details.
     * If the product does not exist, a 404 error is thrown.
     *
     * @param int|string $productId
     * @return \Illuminate\View\View|\Illuminate\Http\Response
     */
    public function edit(int|string $productId): View
    {
        $formData = $this->service->getFormData($productId);

        if (!$formData || empty($formData['product'])) {
            abort(404, 'Product not found');
        }

        return view('admin.products.edit', $formData);
    }

    /**
     * Update the specified product in storage.
     *
     * Collects validated fields, newly uploaded images, and image IDs marked for removal.
     * Delegates update logic to the service layer and handles failed update attempts.
     *
     * @param ProductUpdateRequest $request
     * @param int|string $productId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(ProductUpdateRequest $request, int|string $productId): RedirectResponse
    {
        $validatedData = $request->validated();

        // Include uploaded files for processing
        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image');
        }

        // IDs of images to be removed
        if ($request->has('remove_images')) {
            $validatedData['remove_images'] = $request->input('remove_images');
        }

        $updatedProduct = $this->service->updateProduct((int) $productId, $validatedData);

        if (!$updatedProduct) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Unable to update product.');
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified product from storage.
     *
     * Delegates delete logic to the service layer.
     *
     * @param int|string $productId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(int|string $productId): RedirectResponse
    {
        $this->service->deleteProduct($productId);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
