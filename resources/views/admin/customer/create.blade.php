@extends('layout.admin')
@section('content')

<div class="p-6 max-w-xl mx-auto">
	<h1 class="text-2xl font-bold mb-6">Thêm khách hàng mới</h1>
	<form action="{{ route('admin.customers.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded-xl shadow">
		@csrf
		   <div>
			   <label class="block mb-1 font-medium">Tên khách hàng <span class="text-red-500">*</span></label>
			   <input type="text" name="customer_name" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring focus:ring-blue-200" required value="{{ old('customer_name') }}">
		   </div>
		   <div>
			   <label class="block mb-1 font-medium">Email <span class="text-red-500">*</span></label>
			   <input type="email" name="email" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring focus:ring-blue-200" value="{{ old('email') }}">
		   </div>
		   <div>
			   <label class="block mb-1 font-medium">Số điện thoại <span class="text-red-500">*</span></label>
			   <input type="text" name="phone" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring focus:ring-blue-200" value="{{ old('phone') }}">
		   </div>
		   <div>
			   <label class="block mb-1 font-medium">Giới tính <span class="text-red-500">*</span></label>
			   <select name="gender" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">
				   <option value="">Chọn giới tính</option>
				   <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Nam</option>
				   <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Nữ</option>
				   <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Khác</option>
			   </select>
		   </div>
		   <div>
			   <label class="block mb-1 font-medium">Địa chỉ</label>
			   <input type="text" name="address" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring focus:ring-blue-200" value="{{ old('address') }}">
		   </div>
		<div class="flex justify-end">
			<button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Thêm mới</button>
		</div>
	</form>
</div>

@endsection
