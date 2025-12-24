@extends('layout.admin')

@section('content')

<div class="p-6">

    <h1 class="text-3xl font-bold mb-4">Orders</h1>
    <p class="text-gray-600 mb-8">Danh sách đơn hàng mới nhất với tìm kiếm theo tên khách hàng.</p>

    {{-- Search + Add --}}
    <div class="flex justify-between items-center mb-4 gap-4">


        <form class="flex items-center space-x-2" method="GET">
            <input
                type="text"
                name="keyword"
                placeholder="Tìm kiếm theo tên khách hàng..."
                value="{{ request('keyword') }}"
                class="border border-gray-300 rounded-lg px-4 py-2 flex-grow focus:ring focus:ring-blue-200"
            >
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tìm kiếm
            </button>
            @if(request('keyword'))
                <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                    Clear
                </a>
            @endif
        </form>

        <a href="{{ route('admin.orders.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 whitespace-nowrap">
            + Thêm đơn hàng
        </a>
    </div>

    <!-- Bảng Orders -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 font-semibold">ID</th>
                    <th class="px-4 py-3 font-semibold">Customer</th>
                    <th class="px-4 py-3 font-semibold">Phone</th>
                    <th class="px-4 py-3 font-semibold">Products</th>
                    <th class="px-4 py-3 font-semibold">Subtotal</th>
                    <th class="px-4 py-3 font-semibold">Discount</th>
                    <th class="px-4 py-3 font-semibold">Total</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold">Created At</th>
                    <th class="px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y text-gray-800">

                @forelse($orders as $order)
                <tr>
                    <td class="px-4 py-3 font-bold">{{ $order->order_id }}</td>

                    <td class="px-4 py-3 font-medium text-indigo-600">
                        {{ $order->customer_name }}
                    </td>

                    <td class="px-4 py-3">{{ $order->customer_phone ?? '—' }}</td>

                    <td class="px-4 py-3">
                        <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded">
                            {{ $order->orderItems->count() }} item(s)
                        </span>
                    </td>

                    <td class="px-4 py-3">
                        {{ number_format($order->orderItems->sum(fn($item) => $item->quantity * $item->price), 0, ',', '.') }} đ
                    </td>

                    <td class="px-4 py-3">
                        @if($order->discount)
                            <span class="inline-block px-2 py-1 bg-red-100 text-red-800 text-xs rounded">
                                @if($order->discount->type === 'percent')
                                    -{{ $order->discount->value }}%
                                @else
                                    -{{ number_format($order->discount->value, 0, ',', '.') }} đ
                                @endif
                            </span>
                        @else
                            <span class="text-gray-500">—</span>
                        @endif
                    </td>

                    <td class="px-4 py-3 font-semibold text-green-600">
                        {{ number_format($order->total_amount, 0, ',', '.') }} đ
                    </td>

                    <td class="px-4 py-3">
                        <span class="px-3 py-1 rounded-full text-white text-xs
                            @if($order->status === 'pending') bg-yellow-500
                            @elseif($order->status === 'paid') bg-blue-500
                            @elseif($order->status === 'shipping') bg-purple-500
                            @elseif($order->status === 'completed') bg-green-600
                            @else bg-red-500 @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>

                    <td class="px-4 py-3 text-gray-600 text-xs">
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </td>

                    <td class="px-4 py-3 flex space-x-2">

                        <a href="{{ route('admin.orders.edit', $order->order_id) }}"
                           class="px-3 py-1 bg-indigo-600 text-white rounded-lg text-xs hover:bg-indigo-700">
                            Edit
                        </a>

                        <form method="POST"
                              action="{{ route('admin.orders.destroy', $order->order_id) }}"
                              data-confirm="Are you sure you want to delete this order?">
                            @csrf
                            @method('DELETE')
                            <button class="px-3 py-1 bg-red-600 text-white rounded-lg text-xs hover:bg-red-700">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="px-4 py-3 text-center text-gray-500">
                        @if(request('keyword'))
                            No orders found for "{{ request('keyword') }}"
                        @else
                            No orders found
                        @endif
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4 flex justify-center">
        {{ $orders->links('vendor.pagination.numbers') }}
    </div>

</div>

@endsection
