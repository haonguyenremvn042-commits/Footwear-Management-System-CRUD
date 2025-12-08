<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Services\Customer\CustomerServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomersController extends Controller
{
    protected CustomerServiceInterface $customerService;

    /**
     * Inject CustomerServiceInterface to handle business logic.
     *
     * @param CustomerServiceInterface $customerService
     */
    public function __construct(CustomerServiceInterface $customerService)
    {
        $this->customerService = $customerService;
    }

    /**
     * Display a listing of customers with optional search and pagination.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        // Optional search keyword
        $search = $request->input('search', null);
        // Optional gender filter (male|female|other)
        $gender = $request->input('gender', null);

        // Pagination size (default: 10 items per page)
        $perPage = (int) $request->input('per_page', 10);

        // Retrieve paginated customers from service with optional gender filter
        $customers = $this->customerService->getAll($search, $perPage, $gender);

        return view('admin.customer.index', [
            'customers' => $customers,
            'selectedGender' => $gender,
        ]);
    }

    /**
     * Show the form for creating a new customer.
     *
     * @return View
     */
    public function create(): View
    {
        // Only returns empty form view, no extra data needed
        return view('admin.customer.create', []);
    }

    /**
     * Store a newly created customer using validated request data.
     *
     * @param StoreCustomerRequest $request
     * @return RedirectResponse
     */
    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        // Validation handled by StoreCustomerRequest
        $this->customerService->create($request->validated());

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer created!');
    }

    /**
     * Display a specific customer by ID.
     *
     * @param int $id
     * @return View
     */
    public function show(int $id): View
    {
        // Fetch customer from service
        $customer = $this->customerService->findById($id);

        return view('admin.customer.show', ['customer' => $customer]);
    }

    /**
     * Show the form for editing a customer.
     *
     * @param int $id
     * @return View
     */
    public function edit(int $id): View
    {
        // Retrieve the customer for editing
        $customer = $this->customerService->findById($id);

        return view('admin.customer.edit', ['customer' => $customer]);
    }

    /**
     * Update a customer with validated request data.
     *
     * @param UpdateCustomerRequest $request
     * @param int $id
     * @return RedirectResponse
     */
    public function update(UpdateCustomerRequest $request, int $id): RedirectResponse
    {
        // Validation handled by UpdateCustomerRequest
        $this->customerService->update($id, $request->validated());

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer updated!');
    }

    /**
     * Delete a customer.
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        // Perform deletion via service
        $this->customerService->delete($id);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer deleted!');
    }
}
