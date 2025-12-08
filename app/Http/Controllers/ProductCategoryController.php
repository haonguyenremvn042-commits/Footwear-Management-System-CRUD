<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductCategories\ProductCategoryServiceInterface;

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
    * @return mixed
     */
    public function index()
    {
        // Web: support search + pagination; API: return json
        request()->validate([
            'search' => 'nullable|string',
            'per_page' => 'nullable|integer|min:1'
        ]);

        $search = request()->query('search', null);
        $perPage = (int) request()->query('per_page', 10);

        $categories = $this->service->paginate(['search' => $search], $perPage);

        if (request()->wantsJson()) {
            return response()->json($categories);
        }

        return view('admin.category.index', ['categories' => $categories, 'search' => $search]);
    }

    /**
     * Store a newly created product category.
     *
    * Validates request data and delegates creation logic to the service layer.
    * Returns JSON for API requests or redirects for web requests.
    *
    * @param Request $request
    * @return mixed
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_name' => 'required|string|max:45',
            'description'   => 'nullable|string|max:255'
        ]);

        $category = $this->service->store($data);

        if ($request->wantsJson()) {
            return response()->json($category);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category created');
    }

    /**
     * Display the specified product category.
     *
    * If not found, returns a 404 JSON response when requested.
    *
    * @param string $id
    * @return mixed
     */
    public function show(string $id)
    {
        $category = $this->service->find($id);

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
    * @param Request $request
    * @param string $id
    * @return mixed
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'category_name' => 'required|string|max:45',
            'description'   => 'nullable|string|max:255'
        ]);

        $updated = $this->service->update($id, $data);

        if ($request->wantsJson()) {
            return response()->json($updated);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category updated');
    }

    /**
     * Remove the specified product category.
     *
    * Returns a success flag indicating whether the deletion was successful.
    * Responds with JSON for API consumers or redirects for web UI.
    *
    * @param string $id
    * @return mixed
     */
    public function destroy(string $id)
    {
        $deleted = $this->service->delete($id);

        if (request()->wantsJson()) {
            return response()->json(['success' => $deleted]);
        }

        return redirect()->route('admin.categories.index')->with('success', $deleted ? 'Category deleted' : 'Category not found');
    }

    /**
     * Show the form to create a new category (web).
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Show the form to edit an existing category (web).
     */
    public function edit(string $id)
    {
        $category = $this->service->find($id);

        if (!$category) {
            abort(404);
        }

        return view('admin.category.edit', ['category' => $category]);
    }
}
