@extends('layouts.admin')

@section('title', 'التقرير اليومي للمبيعات')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">التقرير اليومي للمبيعات</h1>
            <p class="text-muted">من {{ $startDate->format('Y-m-d') }} إلى {{ $endDate->format('Y-m-d') }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.reports.sales.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> العودة للتقارير
            </a>
            <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-download"></i> تصدير
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" onclick="exportReport('daily', 'excel')">Excel</a></li>
                <li><a class="dropdown-item" href="#" onclick="exportReport('daily', 'pdf')">PDF</a></li>
                <li><a class="dropdown-item" href="#" onclick="exportReport('daily', 'csv')">CSV</a></li>
            </ul>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                إجمالي المبيعات
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($totalStats['total_sales'], 2) }} ر.س
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                إجمالي الطلبات
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($totalStats['total_orders']) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                متوسط المبيعات اليومية
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format(count($dailyData) > 0 ? $totalStats['total_sales'] / count($dailyData) : 0, 2) }} ر.س
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                متوسط قيمة الطلب
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($totalStats['average_order_value'], 2) }} ر.س
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calculator fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Sales Chart -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">الرسم البياني للمبيعات اليومية</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="dailySalesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Sales Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">تفاصيل المبيعات اليومية</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dailySalesTable">
                            <thead>
                                <tr>
                                    <th>التاريخ</th>
                                    <th>اليوم</th>
                                    <th>المبيعات (ر.س)</th>
                                    <th>عدد الطلبات</th>
                                    <th>متوسط قيمة الطلب</th>
                                    <th>النسبة من الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dailyData as $day)
                                    <tr>
                                        <td>{{ $day['date'] }}</td>
                                        <td>{{ $day['day_name'] }}</td>
                                        <td class="text-end">
                                            <strong>{{ number_format($day['total_sales'], 2) }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary">{{ $day['total_orders'] }}</span>
                                        </td>
                                        <td class="text-end">
                                            {{ number_format($day['average_order_value'], 2) }}
                                        </td>
                                        <td class="text-center">
                                            @php
                                                $percentage = $totalStats['total_sales'] > 0 ? ($day['total_sales'] / $totalStats['total_sales']) * 100 : 0;
                                            @endphp
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar" role="progressbar" 
                                                     style="width: {{ $percentage }}%"
                                                     aria-valuenow="{{ $percentage }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                    {{ number_format($percentage, 1) }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            لا توجد بيانات مبيعات للفترة المحددة
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if(count($dailyData) > 0)
                                <tfoot>
                                    <tr class="table-dark">
                                        <th colspan="2">الإجمالي</th>
                                        <th class="text-end">{{ number_format($totalStats['total_sales'], 2) }} ر.س</th>
                                        <th class="text-center">{{ number_format($totalStats['total_orders']) }}</th>
                                        <th class="text-end">{{ number_format($totalStats['average_order_value'], 2) }} ر.س</th>
                                        <th class="text-center">100%</th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Daily Sales Chart
    const dailySalesCtx = document.getElementById('dailySalesChart').getContext('2d');
    const dailyData = @json($dailyData);
    
    new Chart(dailySalesCtx, {
        type: 'bar',
        data: {
            labels: dailyData.map(item => item.date),
            datasets: [{
                label: 'المبيعات (ر.س)',
                data: dailyData.map(item => item.total_sales),
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }, {
                label: 'عدد الطلبات',
                data: dailyData.map(item => item.total_orders),
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    beginAtZero: true
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    beginAtZero: true,
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            if (context.datasetIndex === 0) {
                                return 'المبيعات: ' + context.parsed.y.toLocaleString() + ' ر.س';
                            } else {
                                return 'الطلبات: ' + context.parsed.y;
                            }
                        }
                    }
                }
            }
        }
    });
});

function exportReport(type, format) {
    const params = new URLSearchParams(window.location.search);
    params.set('type', type);
    params.set('format', format);
    
    const url = `{{ route('admin.reports.sales.export') }}?${params.toString()}`;
    window.open(url, '_blank');
}
</script>
@endpush

@push('styles')
<style>
.chart-area {
    position: relative;
    height: 400px;
}

.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}

#dailySalesTable th {
    background-color: #f8f9fc;
    font-weight: 600;
}

.progress {
    background-color: #e9ecef;
}

.progress-bar {
    background-color: #4e73df;
    color: white;
    font-size: 0.8rem;
    font-weight: 600;
}
</style>
@endpush