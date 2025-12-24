@php
    $hasFlash = session('success') || session('error') || $errors->any();
@endphp

@if($hasFlash)
    <div class="mb-6 space-y-3">

        @if(session('success'))
            <div class="relative flex items-start justify-between rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800 js-flash" data-timeout="5000">
                <div class="flex items-start space-x-2">
                    <span class="font-semibold">Thành công:</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" class="text-green-700 hover:text-green-900 js-close-flash" aria-label="Đóng thông báo">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="relative flex items-start justify-between rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800 js-flash" data-timeout="7000">
                <div class="flex items-start space-x-2">
                    <span class="font-semibold">Thất bại:</span>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" class="text-red-700 hover:text-red-900 js-close-flash" aria-label="Đóng thông báo">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-amber-900">
                <div class="font-semibold mb-2">Vui lòng kiểm tra lại các lỗi sau:</div>
                <ul class="list-disc space-y-1 pl-5 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.js-flash').forEach((flash) => {
                const closeBtn = flash.querySelector('.js-close-flash');
                const timeout = parseInt(flash.dataset.timeout, 10) || 0;

                const hide = () => flash.remove();

                if (closeBtn) {
                    closeBtn.addEventListener('click', hide);
                }

                if (timeout > 0) {
                    setTimeout(hide, timeout);
                }
            });
        });
    </script>
@endif
