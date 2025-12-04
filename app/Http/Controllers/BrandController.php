<?php

namespace App\Http\Controllers;

use App\Http\Requests\Brand\BrandRequest;
use App\Services\Brand\BrandServiceInterface;

class BrandController extends Controller
{
    protected $brandService;

    public function __construct(BrandServiceInterface $brandService)
    {
        $this->brandService = $brandService;
    }

    public function index()
    {
        $brands = $this->brandService->getAll();
        return view('brands.index', compact('brands'));
    }

    public function store(BrandRequest $request)
    {
        $this->brandService->store($request->validated());
        return redirect()->back()->with('success', 'Brand created successfully');
    }

    public function update(BrandRequest $request, $id)
    {
        $this->brandService->update($id, $request->validated());
        return redirect()->back()->with('success', 'Brand updated successfully');
    }

    public function destroy($id)
    {
        $this->brandService->delete($id);
        return redirect()->back()->with('success', 'Brand deleted successfully');
    }
}
