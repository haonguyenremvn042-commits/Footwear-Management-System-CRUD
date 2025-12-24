@extends('layout.admin')

@section('content')

<div class="p-6">

    <h1 class="text-3xl font-bold mb-4">Edit Order #{{ $order->order_id }}</h1>
    <p class="text-gray-600 mb-8">Cập nhật thông tin đơn hàng với sản phẩm và mã giảm giá.</p>

    <div class="bg-white shadow-lg rounded-xl p-6">

        <form action="{{ route('admin.orders.update', $order->order_id) }}"
              method="POST"
              class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf
            @method('PUT')

            <!-- Customer Name -->
            <div>
                <label class="block text-sm font-medium">Customer Name <span class="text-red-500">*</span></label>
                <input type="text" name="customer_name" required
                    value="{{ old('customer_name', $order->customer_name) }}"
                    class="w-full p-2 border rounded-lg mt-1 @error('customer_name') border-red-500 @enderror">
                @error('customer_name')
                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label class="block text-sm font-medium">Phone</label>
                <input type="text" name="customer_phone"
                    value="{{ old('customer_phone', $order->customer_phone) }}"
                    class="w-full p-2 border rounded-lg mt-1 @error('customer_phone') border-red-500 @enderror">
                @error('customer_phone')
                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Address -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium">Address</label>
                <input type="text" name="customer_address"
                    value="{{ old('customer_address', $order->customer_address) }}"
                    class="w-full p-2 border rounded-lg mt-1 @error('customer_address') border-red-500 @enderror">
                @error('customer_address')
                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Discount Code -->
            <div>
                <label class="block text-sm font-medium">Discount Code</label>
                <select name="discount_id" id="discount-select" class="w-full p-2 border rounded-lg mt-1">
                    <option value="">-- No Discount --</option>
                    @foreach($discounts as $discount)
                        <option value="{{ $discount->discount_id }}" data-discount-type="{{ $discount->type }}" data-discount-value="{{ $discount->value }}"
                            @selected(old('discount_id', $order->discount_id) == $discount->discount_id)>
                            {{ $discount->name }} 
                            @if($discount->type === 'percent')
                                ({{ $discount->value }}%)
                            @else
                                ({{ number_format($discount->value, 0, ',', '.') }} đ)
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Payment Method -->
            <div>
                <label class="block text-sm font-medium">Payment Method <span class="text-red-500">*</span></label>
                <select name="payment_method" required class="w-full p-2 border rounded-lg mt-1 @error('payment_method') border-red-500 @enderror">
                    <option value="">-- Select Payment Method --</option>
                    <option value="cod" @selected(old('payment_method', $order->payment_method) === 'cod')>COD</option>
                    <option value="bank" @selected(old('payment_method', $order->payment_method) === 'bank')>Bank Transfer</option>
                    <option value="momo" @selected(old('payment_method', $order->payment_method) === 'momo')>Momo</option>
                    <option value="credit" @selected(old('payment_method', $order->payment_method) === 'credit')>Credit Card</option>
                </select>
                @error('payment_method')
                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium">Order Status <span class="text-red-500">*</span></label>
                <select name="status" required class="w-full p-2 border rounded-lg mt-1 @error('status') border-red-500 @enderror">
                    <option value="">-- Select Status --</option>
                    <option value="pending" @selected(old('status', $order->status) === 'pending')>Pending</option>
                    <option value="paid" @selected(old('status', $order->status) === 'paid')>Paid</option>
                    <option value="shipping" @selected(old('status', $order->status) === 'shipping')>Shipping</option>
                    <option value="completed" @selected(old('status', $order->status) === 'completed')>Completed</option>
                    <option value="cancelled" @selected(old('status', $order->status) === 'cancelled')>Cancelled</option>
                </select>
                @error('status')
                    <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Products Section -->
            <div class="md:col-span-2">
                <h3 class="text-lg font-bold mb-4">Select Products <span class="text-red-500">*</span></h3>
                
                <div id="products-container" class="space-y-4">
                    @forelse($order->orderItems as $index => $item)
                        <div class="product-item bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <div class="grid grid-cols-1 md:grid-cols-7 gap-3">
                                <div>
                                    <label class="text-xs font-semibold">Product</label>
                                    <select name="products[{{ $index }}][variant_id]" class="product-select w-full p-2 border rounded text-sm" required>
                                        <option value="">-- Select Product --</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->product_id }}" data-price="{{ $product->price }}" data-name="{{ $product->product_name }}"
                                                @selected($item->variant_id == $product->product_id)>
                                                {{ $product->product_name }} - {{ number_format($product->price, 0, ',', '.') }} đ
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold">Size Giày</label>
                                    <select name="products[{{ $index }}][size_id]" class="size-select w-full p-2 border rounded text-sm">
                                        <option value="">-- Select Size --</option>
                                        @foreach($sizes as $size)
                                            <option value="{{ $size->size_id }}" @selected(old("products.$index.size_id") ?? null)>{{ $size->size_value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold">Quantity</label>
                                    <input type="number" name="products[{{ $index }}][quantity]" class="quantity-input w-full p-2 border rounded text-sm" min="1" value="{{ $item->quantity }}" required>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold">Price</label>
                                    <input type="number" name="products[{{ $index }}][price]" class="price-input w-full p-2 border rounded text-sm bg-gray-200" step="0.01" value="{{ $item->price }}" readonly>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold">Subtotal</label>
                                    <div class="subtotal-display w-full p-2 border rounded text-sm bg-blue-50 font-semibold">
                                        {{ number_format($item->quantity * $item->price, 0, ',', '.') }} đ
                                    </div>
                                </div>
                                <div class="flex items-end">
                                    <button type="button" class="remove-product w-full px-3 py-2 bg-red-500 text-white text-sm rounded hover:bg-red-600">Remove</button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="product-item bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <div class="grid grid-cols-1 md:grid-cols-7 gap-3">
                                <div>
                                    <label class="text-xs font-semibold">Product</label>
                                    <select name="products[0][variant_id]" class="product-select w-full p-2 border rounded text-sm" required>
                                        <option value="">-- Select Product --</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->product_id }}" data-price="{{ $product->price }}" data-name="{{ $product->product_name }}">
                                                {{ $product->product_name }} - {{ number_format($product->price, 0, ',', '.') }} đ
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold">Size Giày</label>
                                    <select name="products[0][size_id]" class="size-select w-full p-2 border rounded text-sm">
                                        <option value="">-- Select Size --</option>
                                        @foreach($sizes as $size)
                                            <option value="{{ $size->size_id }}">{{ $size->size_value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold">Quantity</label>
                                    <input type="number" name="products[0][quantity]" class="quantity-input w-full p-2 border rounded text-sm" min="1" value="1" required>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold">Price</label>
                                    <input type="number" name="products[0][price]" class="price-input w-full p-2 border rounded text-sm bg-gray-200" step="0.01" readonly>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold">Subtotal</label>
                                    <div class="subtotal-display w-full p-2 border rounded text-sm bg-blue-50 font-semibold">0 đ</div>
                                </div>
                                <div class="flex items-end">
                                    <button type="button" class="remove-product w-full px-3 py-2 bg-red-500 text-white text-sm rounded hover:bg-red-600">Remove</button>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                <button type="button" id="add-product" class="mt-4 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    + Add Product
                </button>
            </div>

            <!-- Order Summary -->
            <div class="md:col-span-2 bg-linear-to-r from-blue-50 to-indigo-50 p-6 rounded-lg border-2 border-blue-200">
                <h3 class="text-lg font-bold mb-4">Order Summary</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span>Subtotal:</span>
                        <span id="subtotal-display" class="font-semibold">{{ number_format($order->orderItems->sum(fn($item) => $item->quantity * $item->price), 0, ',', '.') }} đ</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>Discount:</span>
                        <span id="discount-display" class="font-semibold text-red-600">
                            @if($order->discount)
                                @if($order->discount->type === 'percent')
                                    {{ number_format(($order->orderItems->sum(fn($item) => $item->quantity * $item->price) * $order->discount->value) / 100, 0, ',', '.') }} đ
                                @else
                                    {{ number_format($order->discount->value, 0, ',', '.') }} đ
                                @endif
                            @else
                                0 đ
                            @endif
                        </span>
                    </div>
                    <div class="border-t-2 border-blue-300 pt-3 flex justify-between text-lg font-bold">
                        <span>Total:</span>
                        <span id="total-display" class="text-green-600">{{ number_format($order->total_amount, 0, ',', '.') }} đ</span>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="md:col-span-2 flex justify-end gap-4">
                <a href="{{ route('admin.orders.index') }}" class="px-5 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Update Order
                </button>
            </div>

        </form>

    </div>

</div>

<script>
const orderItemsCount = '{{ count($order->orderItems) }}';

document.addEventListener('DOMContentLoaded', function() {
    let productIndex = parseInt(orderItemsCount) || 1;
    
    const productsContainer = document.getElementById('products-container');
    const addProductBtn = document.getElementById('add-product');
    const discountSelect = document.getElementById('discount-select');

    function updateProductPrice(productItem) {
        const productSelect = productItem.querySelector('.product-select');
        const priceInput = productItem.querySelector('.price-input');
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        const price = selectedOption.dataset.price || 0;
        priceInput.value = price;
        updateCalculations();
    }

    function updateProductSubtotal(productItem) {
        const quantityInput = productItem.querySelector('.quantity-input');
        const priceInput = productItem.querySelector('.price-input');
        const subtotalDisplay = productItem.querySelector('.subtotal-display');
        
        const quantity = parseInt(quantityInput.value) || 0;
        const price = parseFloat(priceInput.value) || 0;
        const subtotal = quantity * price;
        
        subtotalDisplay.textContent = new Intl.NumberFormat('vi-VN', {
            style: 'currency',
            currency: 'VND',
        }).format(subtotal).replace('₫', 'đ').trim();
        
        updateCalculations();
    }

    function updateCalculations() {
        let grandSubtotal = 0;
        document.querySelectorAll('.product-item').forEach(item => {
            const quantity = parseInt(item.querySelector('.quantity-input').value) || 0;
            const price = parseFloat(item.querySelector('.price-input').value) || 0;
            grandSubtotal += quantity * price;
        });

        let discountAmount = 0;
        const selectedDiscount = discountSelect.options[discountSelect.selectedIndex];
        if (selectedDiscount.value) {
            const discountType = selectedDiscount.dataset.discountType;
            const discountValue = parseFloat(selectedDiscount.dataset.discountValue);
            
            if (discountType === 'percent') {
                discountAmount = (grandSubtotal * discountValue) / 100;
            } else {
                discountAmount = discountValue;
            }
        }

        const total = Math.max(0, grandSubtotal - discountAmount);

        document.getElementById('subtotal-display').textContent = 
            new Intl.NumberFormat('vi-VN', {style: 'currency', currency: 'VND'}).format(grandSubtotal).replace('₫', 'đ').trim();
        
        document.getElementById('discount-display').textContent = 
            new Intl.NumberFormat('vi-VN', {style: 'currency', currency: 'VND'}).format(discountAmount).replace('₫', 'đ').trim();
        
        document.getElementById('total-display').textContent = 
            new Intl.NumberFormat('vi-VN', {style: 'currency', currency: 'VND'}).format(total).replace('₫', 'đ').trim();
    }

    function removeProductItem(productItem) {
        productItem.remove();
        updateCalculations();
    }

    // Initial calculation
    updateCalculations();

    // Add product event
    addProductBtn.addEventListener('click', function() {
        const newProductItem = document.createElement('div');
        newProductItem.className = 'product-item bg-gray-50 p-4 rounded-lg border border-gray-200';
        newProductItem.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-7 gap-3">
                <div>
                    <label class="text-xs font-semibold">Product</label>
                    <select name="products[${productIndex}][variant_id]" class="product-select w-full p-2 border rounded text-sm" required>
                        <option value="">-- Select Product --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->product_id }}" data-price="{{ $product->price }}" data-name="{{ $product->product_name }}">
                                {{ $product->product_name }} - {{ number_format($product->price, 0, ',', '.') }} đ
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold">Size Giày</label>
                    <select name="products[${productIndex}][size_id]" class="size-select w-full p-2 border rounded text-sm">
                        <option value="">-- Select Size --</option>
                        @foreach($sizes as $size)
                            <option value="{{ $size->size_id }}">{{ $size->size_value }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold">Quantity</label>
                    <input type="number" name="products[${productIndex}][quantity]" class="quantity-input w-full p-2 border rounded text-sm" min="1" value="1" required>
                </div>
                <div>
                    <label class="text-xs font-semibold">Price</label>
                    <input type="number" name="products[${productIndex}][price]" class="price-input w-full p-2 border rounded text-sm bg-gray-200" step="0.01" readonly>
                </div>
                <div>
                    <label class="text-xs font-semibold">Subtotal</label>
                    <div class="subtotal-display w-full p-2 border rounded text-sm bg-blue-50 font-semibold">0 đ</div>
                </div>
                <div class="flex items-end">
                    <button type="button" class="remove-product w-full px-3 py-2 bg-red-500 text-white text-sm rounded hover:bg-red-600">Remove</button>
                </div>
            </div>
        `;

        productsContainer.appendChild(newProductItem);
        productIndex++;

        // Add event listeners to new item
        const productSelect = newProductItem.querySelector('.product-select');
        const quantityInput = newProductItem.querySelector('.quantity-input');
        const removeBtn = newProductItem.querySelector('.remove-product');

        productSelect.addEventListener('change', () => updateProductPrice(newProductItem));
        quantityInput.addEventListener('input', () => updateProductSubtotal(newProductItem));
        removeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            removeProductItem(newProductItem);
        });
    });

    // Discount change event
    discountSelect.addEventListener('change', updateCalculations);

    // Product select and quantity change events for initial products
    document.querySelectorAll('.product-select').forEach(select => {
        select.addEventListener('change', function() {
            updateProductPrice(this.closest('.product-item'));
        });
    });

    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('input', function() {
            updateProductSubtotal(this.closest('.product-item'));
        });
    });

    document.querySelectorAll('.remove-product').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            removeProductItem(this.closest('.product-item'));
        });
    });
});
</script>

@endsection