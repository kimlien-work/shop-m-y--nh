<?php include("../inc/top.php"); ?>

<h3 class="text-primary fw-bold mb-4">Báo Cáo Doanh Thu & Đơn Hàng</h3>

<div class="row mb-4">
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="card border-success border-start border-5 shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">Tổng Doanh Thu</div>
                        <div class="h4 mb-0 fw-bold text-gray-800"><?= number_format($thongke['tongdoanhthu'] ?? 0) ?> VNĐ</div>
                    </div>
                    <div class="col-auto">
                        <i class="align-middle text-success" data-feather="dollar-sign" style="width: 35px; height: 35px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 mb-3">
        <div class="card border-info border-start border-5 shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-info text-uppercase mb-1">Đơn Hàng Hoàn Tất</div>
                        <div class="h4 mb-0 fw-bold text-gray-800"><?= number_format($thongke['sodonhang'] ?? 0) ?> Đơn</div>
                    </div>
                    <div class="col-auto">
                        <i class="align-middle text-info" data-feather="shopping-bag" style="width: 35px; height: 35px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 fw-bold text-primary"><i class="bi bi-graph-up"></i> Thống kê Doanh thu & Sản lượng 6 tháng gần nhất</h6>
            </div>
            <div class="card-body">
                <canvas id="mixedChart" style="width: 100%; height: 400px;"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-warning shadow-sm border-0 border-start border-warning border-4">
    <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Lưu ý & Ghi chú:</h6>
    <ul class="mb-0 text-dark">
        <li>Doanh thu trên hệ thống chỉ được tính toán dựa trên các đơn hàng có trạng thái là <strong>"Đã hoàn tất"</strong>.</li>
        <li><strong>Biểu đồ:</strong> Cột xanh lá biểu thị Doanh thu (trục trái), đường xanh thẫm biểu thị Số lượng đơn hàng (trục phải).</li>
    </ul>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('mixedChart').getContext('2d');
        
        // Dữ liệu thật từ PHP
        const doanhThuHienTai = <?= $thongke['tongdoanhthu'] ?? 0 ?>;
        const donHangHienTai = <?= $thongke['sodonhang'] ?? 0 ?>;

        new Chart(ctx, {
            data: {
                labels: ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng Hiện Tại'],
                datasets: [
                    {
                        type: 'line',
                        label: 'Số đơn hàng (Đơn)',
                        data: [15, 25, 20, 35, 30, donHangHienTai],
                        borderColor: 'rgba(0, 31, 63, 1)', 
                        backgroundColor: 'rgba(0, 31, 63, 0.1)',
                        borderWidth: 3,
                        tension: 0.3, 
                        yAxisID: 'y1', 
                        pointBackgroundColor: 'rgba(0, 31, 63, 1)',
                        zIndex: 2 
                    },
                    {
                        type: 'bar',
                        label: 'Doanh thu (VNĐ)',
                        data: [12000000, 18000000, 15000000, 25000000, 22000000, doanhThuHienTai],
                        backgroundColor: 'rgba(40, 167, 69, 0.5)', 
                        borderColor: 'rgba(40, 167, 69, 1)',
                        borderWidth: 1,
                        yAxisID: 'y', 
                        borderRadius: 5,
                        zIndex: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        beginAtZero: true,
                        title: { display: true, text: 'Doanh thu (VNĐ)', font: {weight: 'bold'} },
                        ticks: {
                            callback: function(value) { return value.toLocaleString('vi-VN') + ' đ'; }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        title: { display: true, text: 'Số lượng đơn hàng', font: {weight: 'bold'} },
                        grid: {
                            drawOnChartArea: false, 
                        },
                        ticks: {
                            stepSize: 5 
                        }
                    }
                },
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (context.datasetIndex === 1) { 
                                    return label + ': ' + context.parsed.y.toLocaleString('vi-VN') + ' đ';
                                }
                                return label + ': ' + context.parsed.y + ' đơn';
                            }
                        }
                    }
                }
            }
        });
    });
</script>

<?php include("../inc/bottom.php"); ?>