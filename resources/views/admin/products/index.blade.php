@extends('layout.admin')

@section('content')

<div class="p-6">

    {{-- Page Title --}}
    <h1 class="text-3xl font-bold mb-4">Sản phẩm</h1>

    {{-- Search + Add --}}
    <div class="flex justify-between items-center mb-4">

        <form class="flex items-center space-x-2" method="GET">
            <input
                type="text"
                name="search"
                placeholder="Search product..."
                value="{{ request('search') }}"
                class="border border-gray-300 rounded-lg px-4 py-2 w-64 focus:ring focus:ring-blue-200"
            >
            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
            <input type="hidden" name="brand_id" value="{{ request('brand_id') }}">
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tìm kiếm
            </button>
        </form>

        <a href="{{ route('admin.products.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
            + Thêm sản phẩm
        </a>
    </div>

    {{-- Products Table --}}
    <div class="bg-white shadow-lg rounded-xl overflow-hidden">
        <table class="w-full text-left">

            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Hình ảnh</th>
                    <th class="px-4 py-3">Tên sản phẩm</th>
                    <th class="px-4 py-3">Mã sản phẩm</th>
                    <th class="px-4 py-3">
                        Danh mục
                        <form method="GET" class="mt-2">
                            <input type="hidden" name="search" value="{{ request('search') }}">
                            <input type="hidden" name="brand_id" value="{{ request('brand_id') }}">
                            <select name="category_id" onchange="this.form.submit()" class="w-full border rounded px-2 py-1 text-sm">
                                <option value="">Tất cả</option>
                                @foreach($categories as $c)
                                    <option value="{{ $c->category_id }}" {{ request('category_id') == $c->category_id ? 'selected' : '' }}>{{ $c->category_name }}</option>
                                @endforeach
                            </select>
                        </form>
                    </th>
                    <th class="px-4 py-3">
                        Thương hiệu
                        <form method="GET" class="mt-2">
                            <input type="hidden" name="search" value="{{ request('search') }}">
                            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                            <select name="brand_id" onchange="this.form.submit()" class="w-full border rounded px-2 py-1 text-sm">
                                <option value="">Tất cả</option>
                                @foreach($brands as $b)
                                    <option value="{{ $b->brand_id }}" {{ request('brand_id') == $b->brand_id ? 'selected' : '' }}>{{ $b->brand_name }}</option>
                                @endforeach
                            </select>
                        </form>
                    </th>
                    <th class="px-4 py-3">Tồn kho</th>
                    <th class="px-4 py-3">Giá bán</th>
                    <th class="px-4 py-3">Giá nhập</th>
                    <th class="px-4 py-3">Màu sắc</th>
                    <th class="px-4 py-3">Size</th>
                    <th class="px-4 py-3">Ngày tạo</th>
                    <th class="px-4 py-3 text-center">Hành động</th>
                </tr>
            </thead>

            <tbody>
                @foreach($products as $product)
                <tr class="border-b hover:bg-gray-50 transition">

                    {{-- ID --}}
                    <td class="px-4 py-3">{{ $product->product_id }}</td>

                    {{-- Image --}}
                    <td>
                        <img src="{{ $product->mainImage
                        ? asset('storage/' . $product->mainImage->image_path)
                        : asset('images/no-image.png') }}" width="50">
                    </td>
                    {{-- Name --}}
                    <td class="px-4 py-3 font-medium">
                        {{ $product->product_name }}
                    </td>

                    {{-- SKU --}}
                    <td class="px-4 py-3">{{ $product->sku }}</td>

                    {{-- Category --}}
                    <td class="px-4 py-3">
                        {{ $product->category->category_name ?? 'N/A' }}
                    </td>

                    {{-- Brand --}}
                    <td class="px-4 py-3">
                        {{ $product->brand->brand_name ?? 'N/A' }}
                    </td>

                    {{-- Stock --}}
                    <td class="px-4 py-3">{{ $product->stock }}</td>

                    {{-- Price --}}
                    <td class="px-4 py-3 text-green-600 font-semibold">
                        {{ number_format($product->price, 0) }} ₫
                    </td>

                    {{-- Import Price --}}
                    <td class="px-4 py-3 text-gray-700">
                        {{ $product->import_price ? number_format($product->import_price, 0) . ' ₫' : '—' }}
                    </td>

                    {{-- Color --}}
                    <td class="px-4 py-3">
                        {{ $product->color ?? '—' }}
                    </td>

                    {{-- Size --}}
                    <td class="px-4 py-3">
                        <!-- {{ $product->size ?? '—' }} -->
                        @if($product->sizes->isNotEmpty())
                            {{ $product->sizes->pluck('size_value')->join(', ') }}
                        @else
                            —
                        @endif
                    </td>

                    {{-- Created At --}}
                    <td class="px-4 py-3">
                        {{ $product->created_at->format('d/m/Y')}}
                    </td>

                    {{-- Actions --}}
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center space-x-3">

                            {{-- Edit --}}
                            <a href="{{ route('admin.products.edit', $product->product_id) }}"
                               class="px-3 py-1 bg-yellow-400 text-white text-sm rounded-lg hover:bg-yellow-500">
                                Edit
                            </a>

                            {{-- Delete --}}
                            <form method="POST"
                                  action="{{ route('admin.products.destroy', $product->product_id) }}"
                                  onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')

                                <button class="px-3 py-1 bg-red-500 text-white text-sm rounded-lg hover:bg-red-600">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4 flex justify-center">
        {{ $products->links('vendor.pagination.numbers') }}
    </div>

</div>

@endsection
