@extends('layout.admin')
@section('content')

<div class="p-6">

    {{-- Page Title --}}
    <h1 class="text-3xl font-bold mb-4">Khách hàng</h1>

    {{-- Search Bar + Add Button --}}
    <div class="flex justify-between items-center mb-4">

        {{-- Search Form --}}
        <form class="flex items-center space-x-2" method="GET">
            <input
                type="text"
                name="search"
                placeholder="Tìm kiếm theo tên..."
                value="{{ request('search') }}"
                class="border border-gray-300 rounded-lg px-4 py-2 w-64 focus:ring focus:ring-blue-200"
            >
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tìm kiếm
            </button>
        </form>

        {{-- Add Customer Button --}}
        <a href="{{ route('admin.customers.create') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
            + Khách Hàng
        </a>
    </div>

    {{-- Customers Table --}}
    <div class="bg-white shadow-lg rounded-xl overflow-hidden">
        <table class="w-full text-left">

            {{-- Table Header --}}
            <thead class="bg-gray-100 border-b border-gray-300">
                <tr>
                    <th class="px-4 py-3">Mã</th>
                    <th class="px-4 py-3">Tên khách hàng</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Số điện thoại</th>
                    <th class="px-4 py-3">
                        <form method="GET" id="gender-filter-form">
                            @php
                                $reqGender = request('gender');
                                $mapReq = [
                                    'nam' => 'male',
                                    'nữ' => 'female',
                                    'nu' => 'female',
                                    'khác' => 'other',
                                    'khac' => 'other',
                                ];
                                $normalizedReq = $mapReq[$reqGender] ?? $reqGender;
                            @endphp
                            <select name="gender" class="border border-gray-300 rounded-lg px-2 py-1 text-sm" onchange="document.getElementById('gender-filter-form').submit()">
                                <option value="">Giới tính</option>
                                <option value="male" {{ $normalizedReq == 'male' ? 'selected' : '' }}>Nam</option>
                                <option value="female" {{ $normalizedReq == 'female' ? 'selected' : '' }}>Nữ</option>
                                <option value="other" {{ $normalizedReq == 'other' ? 'selected' : '' }}>Khác</option>
                            </select>
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        </form>
                    </th>
                    <th class="px-4 py-3">Địa chỉ</th>
                    <th class="px-4 py-3 text-center">Chức năng</th>
                </tr>
            </thead>

            {{-- Table Body --}}
            <tbody>
                @foreach($customers as $customer)
                    <tr class="border-b hover:bg-gray-50 transition">

                        {{-- Customer Data Fields --}}
                        <td class="px-4 py-3">{{ $customer->customer_id }}</td>
                        <td class="px-4 py-3">{{ $customer->customer_name }}</td>
                        <td class="px-4 py-3">{{ $customer->email }}</td>
                        <td class="px-4 py-3">{{ $customer->phone }}</td>
                        <td class="px-4 py-3 capitalize">{{ $customer->gender }}</td>
                        <td class="px-4 py-3">{{ $customer->address }}</td>

                        {{-- Action Buttons --}}
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center space-x-3">

                                {{-- Edit Button --}}
                                <a href="{{ route('admin.customers.edit', $customer->customer_id) }}"
                                   class="px-3 py-1 text-sm bg-yellow-400 text-white rounded-lg hover:bg-yellow-500">
                                    Edit
                                </a>

                                {{-- Delete Button --}}
                                <a href="#"
                                   class="px-3 py-1 text-sm bg-red-500 text-white rounded-lg hover:bg-red-600">
                                    Delete
                                </a>

                            </div>
                        </td>

                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4 flex justify-center">
        <nav class="flex space-x-1">
            {{-- Custom Pagination View --}}
            {{ $customers->links('vendor.pagination.numbers') }}
        </nav>
    </div>

</div>

@endsection
