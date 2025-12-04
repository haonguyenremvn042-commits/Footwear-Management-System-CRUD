<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductCategories\ProductCategoryServiceInterface;
use App\Services\ProductCategories\ProductCategoryService;

class ProductCategoryController extends Controller
{
    protected ProductCategoryServiceInterface $service;

    public function __construct(ProductCategoryServiceInterface $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json($this->service->getAll());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_name' => 'required|string|max:45',
            'description'   => 'nullable|string|max:255'
        ]);

        return response()->json($this->service->store($data));
    }

    /**
     * Display the specified resource.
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
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'category_name' => 'required|string|max:45',
            'description'   => 'nullable|string|max:255'
        ]);

        return response()->json($this->service->update($id, $data));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return response()->json([
            'success' => $this->service->delete($id)
        ]);
    }
}
