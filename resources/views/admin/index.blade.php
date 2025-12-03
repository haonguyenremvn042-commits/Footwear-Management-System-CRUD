@extends('layout.admin')

@section('content')

<div class="p-6">

    <h1 class="text-3xl font-bold mb-4">Dashboard</h1>
    <p class="text-gray-600 mb-8">Thống kê doanh thu theo tháng trong năm.</p>

    <!-- Card chứa biểu đồ -->
    <div class="bg-white shadow-lg rounded-xl p-6">
        <h2 class="text-xl font-semibold mb-4">Biểu đồ doanh thu 12 tháng</h2>

        <canvas id="revenueChart" height="120"></canvas>
    </div>

</div>

<!-- CDN Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');

    const revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [
                'Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6',
                'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'
            ],
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: [12000000, 15000000, 18000000, 16000000, 22000000, 25000000, 30000000, 28000000, 27000000, 32000000, 35000000, 40000000],
                borderWidth: 3,
                tension: 0.3,
                borderColor: '#4F46E5',
                backgroundColor: 'rgba(99, 102, 241, 0.2)',
                fill: true,
                pointRadius: 4,
                pointBackgroundColor: '#4F46E5'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString('vi-VN') + ' đ';
                        }
                    }
                }
            }
        }
    });
</script>

@endsection
