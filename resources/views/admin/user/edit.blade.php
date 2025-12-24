@extends('layout.admin')

@section('title', 'Chỉnh sửa người dùng')

@section('content')
<div class="p-6">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-semibold">Chỉnh sửa người dùng</h2>
                <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600 hover:underline">← Quay lại danh sách</a>
            </div>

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

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @csrf
                @method('PUT')

                <div class="md:col-span-2">
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Họ và tên</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu <span class="text-xs text-gray-400">(để trống nếu không đổi)</span></label>
                            <input type="password" name="password" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Xác nhận mật khẩu</label>
                            <input type="password" name="password_confirmation" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Vai trò</label>
                            <select name="role" class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200" required>
                                <option value="">-- Chọn vai trò --</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>Staff</option>
                                <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>Customer</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end space-x-3">
                        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Hủy</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Lưu thay đổi</button>
                    </div>
                </div>

                <aside class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-sm font-medium text-gray-600 mb-2">Thông tin</h3>

                    <div class="text-sm text-gray-700 space-y-2">
                        <div>
                            <div class="text-xs text-gray-500">Tạo lúc</div>
                            <div class="font-medium">{{ $user->created_at ? $user->created_at->setTimezone(config('app.timezone'))->format('d/m/Y H:i:s') : '-' }}</div>
                        </div>

                        <div>
                            <div class="text-xs text-gray-500">Cập nhật</div>
                            <div class="font-medium">{{ $user->updated_at ? $user->updated_at->setTimezone(config('app.timezone'))->format('d/m/Y H:i:s') : '-' }}</div>
                        </div>

                        <div>
                            <div class="text-xs text-gray-500">Trạng thái</div>
                            <div class="font-medium">{{ $user->status ?? 'active' }}</div>
                        </div>
                    </div>
                </aside>
            </form>
        </div>
    </div>
</div>
@endsection
