@extends('layout.admin')

@section('content')
<div class="max-w-3xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">Chỉnh sửa thương hiệu</h1>

    {{-- Error Alert --}}
    @if($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('admin.brands.update', $brand->brand_id) }}" 
          method="POST" 
          class="bg-white p-6 rounded-xl shadow-lg space-y-6 transition-all duration-300 hover:shadow-xl"
          data-single-submit="true">

        @csrf
        @method('PUT')

        {{-- Brand Name --}}
        <div>
            <label class="block font-medium mb-1">Tên thương hiệu <span class="text-red-600">*</span></label>
            <input 
                type="text" 
                name="brand_name" 
                value="{{ old('brand_name', $brand->brand_name) }}"
                placeholder="Nhập tên thương hiệu..."
                class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
                required>
        </div>
        {{-- Description --}}
        <div>
            <label class="block font-medium mb-1">Mô tả thương hiệu</label>
            <textarea 
                name="description"
                rows="4"
                placeholder="Nhập mô tả thương hiệu..."
                class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition"
            >{{ old('description', $brand->description) }}</textarea>
        </div>

        {{-- Status --}}
        <div>
            <label class="block font-medium mb-1">Trạng thái</label>
            <select name="status" 
                class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition">
                <option value="1" {{ old('status', $brand->status) == 1 ? 'selected' : '' }}>Hiển thị</option>
                <option value="0" {{ old('status', $brand->status) == 0 ? 'selected' : '' }}>Ẩn</option>
            </select>
        </div>

        {{-- Buttons --}}
        <div class="flex gap-3 pt-2">
            <button 
                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 active:scale-95 transition-all shadow">
                Cập nhật
            </button>

            <a href="{{ route('admin.brands.index') }}" 
               class="px-6 py-2 border border-gray-400 rounded-lg hover:bg-gray-100 active:scale-95 transition-all">
                Quay lại
            </a>
        </div>

    </form>

</div>
@endsection
