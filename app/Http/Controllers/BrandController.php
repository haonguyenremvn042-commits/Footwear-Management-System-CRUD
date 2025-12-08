<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrandRequest;
use App\Services\Brand\BrandServiceInterface;

class BrandController extends Controller
{
    /**
     * @var BrandServiceInterface
     */
    protected BrandServiceInterface $brandService;

    /**
     * Inject BrandServiceInterface.
     */
    public function __construct(BrandServiceInterface $brandService)
    {
        $this->brandService = $brandService;
    }

    /**
     * Display all brands with optional search.
     */
    public function index()
    {
        $search = request('search');
        $perPage = request('per_page', 10);
        
        $brands = $this->brandService->getAll($search, $perPage);

        return view('admin.brand.index', compact('brands'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.brand.create');
    }

    /**
     * Store a new brand.
     */
    public function store(BrandRequest $request)
    {
        $this->brandService->create($request->validated());

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Brand created successfully');
    }

    /**
     * Show edit form.
     */
    public function edit(int $id)
    {
        $brand = $this->brandService->find($id);

        return view('admin.brand.edit', compact('brand'));
    }

    /**
     * Update existing brand.
     */
    public function update(BrandRequest $request, int $id)
    {
        $this->brandService->update($id, $request->validated());

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Brand updated successfully');
    }

    /**
     * Delete brand.
     */
    public function destroy(int $id)
    {
        $this->brandService->delete($id);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Brand deleted successfully');
    }
}
