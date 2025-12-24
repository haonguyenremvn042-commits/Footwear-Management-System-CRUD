<?php

namespace App\Http\Controllers;

use App\Http\Requests\BrandRequest;
use App\Services\Brand\BrandServiceInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class BrandController extends Controller
{
    /**
     * @var BrandServiceInterface
     */
    protected BrandServiceInterface $brandService;

    /**
     * Inject BrandServiceInterface.
     *
     * @param BrandServiceInterface $brandService
     */
    public function __construct(BrandServiceInterface $brandService)
    {
        $this->brandService = $brandService;
    }

    /**
     * Display all brands with optional search.
     *
     * @return View
     */
    public function index(): View
    {
        $search = request('search');
        $perPage = request('per_page', 10);

        $brands = $this->brandService->getAll($search, $perPage);

        return view('admin.brand.index', compact('brands'));
    }

    /**
     * Show create form.
     *
     * @return View
     */
    public function create(): View
    {
        return view('admin.brand.create');
    }

    /**
     * Store a new brand.
     *
     * @param BrandRequest $request
     * @return RedirectResponse
     */
    public function store(BrandRequest $request): RedirectResponse
    {
        $this->brandService->create($request->validated());

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Brand created successfully');
    }

    /**
     * Show edit form.
     *
     * @param int $id
     * @return View
     */
    public function edit(int $id): View
    {
        $brand = $this->brandService->find($id);

        return view('admin.brand.edit', compact('brand'));
    }

    /**
     * Update existing brand.
     *
     * @param BrandRequest $request
     * @param int $id
     * @return RedirectResponse
     */
    public function update(BrandRequest $request, int $id): RedirectResponse
    {
        $this->brandService->update($id, $request->validated());

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Brand updated successfully');
    }

    /**
     * Delete brand.
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->brandService->delete($id);

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Brand deleted successfully');
    }
}
