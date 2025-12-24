@extends('layout.admin')

@section('title', 'Thêm người dùng')

@section('content')
<div class="container mx-auto py-8">
    <div class="max-w-lg mx-auto bg-white shadow rounded p-6">
        <h2 class="text-2xl font-semibold mb-4">Thêm người dùng mới</h2>

        @if(session('error'))
            <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-800">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-800">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 bg-yellow-50 border border-yellow-200">
                <ul class="list-disc pl-5 text-sm text-yellow-800">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Họ và tên</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Mật khẩu</label>
                <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Xác nhận mật khẩu</label>
                <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Vai trò</label>
                <select name="role" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Chọn vai trò --</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                </select>
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('admin.users.index') }}" class="text-gray-600">Hủy</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Tạo người dùng</button>
            </div>
        </form>
    </div>
</div>
@endsection
