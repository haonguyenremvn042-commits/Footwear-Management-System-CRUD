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
     * @param CustomerServiceInterface $customerService Service for customer operations.
     * @return void
     */
    public function __construct(CustomerServiceInterface $customerService)
    {
        $this->customerService = $customerService;
    }

    /**
     * Display a listing of customers with optional search and pagination.
     * @param Request $request The HTTP request containing query parameters.
     * @return View The view displaying the list of customers.
     */
    public function index(Request $request): View
    {
        // Optional search keyword
        $search = $request->input('search', null);

        // Optional gender filter
        $gender = $request->input('gender', null);

        // Pagination size
        $perPage = (int) $request->input('per_page', 10);

        // Retrieve paginated customers from service
        $customers = $this->customerService->getAll($search, $perPage, $gender);

        return view('admin.customer.index', [
            'customers' => $customers,
            'selectedGender' => $gender,
        ]);
    }

    /**
     * Show the form for creating a new customer.
     * @param Request $request The HTTP request object.
     * @return View The view displaying the customer creation form.
     */
    public function create(): View
    {
        return view('admin.customer.create');
    }

    /**
     * Store a newly created customer.
     * @param StoreCustomerRequest $request The validated request for storing a customer.
     * @return RedirectResponse Redirects to the customer index with a success message.
     */
    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $this->customerService->create($request->validated());

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer created!');
    }

    /**
     * Display a specific customer by ID.
     * @param int $id The ID of the customer to display.
     * @return View The view displaying the specific customer.
     */
    public function show(int $id): View
    {
        $customer = $this->customerService->findById($id);

        return view('admin.customer.show', ['customer' => $customer]);
    }

    /**
     * Show the form for editing a customer.
     * @param int $id The ID of the customer to edit.
     * @return View The view displaying the customer edit form.
     */
    public function edit(int $id): View
    {
        $customer = $this->customerService->findById($id);

        return view('admin.customer.edit', ['customer' => $customer]);
    }

    /**
     * Update a customer with validated request data.
     * @param UpdateCustomerRequest $request The validated request for updating a customer.
     * @param int $id The ID of the customer to update.
     * @return RedirectResponse Redirects to the customer index with a success message.
     */
    public function update(UpdateCustomerRequest $request, int $id): RedirectResponse
    {
        $this->customerService->update($id, $request->validated());

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer updated!');
    }

    /**
     * Delete a customer.
     * @param int $id The ID of the customer to delete.
     * @return RedirectResponse Redirects to the customer index with a success message.
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->customerService->delete($id);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer deleted!');
    }
}
