@extends('layout.admin')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">

    <!-- Title -->
    <h1 class="text-3xl font-bold mb-6 flex items-center gap-2">
        <span class="text-gray-700">Chỉnh sửa danh mục</span>
    </h1>

    <!-- Error -->
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 shadow-sm animate-fade-in">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <form 
        action="{{ route('admin.categories.update', $category->category_id) }}" 
        method="POST"
        class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 animate-fade-in"
        data-prevent-multiple-submit
    >
        @csrf
        @method('PUT')

        <!-- Tên danh mục -->
        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-1">Tên danh mục</label>
            <input 
                type="text"
                name="category_name"
                value="{{ old('category_name', $category->category_name) }}"
                class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                required
            />
        </div>

        <!-- Mô tả -->
        <div class="mb-5">
            <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
            <textarea
                name="description"
                rows="4"
                class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
            >{{ old('description', $category->description) }}</textarea>
        </div>

        <!-- Buttons -->
        <div class="flex gap-3">
            <button 
                type="submit"
                data-loading-text="Đang lưu..."
                class="px-6 py-2.5 bg-blue-600 text-white rounded-xl shadow hover:bg-blue-700 active:scale-95 transition">
                Lưu
            </button>

            <a 
                href="{{ route('admin.categories.index') }}"
                class="px-6 py-2.5 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-100 active:scale-95 transition">
                Hủy
            </a>
        </div>
    </form>
</div>

<!-- Simple fade animation -->
<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(6px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('form[data-prevent-multiple-submit]').forEach(form => {
            form.addEventListener('submit', event => {
                const submitButton = form.querySelector('button[type="submit"]');

                if (!submitButton || submitButton.disabled) {
                    return;
                }

                submitButton.disabled = true;
                submitButton.classList.add('opacity-70', 'cursor-not-allowed');
                submitButton.textContent = submitButton.dataset.loadingText || submitButton.textContent;
            });
        });
    });
</script>

@endsection
