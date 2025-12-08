@extends('layout.admin')

@section('content')
<div class="p-6">

    <h1 class="text-3xl font-bold mb-6">Thêm sản phẩm mới</h1>

    <form id="productForm"
          method="POST"
          action="{{ route('admin.products.store') }}"
          enctype="multipart/form-data"
          class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-white p-6 rounded-lg shadow">

        @csrf

        {{-- Product Name --}}
        <div>
            <label for="product_name" class="block font-medium mb-1">Tên sản phẩm <span class="text-red-500">*</span></label>
            <input type="text"
                   name="product_name"
                   id="product_name"
                   value="{{ old('product_name') }}"
                   placeholder="Nhập tên sản phẩm"
                   aria-invalid="@error('product_name') true @else false @enderror"
                   class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200 @error('product_name') border-red-500 @enderror">

            @error('product_name')
                <p class="text-red-500 text-sm mt-1" id="error-product_name">{{ $message }}</p>
            @enderror
        </div>

        {{-- SKU --}}
        <div>
            <label for="sku" class="block font-medium mb-1">SKU <span class="text-red-500">*</span></label>
            <input type="text"
                   name="sku"
                   id="sku"
                   value="{{ old('sku') }}"
                   placeholder="Ví dụ: SP001"
                   aria-invalid="@error('sku') true @else false @enderror"
                   class="w-full border rounded-lg px-4 py-2 @error('sku') border-red-500 @enderror">

            @error('sku')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Category --}}
        <div>
            <label for="category_id" class="block font-medium mb-1">Danh mục <span class="text-red-500">*</span></label>
            <select name="category_id"
                    id="category_id"
                    aria-invalid="@error('category_id') true @else false @enderror"
                    class="w-full border rounded-lg px-4 py-2 @error('category_id') border-red-500 @enderror">

                <option value="">-- Chọn danh mục --</option>

                @foreach ($categories as $c)
                    <option value="{{ $c->category_id }}" {{ old('category_id') == $c->category_id ? 'selected' : '' }}>
                        {{ $c->category_name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Brand --}}
        <div>
            <label for="brand_id" class="block font-medium mb-1">Thương hiệu</label>
            <select name="brand_id"
                    id="brand_id"
                    aria-invalid="@error('brand_id') true @else false @enderror"
                    class="w-full border rounded-lg px-4 py-2 @error('brand_id') border-red-500 @enderror">

                <option value="">-- Không chọn --</option>

                @foreach ($brands as $b)
                    <option value="{{ $b->brand_id }}" {{ old('brand_id') == $b->brand_id ? 'selected' : '' }}>
                        {{ $b->brand_name }}
                    </option>
                @endforeach
            </select>

            @error('brand_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Price --}}
        <div>
            <label for="price" class="block font-medium mb-1">Giá bán <span class="text-red-500">*</span></label>
            <input type="number"
                   name="price"
                   id="price"
                   step="0.01"
                   min="0"
                   value="{{ old('price') }}"
                   placeholder="0.00"
                   aria-invalid="@error('price') true @else false @enderror"
                   class="w-full border rounded-lg px-4 py-2 @error('price') border-red-500 @enderror">

            @error('price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Import Price --}}
        <div>
            <label for="import_price" class="block font-medium mb-1">Giá nhập</label>
            <input type="number"
                   name="import_price"
                   id="import_price"
                   step="0.01"
                   min="0"
                   value="{{ old('import_price') }}"
                   placeholder="0.00"
                   class="w-full border rounded-lg px-4 py-2 @error('import_price') border-red-500 @enderror">

            @error('import_price')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Stock --}}
        <div>
            <label for="stock" class="block font-medium mb-1">Số lượng</label>
            <input type="number"
                   name="stock"
                   id="stock"
                   min="0"
                   value="{{ old('stock') }}"
                   placeholder="0"
                   class="w-full border rounded-lg px-4 py-2 @error('stock') border-red-500 @enderror">

            @error('stock')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Color --}}
        <div>
            <label for="color" class="block font-medium mb-1">Màu sắc</label>
            <input type="text"
                   name="color"
                   id="color"
                   value="{{ old('color') }}"
                   placeholder="Ví dụ: Đỏ, xanh..."
                   class="w-full border rounded-lg px-4 py-2">
        </div>

        {{-- Size --}}
        <div>
            <label for="sizes" class="block font-medium mb-1">Kích thước</label>
            <select name="sizes[]" id="sizes" multiple
                    class="w-full border rounded-lg px-4 py-2 h-40">

                @foreach ($sizes as $s)
                    <option value="{{ $s->size_id }}"
                        {{ (collect(old('sizes'))->contains($s->size_id)) ? 'selected' : '' }}>
                        {{ $s->size_value }}
                    </option>
                @endforeach

            </select>

            <p class="text-sm text-gray-500 mt-1">Giữ Ctrl (Windows) hoặc Cmd (Mac) để chọn nhiều.</p>
        </div>

        {{-- Image Upload --}}
        <div>
            <label for="image" class="block font-medium mb-1">Ảnh sản phẩm</label>

            <input type="file"
                   name="image[]"
                   multiple
                   id="image"
                   accept="image/*"
                   class="w-full border rounded-lg px-4 py-2"
                   onchange="previewImage(event)">

            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <img id="imagePreview" class="mt-3 w-32 h-32 object-cover rounded hidden border">
        </div>

        {{-- Description - Full width --}}
        <div class="md:col-span-2">
            <label for="description" class="block font-medium mb-1">Mô tả</label>

            <textarea name="description"
                      id="description"
                      rows="4"
                      placeholder="Mô tả chi tiết sản phẩm..."
                      class="w-full border rounded-lg px-4 py-2">{{ old('description') }}</textarea>

            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Submit Button --}}
        <div class="md:col-span-2 flex justify-end">
            <button type="submit"
                    id="submitBtn"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Lưu sản phẩm
            </button>
        </div>

    </form>
</div>

{{-- JS Preview + Disable Submit --}}
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        }
    }

    document.getElementById('productForm').addEventListener('submit', function() {
        document.getElementById('submitBtn').disabled = true;
        document.getElementById('submitBtn').innerText = 'Đang lưu...';
    });
</script>

@endsection
