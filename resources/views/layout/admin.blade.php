<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    @vite('resources/css/app.css')

    <style>
        /* Fade-in animation */
        .fade-in {
            animation: fadeIn 0.6s ease-in-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-white shadow-lg z-10 backdrop-blur-md border-b border-gray-200 sticky top-0">
        <div class="max-w-[1900px] mx-auto px-1 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">Admin Dashboard</h1>

            <div class="space-x-3">
                <button class="px-4 py-2 rounded-xl bg-blue-500 text-white hover:bg-blue-600 transition-all">Thông báo</button>
                <!-- <button class="px-4 py-2 rounded-xl bg-red-500 text-white hover:bg-red-600 transition-all">Đăng xuất</button> -->
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit"
                    class="px-4 py-2 rounded-xl bg-red-500 text-white hover:bg-red-600 transition-all">
                    Đăng xuất
                </button>
            </form>
            </div>
        </div>
    </header>

    <!-- MAIN LAYOUT -->
    <div class="flex flex-1">

        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white flex flex-col py-6 shadow-xl">

            <h2 class="text-center text-xl font-semibold mb-4">MENU</h2>

            <nav class="flex-1">
                @php
                    $menu = [
                        ['name' => 'Trang chủ', 'url' => '/admin', 'icon' => '🏠'],
                        ['name' => 'Quản lý khách hàng', 'url' => '/admin/customers', 'icon' => '👥'],
                        ['name' => 'Quản lý người dùng', 'url' => '/admin/users', 'icon' => '👤'],
                        ['name' => 'Quản lý sản phẩm', 'url' => '/admin/products', 'icon' => '📦'],
                        ['name' => 'Quản lý đơn hàng', 'url' => '/admin/orders', 'icon' => '🧾'],
                        ['name' => 'Quản lý mã giảm giá', 'url' => '/admin/discounts', 'icon' => '🏷️'],
                        ['name' => 'Quản lý danh mục', 'url' => '/admin/categories', 'icon' => '📂'],
                        ['name' => 'Quản lý thương hiệu', 'url' => '/admin/brands', 'icon' => '📊'],
                    ];
                @endphp

                @foreach ($menu as $item)
                    <a href="{{ $item['url'] }}"
                       class="flex items-center px-6 py-3 hover:bg-gray-700 transition-all 
                              hover:pl-8 text-gray-300 hover:text-white">
                        <span class="mr-3">{{ $item['icon'] }}</span>
                        {{ $item['name'] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 fade-in">

            @include('components.flash-messages')
            @yield('content')

            <!-- Contact Section -->
            <!-- <section id="contact" class="mt-10">
                <h3 class="text-2xl font-semibold mb-4 text-gray-800">Liên hệ quản trị viên</h3>

                <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-200 
                            hover:shadow-2xl transition-all">

                    <form class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block mb-1 font-medium">Họ tên</label>
                            <input type="text" class="w-full border rounded-xl px-4 py-2 focus:ring focus:ring-blue-300" placeholder="Nhập họ tên">
                        </div>

                        <div>
                            <label class="block mb-1 font-medium">Email</label>
                            <input type="email" class="w-full border rounded-xl px-4 py-2 focus:ring focus:ring-blue-300" placeholder="Nhập email">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block mb-1 font-medium">Nội dung</label>
                            <textarea rows="5" class="w-full border rounded-xl px-4 py-2 focus:ring focus:ring-blue-300" placeholder="Nhập nội dung"></textarea>
                        </div>

                        <button class="md:col-span-2 mt-2 px-6 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition-all">
                            Gửi liên hệ
                        </button>
                    </form>
                </div>
            </section> -->

        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 text-center py-4 mt-0">
        © 2025 Admin Dashboard — All Rights Reserved
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Global confirm hook
            document.querySelectorAll('form[data-confirm]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    const message = form.dataset.confirm || 'Bạn có chắc chắn muốn thực hiện thao tác này?';
                    if (!confirm(message)) {
                        event.preventDefault();
                    }
                });
            });

            // Prevent double-submit for forms marked with data-single-submit
            document.querySelectorAll('form[data-single-submit]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    if (form.dataset.submitted === 'true') {
                        event.preventDefault();
                        return;
                    }
                    form.dataset.submitted = 'true';

                    form.querySelectorAll('button[type="submit"]').forEach((btn) => {
                        btn.disabled = true;
                        if (!btn.dataset.originalText) {
                            btn.dataset.originalText = btn.innerHTML;
                        }
                        btn.innerHTML = 'Đang xử lý...';
                    });
                });
            });
        });
    </script>

</body>
</html>
