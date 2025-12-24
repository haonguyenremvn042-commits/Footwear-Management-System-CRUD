<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductCategories\ProductCategoryServiceInterface;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    /**
     * The service instance responsible for handling
     * product category business logic.
     */
    protected ProductCategoryServiceInterface $service;

    /**
     * Inject the product category service into the controller.
     *
     * @param ProductCategoryServiceInterface $service
     */
    public function __construct(ProductCategoryServiceInterface $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of product categories.
     *
     * Returns paginated categories for web or JSON for API.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function index(\App\Http\Requests\CategoryIndexRequest $request)
    {
        // Web: support search + pagination; API: return json
        $validated = $request->validated();

        $searchQuery = $validated['search'] ?? null;
        $perPage = (int) ($validated['per_page'] ?? 10);

        $paginatedCategories = $this->service->paginate(['search' => $searchQuery], $perPage);

        if (request()->wantsJson()) {
            return response()->json($paginatedCategories);
        }

        return view('admin.category.index', ['categories' => $paginatedCategories, 'search' => $searchQuery]);
    }

    /**
     * Store a newly created product category.
     *
     * Validates request data and delegates creation logic to the service layer.
     * Returns JSON for API requests or redirects for web requests.
     *
     * @param StoreCategoryRequest $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function store(StoreCategoryRequest $request): JsonResponse | RedirectResponse
    {
        $categoryData = $request->validated();

        $createdCategory = $this->service->store($categoryData);

        if ($request->wantsJson()) {
            return response()->json($createdCategory);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category created');
    }

    /**
     * Display the specified product category.
     *
     * If not found, returns a 404 JSON response when requested.
     *
     * @param string $categoryId The product category ID
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(string $categoryId): JsonResponse
    {
        $category = $this->service->find($categoryId);

        if (!$category) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json($category);
    }

    /**
     * Update the specified product category.
     *
     * Validates incoming request data and forwards it to the service layer for updating.
     * Returns JSON for API requests or redirects for web requests.
     *
     * @param UpdateCategoryRequest $request
     * @param string $categoryId The product category ID
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function update(UpdateCategoryRequest $request, string $categoryId): JsonResponse | RedirectResponse
    {
        $categoryData = $request->validated();

        $updatedCategory = $this->service->update($categoryId, $categoryData);

        if (!$updatedCategory) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Not found'], 404);
            }

            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Category not found');
        }

        if ($request->wantsJson()) {
            return response()->json($updatedCategory);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category updated');
    }

    /**
     * Remove the specified product category.
     *
     * Returns a success flag indicating whether the deletion was successful.
     * Responds with JSON for API consumers or redirects for web UI.
     *
     * @param string $categoryId The product category ID
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function destroy(string $categoryId): JsonResponse|RedirectResponse
    {
        $isDeleted = $this->service->delete($categoryId);

        if (request()->wantsJson()) {
            $status = $isDeleted ? 200 : 404;
            return response()->json(['success' => $isDeleted], $status);
        }

        $message = $isDeleted ? 'Category deleted' : 'Category not found';

        $flashKey = $isDeleted ? 'success' : 'error';

        return redirect()
            ->route('admin.categories.index')
            ->with($flashKey, $message);
    }

    /**
     * Show the form to create a new category (web).
     *
     * @return \Illuminate\View\View
     */
    public function create():View
    {
        return view('admin.category.create');
    }

    /**
     * Show the form to edit an existing category (web).
     *
     * @param string $categoryId The product category ID
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit(string $categoryId): View|RedirectResponse
    {
        $category = $this->service->find($categoryId);

        if (!$category) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Category not found');
        }

        return view('admin.category.edit', ['category' => $category]);
    }
}
