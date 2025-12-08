@extends('layout.admin')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-6">

    <h2 class="text-2xl font-bold mb-6">Edit Product</h2>

    <form action="{{ route('admin.products.update', $product->product_id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6 bg-white shadow-md rounded-lg p-6">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Left Content -->
            <div class="md:col-span-2 space-y-5">

                {{-- Product Name --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Product Name</label>
                    <input type="text"
                           name="product_name"
                           value="{{ old('product_name', $product->product_name) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Description</label>
                    <textarea name="description"
                              rows="4"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">{{ old('description', $product->description) }}</textarea>
                </div>

                {{-- Price --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Price</label>
                    <input type="number"
                           step="0.01"
                           name="price"
                           value="{{ old('price', $product->price) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
                </div>

                {{-- Stock --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Stock</label>
                    <input type="number"
                           name="stock"
                           min="0"
                           value="{{ old('stock', $product->stock) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
                </div>

                {{-- Category --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Category</label>
                    <select name="category_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-white focus:ring focus:ring-blue-300">
                        <option value="">-- Choose Category --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->category_id }}"
                                {{ $cat->category_id == $product->category_id ? 'selected' : '' }}>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Brand --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Brand</label>
                    <select name="brand_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-white focus:ring focus:ring-blue-300">
                        <option value="">-- Choose Brand --</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->brand_id }}"
                                {{ $brand->brand_id == $product->brand_id ? 'selected' : '' }}>
                                {{ $brand->brand_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Sizes --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Sizes</label>
                    <select name="sizes[]" class="form-control w-full border rounded-lg px-4 py-2 h-40" multiple>
                        @foreach ($sizes as $size)
                            <option 
                                value="{{ $size->size_id }}"
                                {{ in_array($size->size_id, $product->sizes->pluck('size_id')->toArray()) ? 'selected' : '' }}
                            >
                                {{ $size->size_value }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <!-- Right Content -->
            <div class="space-y-5">

                {{-- Current Images --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Current Images</label>

                    <div class="flex flex-wrap gap-3">
                        @foreach($product->images as $img)
                            <div class="w-24 h-24 border rounded-lg overflow-hidden shadow-sm relative">
                                <img src="{{ asset('storage/' . $img->image_path) }}"
                                     class="w-full h-full object-cover">
                                <label class="absolute top-1 right-1 bg-white rounded px-1 text-xs">
                                    <input type="checkbox" name="remove_images[]" value="{{ $img->image_id }}">
                                    Del
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Upload New Images --}}
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Upload New Images</label>
                    <input type="file"
                           name="image[]"
                           multiple
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-white focus:ring focus:ring-blue-300">
                </div>

            </div>
        </div>

        {{-- Buttons --}}
        <div class="flex gap-3 pt-4">
            <button class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                Save Changes
            </button>

            <a href="{{ route('admin.products.index') }}"
               class="bg-gray-400 text-white px-5 py-2 rounded-lg hover:bg-gray-500">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
