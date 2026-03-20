@extends('admin.layout')

@section('content')
<div class="container-fluid">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary fw-bold mb-0">
            <i class="fas fa-tachometer-alt me-2"></i> Bảng Điều Khiển
        </h2>
        <div class="text-muted fw-bold">
            <i class="far fa-calendar-alt me-1"></i> Hôm nay: {{ date('d/m/Y') }}
        </div>
    </div>

    {{-- 1. CÁC THẺ THỐNG KÊ (4 Cards) --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #198754 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase mb-1 small fw-bold">Doanh thu hôm nay</h6>
                            <h3 class="fw-bold text-success mb-0">{{ number_format($revenueToday) }}đ</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success">
                            <i class="fas fa-coins fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #0d6efd !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase mb-1 small fw-bold">Đơn hàng hôm nay</h6>
                            <h3 class="fw-bold text-primary mb-0">{{ $ordersToday }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                            <i class="fas fa-receipt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #ffc107 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase mb-1 small fw-bold">Doanh thu tháng {{ date('m') }}</h6>
                            <h3 class="fw-bold text-warning mb-0">{{ number_format($revenueMonth) }}đ</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning">
                            <i class="fas fa-calendar-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #dc3545 !important;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted text-uppercase mb-1 small fw-bold">Tổng món ăn</h6>
                            <h3 class="fw-bold text-danger mb-0">{{ $totalProducts }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded-circle text-danger">
                            <i class="fas fa-utensils fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. KHU VỰC BIỂU ĐỒ --}}
    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-bar me-2 text-primary"></i> Biểu đồ doanh thu 7 ngày qua</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" style="max-height: 350px;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-pie me-2 text-warning"></i> Top 5 món bán chạy</h5>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="width: 100%; height: 300px; display: flex; justify-content: center;">
                        <canvas id="topProductsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT VẼ BIỂU ĐỒ (Sử dụng Chart.js) --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

{{-- KHU VỰC CHỨA DỮ LIỆU JSON --}}
<div 
    id="chart-data-container"
    data-labels='{!! json_encode($chartLabels) !!}'
    data-chart-data='{!! json_encode($chartData) !!}'
    data-product-names='{!! json_encode($topProductNames) !!}'
    data-product-qty='{!! json_encode($topProductQty) !!}'>
</div>

<script>
    // Lấy dữ liệu từ thuộc tính data-
    const dataContainer = document.getElementById('chart-data-container');
    
    // Sử dụng JSON.parse để đảm bảo chúng là mảng JS hợp lệ
    const chartLabels = JSON.parse(dataContainer.dataset.labels);
    const chartData = JSON.parse(dataContainer.dataset.chartData);
    const productNames = JSON.parse(dataContainer.dataset.productNames);
    const productQty = JSON.parse(dataContainer.dataset.productQty);

    // --- 1. Biểu đồ Doanh thu (Bar Chart) ---
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctxRevenue, {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: chartData,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                borderRadius: 5,
                barThickness: 30
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString('vi-VN') + 'đ';
                        }
                    }
                }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y.toLocaleString('vi-VN') + ' đ';
                        }
                    }
                }
            }
        }
    });

    // --- 2. Biểu đồ Top Món (Doughnut Chart) ---
    const ctxTop = document.getElementById('topProductsChart').getContext('2d');

    if (productNames.length === 0 || productNames.length === undefined) {
        // Xử lý trường hợp không có dữ liệu bán hàng
        const parent = document.querySelector('#topProductsChart').parentNode;
        if (parent) {
            parent.innerHTML = '<div class="text-center text-muted py-5"><i class="fas fa-box-open fa-3x mb-3"></i><br>Chưa có dữ liệu bán hàng</div>';
        }
    } else {
        new Chart(ctxTop, {
            type: 'doughnut',
            data: {
                labels: productNames,
                datasets: [{
                    data: productQty,
                    backgroundColor: [
                        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 11 },
                            boxWidth: 12
                        }
                    }
                }
            }
        }); 
    }
</script>
@endsection 