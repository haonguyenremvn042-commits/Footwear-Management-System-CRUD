@extends('layout.admin')
@section('content')

<div class="p-6 max-w-xl mx-auto">
	<h1 class="text-2xl font-bold mb-6">Chỉnh sửa khách hàng</h1>
	<form action="{{ route('admin.customers.update', $customer->customer_id) }}" method="POST" class="space-y-4 bg-white p-6 rounded-xl shadow">
		@csrf
		@method('PUT')
		<div>
			<label class="block mb-1 font-medium">Tên khách hàng <span class="text-red-500">*</span></label>
			<input type="text" name="customer_name" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring focus:ring-blue-200" required value="{{ old('customer_name', $customer->customer_name) }}">
		</div>
		<div>
			<label class="block mb-1 font-medium">Email</label>
			<input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring focus:ring-blue-200" value="{{ old('email', $customer->email) }}">
		</div>
		<div>
			<label class="block mb-1 font-medium">Số điện thoại</label>
			<input type="text" name="phone" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring focus:ring-blue-200" value="{{ old('phone', $customer->phone) }}">
		</div>
		<div>
			<label class="block mb-1 font-medium">Giới tính</label>
			@php
				// Normalize stored gender values to the expected values used in validation
				$rawGender = old('gender', $customer->gender);
				$genderMap = [
					'nam' => 'male',
					'nữ' => 'female',
					'nu' => 'female',
					'khác' => 'other',
					'khac' => 'other',
				];
				$currentGender = $genderMap[$rawGender] ?? $rawGender;
			@endphp

			<select name="gender" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">
				<option value="">Chọn giới tính</option>
				<option value="male" {{ $currentGender == 'male' ? 'selected' : '' }}>Nam</option>
				<option value="female" {{ $currentGender == 'female' ? 'selected' : '' }}>Nữ</option>
				<option value="other" {{ $currentGender == 'other' ? 'selected' : '' }}>Khác</option>
			</select>
		</div>
		<div>
			<label class="block mb-1 font-medium">Địa chỉ</label>
			<input type="text" name="address" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring focus:ring-blue-200" value="{{ old('address', $customer->address) }}">
		</div>
		<div class="flex justify-end">
			<button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Cập nhật</button>
		</div>
	</form>
</div>

@endsection
