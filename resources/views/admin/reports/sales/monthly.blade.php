@extends('layouts.admin')

@section('title', 'التقرير الشهري للمبيعات')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">التقرير الشهري للمبيعات</h1>
            <p class="text-muted">آخر {{ count($monthlyData) }} شهر</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.reports.sales.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> العودة للتقارير
            </a>
            <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-download"></i> تصدير
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" onclick="exportReport('monthly', 'excel')">Excel</a></li>
                <li><a class="dropdown-item" href="#" onclick="exportReport('monthly', 'pdf')">PDF</a></li>
                <li><a class="dropdown-item" href="#" onclick="exportReport('monthly', 'csv')">CSV</a></li>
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
                                متوسط المبيعات الشهرية
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format(count($monthlyData) > 0 ? $totalStats['total_sales'] / count($monthlyData) : 0, 2) }} ر.س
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
                                أعلى شهر مبيعات
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                @php
                                    $bestMonth = collect($monthlyData)->sortByDesc('sales')->first();
                                @endphp
                                {{ number_format($bestMonth['sales'] ?? 0, 2) }} ر.س
                            </div>
                            <small class="text-muted">{{ $bestMonth['month_name'] ?? 'لا يوجد' }}</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-trophy fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Sales Chart -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">الرسم البياني للمبيعات الشهرية</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="monthlySalesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Sales Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">تفاصيل المبيعات الشهرية</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="monthlySalesTable">
                            <thead>
                                <tr>
                                    <th>الشهر</th>
                                    <th>المبيعات (ر.س)</th>
                                    <th>عدد الطلبات</th>
                                    <th>متوسط قيمة الطلب</th>
                                    <th>النمو الشهري</th>
                                    <th>النسبة من الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($monthlyData as $index => $month)
                                    @php
                                        $previousMonth = $index > 0 ? $monthlyData[$index - 1] : null;
                                        $growthRate = 0;
                                        if ($previousMonth && $previousMonth['sales'] > 0) {
                                            $growthRate = (($month['sales'] - $previousMonth['sales']) / $previousMonth['sales']) * 100;
                                        }
                                        $percentage = $totalStats['total_sales'] > 0 ? ($month['sales'] / $totalStats['total_sales']) * 100 : 0;
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $month['month_name'] }}</strong>
                                        </td>
                                        <td class="text-end">
                                            <strong>{{ number_format($month['sales'], 2) }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary">{{ $month['orders'] }}</span>
                                        </td>
                                        <td class="text-end">
                                            {{ number_format($month['orders'] > 0 ? $month['sales'] / $month['orders'] : 0, 2) }}
                                        </td>
                                        <td class="text-center">
                                            @if($previousMonth)
                                                <span class="badge bg-{{ $growthRate > 0 ? 'success' : ($growthRate < 0 ? 'danger' : 'secondary') }}">
                                                    <i class="fas fa-arrow-{{ $growthRate > 0 ? 'up' : ($growthRate < 0 ? 'down' : 'right') }}"></i>
                                                    {{ number_format(abs($growthRate), 1) }}%
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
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
                                            لا توجد بيانات مبيعات
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if(count($monthlyData) > 0)
                                <tfoot>
                                    <tr class="table-dark">
                                        <th>الإجمالي</th>
                                        <th class="text-end">{{ number_format($totalStats['total_sales'], 2) }} ر.س</th>
                                        <th class="text-center">{{ number_format($totalStats['total_orders']) }}</th>
                                        <th class="text-end">{{ number_format($totalStats['average_order_value'], 2) }} ر.س</th>
                                        <th class="text-center">-</th>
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

    <!-- Growth Analysis -->
    @if(count($monthlyData) > 1)
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">تحليل النمو</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                @php
                                    $firstMonth = $monthlyData[0];
                                    $lastMonth = end($monthlyData);
                                    $overallGrowth = $firstMonth['sales'] > 0 ? (($lastMonth['sales'] - $firstMonth['sales']) / $firstMonth['sales']) * 100 : 0;
                                @endphp
                                <div class="text-center">
                                    <h4 class="text-{{ $overallGrowth > 0 ? 'success' : ($overallGrowth < 0 ? 'danger' : 'secondary') }}">
                                        {{ number_format($overallGrowth, 1) }}%
                                    </h4>
                                    <p class="text-muted">النمو الإجمالي</p>
                                    <small class="text-muted">
                                        من {{ $firstMonth['month_name'] }} إلى {{ $lastMonth['month_name'] }}
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                @php
                                    $avgGrowth = 0;
                                    $growthCount = 0;
                                    for ($i = 1; $i < count($monthlyData); $i++) {
                                        if ($monthlyData[$i-1]['sales'] > 0) {
                                            $monthGrowth = (($monthlyData[$i]['sales'] - $monthlyData[$i-1]['sales']) / $monthlyData[$i-1]['sales']) * 100;
                                            $avgGrowth += $monthGrowth;
                                            $growthCount++;
                                        }
                                    }
                                    $avgGrowth = $growthCount > 0 ? $avgGrowth / $growthCount : 0;
                                @endphp
                                <div class="text-center">
                                    <h4 class="text-{{ $avgGrowth > 0 ? 'success' : ($avgGrowth < 0 ? 'danger' : 'secondary') }}">
                                        {{ number_format($avgGrowth, 1) }}%
                                    </h4>
                                    <p class="text-muted">متوسط النمو الشهري</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                @php
                                    $trend = $overallGrowth > 5 ? 'نمو قوي' : ($overallGrowth > 0 ? 'نمو إيجابي' : ($overallGrowth < -5 ? 'تراجع' : 'مستقر'));
                                    $trendClass = $overallGrowth > 5 ? 'success' : ($overallGrowth > 0 ? 'info' : ($overallGrowth < -5 ? 'danger' : 'secondary'));
                                @endphp
                                <div class="text-center">
                                    <h4 class="text-{{ $trendClass }}">{{ $trend }}</h4>
                                    <p class="text-muted">الاتجاه العام</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Sales Chart
    const monthlySalesCtx = document.getElementById('monthlySalesChart').getContext('2d');
    const monthlyData = @json($monthlyData);
    
    new Chart(monthlySalesCtx, {
        type: 'line',
        data: {
            labels: monthlyData.map(item => item.month_name),
            datasets: [{
                label: 'المبيعات (ر.س)',
                data: monthlyData.map(item => item.sales),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1,
                fill: true
            }, {
                label: 'عدد الطلبات',
                data: monthlyData.map(item => item.orders),
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                yAxisID: 'y1',
                tension: 0.1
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

#monthlySalesTable th {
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