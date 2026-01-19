@extends('layouts.admin')

@section('title', 'تقارير المبيعات')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">تقارير المبيعات</h1>
        <div class="btn-group">
            <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-download"></i> تصدير التقرير
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" onclick="exportReport('excel')">تصدير Excel</a></li>
                <li><a class="dropdown-item" href="#" onclick="exportReport('pdf')">تصدير PDF</a></li>
                <li><a class="dropdown-item" href="#" onclick="exportReport('csv')">تصدير CSV</a></li>
            </ul>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">فلاتر التقرير</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.sales.index') }}" id="filterForm">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="date_from" class="form-label">من تاريخ</label>
                        <input type="date" name="date_from" id="date_from" class="form-control" 
                               value="{{ $filters['date_from'] ?? now()->startOfMonth()->format('Y-m-d') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="date_to" class="form-label">إلى تاريخ</label>
                        <input type="date" name="date_to" id="date_to" class="form-control" 
                               value="{{ $filters['date_to'] ?? now()->format('Y-m-d') }}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="category_id" class="form-label">الفئة</label>
                        <select name="category_id" id="category_id" class="form-select">
                            <option value="">جميع الفئات</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ ($filters['category_id'] ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="brand_id" class="form-label">البراند</label>
                        <select name="brand_id" id="brand_id" class="form-select">
                            <option value="">جميع البراندات</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ ($filters['brand_id'] ?? '') == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> تطبيق الفلاتر
                        </button>
                        <a href="{{ route('admin.reports.sales.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> مسح الفلاتر
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                إجمالي المبيعات
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['total_sales'], 2) }} ر.س
                            </div>
                            @if(isset($comparisonData['changes']['sales_change']))
                                <small class="text-{{ $comparisonData['changes']['sales_trend'] === 'up' ? 'success' : ($comparisonData['changes']['sales_trend'] === 'down' ? 'danger' : 'muted') }}">
                                    <i class="fas fa-arrow-{{ $comparisonData['changes']['sales_trend'] === 'up' ? 'up' : ($comparisonData['changes']['sales_trend'] === 'down' ? 'down' : 'right') }}"></i>
                                    {{ number_format(abs($comparisonData['changes']['sales_change']), 1) }}% من الفترة السابقة
                                </small>
                            @endif
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                عدد الطلبات
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['total_orders']) }}
                            </div>
                            @if(isset($comparisonData['changes']['orders_change']))
                                <small class="text-{{ $comparisonData['changes']['orders_trend'] === 'up' ? 'success' : ($comparisonData['changes']['orders_trend'] === 'down' ? 'danger' : 'muted') }}">
                                    <i class="fas fa-arrow-{{ $comparisonData['changes']['orders_trend'] === 'up' ? 'up' : ($comparisonData['changes']['orders_trend'] === 'down' ? 'down' : 'right') }}"></i>
                                    {{ number_format(abs($comparisonData['changes']['orders_change']), 1) }}% من الفترة السابقة
                                </small>
                            @endif
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                متوسط قيمة الطلب
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['average_order_value'], 2) }} ر.س
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Type Navigation -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">أنواع التقارير</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-primary h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-day fa-3x text-primary mb-3"></i>
                                    <h5>التقرير اليومي</h5>
                                    <p class="text-muted">عرض المبيعات اليومية مع التفاصيل</p>
                                    <a href="{{ route('admin.reports.sales.daily', request()->query()) }}" class="btn btn-primary">
                                        عرض التقرير
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-success h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-week fa-3x text-success mb-3"></i>
                                    <h5>التقرير الأسبوعي</h5>
                                    <p class="text-muted">عرض المبيعات الأسبوعية والاتجاهات</p>
                                    <a href="{{ route('admin.reports.sales.weekly', request()->query()) }}" class="btn btn-success">
                                        عرض التقرير
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-info h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-alt fa-3x text-info mb-3"></i>
                                    <h5>التقرير الشهري</h5>
                                    <p class="text-muted">عرض المبيعات الشهرية والمقارنات</p>
                                    <a href="{{ route('admin.reports.sales.monthly', request()->query()) }}" class="btn btn-info">
                                        عرض التقرير
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="card border-left-warning h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-chart-bar fa-3x text-warning mb-3"></i>
                                    <h5>تقارير مخصصة</h5>
                                    <p class="text-muted">تقارير حسب المنتج والفئة والبراند</p>
                                    <div class="btn-group-vertical w-100">
                                        <a href="{{ route('admin.reports.sales.by-product', request()->query()) }}" class="btn btn-warning btn-sm mb-1">
                                            حسب المنتج
                                        </a>
                                        <a href="{{ route('admin.reports.sales.by-category', request()->query()) }}" class="btn btn-warning btn-sm mb-1">
                                            حسب الفئة
                                        </a>
                                        <a href="{{ route('admin.reports.sales.by-brand', request()->query()) }}" class="btn btn-warning btn-sm">
                                            حسب البراند
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Chart -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">رسم بياني للمبيعات</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Comparison Modal -->
<div class="modal fade" id="comparisonModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">مقارنة المبيعات بين فترتين</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="comparisonForm">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>الفترة الأولى</h6>
                            <div class="mb-3">
                                <label class="form-label">من تاريخ</label>
                                <input type="date" name="period1_start" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">إلى تاريخ</label>
                                <input type="date" name="period1_end" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6>الفترة الثانية</h6>
                            <div class="mb-3">
                                <label class="form-label">من تاريخ</label>
                                <input type="date" name="period2_start" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">إلى تاريخ</label>
                                <input type="date" name="period2_end" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </form>
                <div id="comparisonResults" style="display: none;">
                    <!-- Results will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" onclick="comparePeriodsData()">مقارنة</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sales Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    const salesData = @json($salesData);
    
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: salesData.map(item => item.day || item.month_name || item.date),
            datasets: [{
                label: 'المبيعات (ر.س)',
                data: salesData.map(item => item.sales),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }, {
                label: 'عدد الطلبات',
                data: salesData.map(item => item.orders),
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
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });

    // Auto-submit form on filter change
    const filterForm = document.getElementById('filterForm');
    const filterInputs = filterForm.querySelectorAll('select, input[type="date"]');
    
    filterInputs.forEach(input => {
        input.addEventListener('change', function() {
            filterForm.submit();
        });
    });
});

function exportReport(format) {
    const params = new URLSearchParams(window.location.search);
    params.set('format', format);
    params.set('type', 'daily'); // Default type
    
    const url = `{{ route('admin.reports.sales.export') }}?${params.toString()}`;
    window.open(url, '_blank');
}

function showComparisonModal() {
    const modal = new bootstrap.Modal(document.getElementById('comparisonModal'));
    modal.show();
}

function comparePeriodsData() {
    const form = document.getElementById('comparisonForm');
    const formData = new FormData(form);
    
    fetch('{{ route("admin.reports.sales.comparison") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(Object.fromEntries(formData))
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayComparisonResults(data.data);
        } else {
            alert('حدث خطأ في المقارنة');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ في المقارنة');
    });
}

function displayComparisonResults(data) {
    const resultsDiv = document.getElementById('comparisonResults');
    
    resultsDiv.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <h6>الفترة الأولى</h6>
                <p>المبيعات: ${data.period1.sales.toLocaleString()} ر.س</p>
                <p>الطلبات: ${data.period1.orders}</p>
            </div>
            <div class="col-md-6">
                <h6>الفترة الثانية</h6>
                <p>المبيعات: ${data.period2.sales.toLocaleString()} ر.س</p>
                <p>الطلبات: ${data.period2.orders}</p>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <h6>التغيير</h6>
                <p class="text-${data.changes.sales_trend === 'up' ? 'success' : (data.changes.sales_trend === 'down' ? 'danger' : 'muted')}">
                    المبيعات: ${data.changes.sales_change.toFixed(1)}%
                </p>
                <p class="text-${data.changes.orders_trend === 'up' ? 'success' : (data.changes.orders_trend === 'down' ? 'danger' : 'muted')}">
                    الطلبات: ${data.changes.orders_change.toFixed(1)}%
                </p>
            </div>
        </div>
    `;
    
    resultsDiv.style.display = 'block';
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
</style>
@endpush