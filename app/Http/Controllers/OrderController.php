<?php

namespace App\Http\Controllers;

use App\Services\Order\OrderServiceInterface;
use App\Models\Product;
use App\Models\Discount;
use App\Models\Size;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Requests\StoreOrderRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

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
     * @return View
     */
    public function index(Request $request): View
    {
        $searchKeyword = $request->input('keyword');

        $paginatedOrders = $this->orderService->getAllOrders($searchKeyword, 10);

        return view('admin.order.index', ['orders' => $paginatedOrders]);
    }

    /**
     * Show form for creating a new order.
     *
     * @return View
     */
    public function create(): View
    {
        $allProducts = Product::all();
        $availableDiscounts = Discount::all();
        $availableSizes = Size::all();

        return view('admin.order.create', [
            'products' => $allProducts,
            'discounts' => $availableDiscounts,
            'sizes' => $availableSizes,
        ]);
    }

    /**
     * Store a newly created order in the database.
     *
     * @param StoreOrderRequest $request
     * @return RedirectResponse
     */
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        try {
            $this->orderService->createOrder($request->validated());
        } catch (Throwable $th) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['order' => $th->getMessage()])
                ->with('error', 'Không thể tạo đơn hàng. Vui lòng thử lại.');
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order created successfully');
    }

    /**
     * Show edit form for an existing order.
     *
     * @param int $orderId
     * @return View
     */
    public function edit(int $orderId): View
    {
        $editingOrder = $this->orderService->getOrder($orderId);
        $allProducts = Product::all();
        $availableDiscounts = Discount::all();
        $availableSizes = Size::all();

        return view('admin.order.edit', [
            'order' => $editingOrder,
            'products' => $allProducts,
            'discounts' => $availableDiscounts,
            'sizes' => $availableSizes,
        ]);
    }

    /**
     * Update an existing order record.
     *
     * @param UpdateOrderRequest $request
     * @param int $orderId
     * @return RedirectResponse
     */
    public function update(UpdateOrderRequest $request, int $orderId): RedirectResponse
    {
        try {
            $this->orderService->updateOrder($orderId, $request->validated());
        } catch (Throwable $th) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['order' => $th->getMessage()])
                ->with('error', 'Không thể cập nhật đơn hàng. Vui lòng kiểm tra lại.');
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order updated');
    }

    /**
     * Delete an order from storage.
     *
     * @param int $orderId
     * @return RedirectResponse
     */
    public function destroy(int $orderId): RedirectResponse
    {
        $this->orderService->deleteOrder($orderId);

        return back()->with('success', 'Order deleted');
    }
}
