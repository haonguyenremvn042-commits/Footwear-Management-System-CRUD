@extends('layout.admin')

@section('content')
<div class="max-w-3xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-6">Thêm thương hiệu mới</h1>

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

    {{-- Form --}}
    <form action="{{ route('admin.brands.store') }}" 
          method="POST" 
          class="bg-white p-6 rounded-xl shadow-lg space-y-6"
          data-single-submit="true">

        @csrf

        {{-- Brand Name --}}
        <div>
            <label class="block font-medium mb-1">
                Tên thương hiệu <span class="text-red-600">*</span>
            </label>
            <input 
                type="text" 
                name="brand_name" 
                value="{{ old('brand_name') }}"
                placeholder="Nhập tên thương hiệu..."
                class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300"
                required>
        </div>

        {{-- Description --}}
        <div>
            <label class="block font-medium mb-1">Mô tả thương hiệu</label>
            <textarea 
                name="description"
                rows="4"
                placeholder="Nhập mô tả thương hiệu..."
                class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300"
            >{{ old('description') }}</textarea>
        </div>

        {{-- Status --}}
        <div>
            <label class="block font-medium mb-1">Trạng thái</label>
            <select name="status" 
                    class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-300">
                <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Hiển thị</option>
                <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Ẩn</option>
            </select>
        </div>

        {{-- Buttons --}}
        <div class="flex gap-3 pt-2">
            <button 
                class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Lưu
            </button>

            <a href="{{ route('admin.brands.index') }}" 
               class="px-5 py-2 border rounded-lg hover:bg-gray-100 transition">
                Hủy
            </a>
        </div>

    </form>

</div>
@endsection
