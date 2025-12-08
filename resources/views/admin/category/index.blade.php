@extends('layout.admin')
@section('content')

<div class="p-6">

    {{-- Page Title --}}
    <h1 class="text-3xl font-bold mb-4">Danh mục</h1>

    {{-- Search Bar + Add Button --}}
    <div class="flex justify-between items-center mb-4">

        {{-- Search Form --}}
        <form class="flex items-center space-x-2" method="GET" action="{{ route('admin.categories.index') }}">

            <input
                type="text"
                name="search"
                placeholder="Tìm kiếm theo tên danh mục..."
                value="{{ request('search') }}"
                class="border border-gray-300 rounded-lg px-4 py-2 w-64 focus:ring focus:ring-blue-200"
            >

            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tìm kiếm
            </button>
        </form>

        {{-- Add Button --}}
        <a href="{{ route('admin.categories.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
            + Danh mục
        </a>

    </div>

    {{-- Categories Table --}}
    <div class="bg-white shadow-lg rounded-xl overflow-hidden">
        <table class="w-full text-left">

            {{-- Table Header --}}
            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="px-4 py-3">Mã</th>
                    <th class="px-4 py-3">Tên danh mục</th>
                    <th class="px-4 py-3">Mô tả</th>
                    <th class="px-4 py-3 text-center">Chức năng</th>
                </tr>
            </thead>

            {{-- Table Body --}}
            <tbody>

                @forelse($categories as $category)
                    <tr class="border-b hover:bg-gray-50 transition">

                        {{-- ID --}}
                        <td class="px-4 py-3">{{ $category->category_id }}</td>

                        {{-- Name --}}
                        <td class="px-4 py-3">{{ $category->category_name }}</td>

                        {{-- Description --}}
                        <td class="px-4 py-3">{{ $category->description }}</td>

                        {{-- Actions --}}
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center space-x-3">

                                {{-- Edit Button --}}
                                <a href="{{ route('admin.categories.edit', $category->category_id) }}"
                                   class="px-3 py-1 text-sm bg-yellow-400 text-white rounded-lg hover:bg-yellow-500">
                                    Edit
                                </a>

                                {{-- Delete Button --}}
                                <form method="POST" action="{{ route('admin.categories.destroy', $category->category_id) }}"
                                      onsubmit="return confirm('Bạn chắc chắn muốn xóa danh mục này?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="px-3 py-1 text-sm bg-red-500 text-white rounded-lg hover:bg-red-600">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>
                @empty

                    <tr>
                        <td colspan="4" class="px-4 py-3 text-center text-gray-500">
                            Không có danh mục nào.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4 flex justify-center">
        <nav class="flex space-x-1">
            {{ $categories->links('vendor.pagination.numbers') }}
        </nav>
    </div>

</div>

@endsection
