<?php

namespace App\Http\Controllers;

use App\Services\Order\OrderServiceInterface;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Service layer instance for handling business logic.
     *
     * @var OrderServiceInterface
     */
    protected $orderService;

    /**
     * Inject OrderServiceInterface.
     *
     * @param OrderServiceInterface $orderService
     */
    public function __construct(OrderServiceInterface $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Display list of orders.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $orders = $this->orderService->getAllOrders($request->search, 10);
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Show form for creating a new order.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.orders.create');
    }

    /**
     * Store a newly created order in the database.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'nullable|string|max:20',
            'customer_address' => 'nullable|string|max:255',
            'status' => 'in:pending,paid,shipping,completed,cancelled',
            'total_amount' => 'required|numeric|min:0',
            'payment_method' => 'in:cod,bank,momo,credit',
        ]);

        $this->orderService->createOrder($data);

        return redirect()->route('orders.index')->with('success', 'Order created successfully');
    }

    /**
     * Show edit form for an existing order.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $order = $this->orderService->getOrder($id);
        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Update an existing order record.
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'nullable|string|max:20',
            'customer_address' => 'nullable|string|max:255',
            'status' => 'in:pending,paid,shipping,completed,cancelled',
            'total_amount' => 'required|numeric|min:0',
            'payment_method' => 'in:cod,bank,momo,credit',
        ]);

        $this->orderService->updateOrder($id, $data);

        return redirect()->route('orders.index')->with('success', 'Order updated');
    }

    /**
     * Delete an order from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $this->orderService->deleteOrder($id);
        return back()->with('success', 'Order deleted');
    }
}
