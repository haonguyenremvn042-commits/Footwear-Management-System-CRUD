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
                                <form action="{{ route('admin.customers.destroy', $customer->customer_id) }}"
                                      method="POST"
                                      class="js-delete-customer"
                                      data-customer-name="{{ $customer->customer_name }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            class="px-3 py-1 text-sm bg-red-500 text-white rounded-lg hover:bg-red-600 js-open-delete-modal">
                                        Delete
                                    </button>
                                </form>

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

{{-- Delete Confirmation Modal --}}
<div id="delete-confirm-modal"
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6 space-y-4">
        <div>
            <h3 class="text-xl font-semibold text-gray-900">Xác nhận xoá khách hàng</h3>
            <p class="text-gray-600 mt-2">
                Bạn có chắc chắn muốn xoá
                <span class="font-semibold text-red-600" id="delete-modal-customer-name">khách hàng này</span>?
                Thao tác này không thể hoàn tác.
            </p>
        </div>
        <div class="flex justify-end space-x-3">
            <button type="button"
                    id="delete-modal-cancel"
                    class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
                Huỷ
            </button>
            <button type="button"
                    id="delete-modal-confirm"
                    class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                Xoá
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('delete-confirm-modal');
    const confirmBtn = document.getElementById('delete-modal-confirm');
    const cancelBtn = document.getElementById('delete-modal-cancel');
    const customerNameEl = document.getElementById('delete-modal-customer-name');
    const openButtons = document.querySelectorAll('.js-open-delete-modal');
    let formToSubmit = null;

    const openModal = (name, form) => {
        customerNameEl.textContent = name || 'khách hàng này';
        formToSubmit = form;
        modal.classList.remove('hidden');
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        formToSubmit = null;
    };

    openButtons.forEach((button) => {
        button.addEventListener('click', function () {
            const parentForm = this.closest('form');
            const customerName = parentForm?.dataset?.customerName || 'khách hàng này';
            openModal(customerName, parentForm);
        });
    });

    cancelBtn.addEventListener('click', closeModal);

    confirmBtn.addEventListener('click', function () {
        if (formToSubmit) {
            formToSubmit.submit();
        }
        closeModal();
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });
});
</script>

@endsection
