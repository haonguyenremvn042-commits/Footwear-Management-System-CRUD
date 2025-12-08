@extends('layout.admin')

@section('content')

<div class="p-6">
    {{-- Page Title --}}
    <h1 class="text-3xl font-bold mb-4">Người dùng</h1>

    {{-- Search + Add --}}
    <div class="flex justify-between items-center mb-4">


        <form class="flex items-center space-x-2" method="GET">
            <input
                type="text"
                name="keyword"
                placeholder="Tìm kiếm theo tên..."
                value="{{ request('keyword') }}"
                class="border border-gray-300 rounded-lg px-4 py-2 w-64 focus:ring focus:ring-blue-200"
            >
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tìm kiếm
            </button>
        </form>

        <a href="{{ route('admin.users.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
            + Thêm người dùng
        </a>
    </div>

    <!-- Table Wrapper -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">

        <table class="w-full text-left">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <!-- <th class="px-4 py-3 w-16">ID</th> -->
                    <th class="px-4 py-3">Tên</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3 w-32">
                        <form method="GET" id="role-filter-form">
                            <select name="role" class="border border-gray-300 rounded-lg px-2 py-1 text-sm" onchange="document.getElementById('role-filter-form').submit()">
                                <option value="">Chức vụ</option>
                                @foreach ($roles as $roleOption)
                                    <option value="{{ $roleOption }}" {{ $selectedRole == $roleOption ? 'selected' : '' }}>
                                        {{ ucfirst($roleOption) }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="keyword" value="{{ request('keyword') }}">
                        </form>
                    </th>
                    <th class="px-4 py-3 w-48">Ngày tạo</th>
                    <th class="px-4 py-3 text-center w-28">Hành động</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                    <tr class="border-b hover:bg-gray-50 transition">

                        <!-- <td class="px-4 py-3">{{ $user->id }}</td> -->

                        <td class="px-4 py-3 font-medium">
                            {{ $user->name }}
                        </td>

                        <td class="px-4 py-3">{{ $user->email }}</td>

                        <td class="px-4 py-3">
                            @php
                                $color = match($user->role) {
                                    'admin' => 'bg-red-500',
                                    'staff' => 'bg-yellow-500',
                                    default => 'bg-gray-500'
                                };
                            @endphp

                            <span class="text-white px-2 py-1 rounded text-sm {{ $color }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            {{ $user->created_at ? $user->created_at->setTimezone(config('app.timezone'))->format('d/m/Y H:i') : '-' }}
                        </td>

                        <td class="px-4 py-3 text-center">

                            <div class="flex justify-center space-x-2">

                                <!-- Edit -->
                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                   class="px-3 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 transition text-sm">
                                    Edit
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('admin.users.destroy', $user->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this user?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition text-sm">
                                        Delete
                                    </button>
                                </form>

                            </div>

                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-gray-500">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="mt-4 flex justify-center">
        {{ $users->links('vendor.pagination.numbers') }}
    </div>

</div>

@endsection
