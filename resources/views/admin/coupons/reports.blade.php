@extends('layouts.admin')

@section('title', 'تقارير استخدام الكوبونات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">تقارير استخدام الكوبونات</h3>
                    <div>
                        <a href="{{ route('admin.coupons.statistics') }}" class="btn btn-info me-2">
                            <i class="fas fa-chart-bar"></i> الإحصائيات العامة
                        </a>
                        <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> العودة للقائمة
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filters Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-filter"></i> فلاتر التقرير
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <form method="GET" action="{{ route('admin.coupons.reports') }}" class="row g-3">
                                        <div class="col-md-3">
                                            <label for="start_date" class="form-label">من تاريخ</label>
                                            <input type="date" class="form-control" id="start_date" name="start_date" 
                                                   value="{{ $startDate }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="end_date" class="form-label">إلى تاريخ</label>
                                            <input type="date" class="form-control" id="end_date" name="end_date" 
                                                   value="{{ $endDate }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="coupon_id" class="form-label">كوبون محدد</label>
                                            <select class="form-select" id="coupon_id" name="coupon_id">
                                                <option value="">جميع الكوبونات</option>
                                                @foreach($allCoupons as $coupon)
                                                    <option value="{{ $coupon->id }}" 
                                                            {{ $couponId == $coupon->id ? 'selected' : '' }}>
                                                        {{ $coupon->code }} - 
                                                        @if($coupon->type === 'fixed')
                                                            {{ number_format($coupon->value, 2) }} ريال
                                                        @else
                                                            {{ number_format($coupon->value, 1) }}%
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary me-2">
                                                <i class="fas fa-search"></i> تطبيق الفلاتر
                                            </button>
                                            <div class="dropdown">
                                                <button class="btn btn-success dropdown-toggle" type="button" 
                                                        data-bs-toggle="dropdown">
                                                    <i class="fas fa-download"></i> تصدير
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" 
                                                           href="{{ route('admin.coupons.export', array_merge(request()->query(), ['format' => 'excel'])) }}">
                                                            <i class="fas fa-file-excel text-success"></i> Excel
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" 
                                                           href="{{ route('admin.coupons.export', array_merge(request()->query(), ['format' => 'csv'])) }}">
                                                            <i class="fas fa-file-csv text-info"></i> CSV
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Summary Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                                    <h4 class="mb-0">{{ number_format($summary['total_orders']) }}</h4>
                                    <small>إجمالي الطلبات</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-money-bill-wave fa-2x mb-2"></i>
                                    <h4 class="mb-0">{{ number_format($summary['total_savings'], 2) }}</h4>
                                    <small>إجمالي التوفير (ريال)</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-calculator fa-2x mb-2"></i>
                                    <h4 class="mb-0">{{ number_format($summary['average_discount'], 2) }}</h4>
                                    <small>متوسط الخصم (ريال)</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-warning text-dark">
                                <div class="card-body text-center">
                                    <i class="fas fa-ticket-alt fa-2x mb-2"></i>
                                    <h4 class="mb-0">{{ number_format($summary['unique_coupons']) }}</h4>
                                    <small>كوبونات مستخدمة</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-secondary text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-users fa-2x mb-2"></i>
                                    <h4 class="mb-0">{{ number_format($summary['unique_customers']) }}</h4>
                                    <small>عملاء فريدون</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-dark text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-day fa-2x mb-2"></i>
                                    <h4 class="mb-0">{{ \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate)) + 1 }}</h4>
                                    <small>أيام التقرير</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Daily Usage Chart -->
                    @if($dailyUsage->count() > 0)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-chart-line"></i> الاستخدام اليومي
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="dailyUsageChart" height="100"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Coupon Breakdown -->
                    @if($couponBreakdown->count() > 0)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-list-alt"></i> تفصيل الكوبونات
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>كود الكوبون</th>
                                                    <th>النوع</th>
                                                    <th>القيمة</th>
                                                    <th>عدد الاستخدامات</th>
                                                    <th>إجمالي التوفير</th>
                                                    <th>متوسط الخصم</th>
                                                    <th>عدد العملاء</th>
                                                    <th>الإجراءات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($couponBreakdown as $breakdown)
                                                <tr>
                                                    <td>
                                                        <strong class="text-primary">{{ $breakdown['coupon']->code }}</strong>
                                                        @if($breakdown['coupon']->expires_at && $breakdown['coupon']->expires_at->isPast())
                                                            <span class="badge bg-danger ms-1">منتهي</span>
                                                        @elseif(!$breakdown['coupon']->is_active)
                                                            <span class="badge bg-secondary ms-1">غير نشط</span>
                                                        @else
                                                            <span class="badge bg-success ms-1">نشط</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($breakdown['coupon']->type === 'fixed')
                                                            <span class="badge bg-success">مبلغ ثابت</span>
                                                        @else
                                                            <span class="badge bg-info">نسبة مئوية</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($breakdown['coupon']->type === 'fixed')
                                                            {{ number_format($breakdown['coupon']->value, 2) }} ريال
                                                        @else
                                                            {{ number_format($breakdown['coupon']->value, 1) }}%
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary fs-6">{{ $breakdown['usage_count'] }}</span>
                                                    </td>
                                                    <td>
                                                        <strong class="text-success">{{ number_format($breakdown['total_savings'], 2) }} ريال</strong>
                                                    </td>
                                                    <td>{{ number_format($breakdown['average_discount'], 2) }} ريال</td>
                                                    <td>{{ $breakdown['unique_customers'] }}</td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('admin.coupons.show', $breakdown['coupon']) }}" 
                                                               class="btn btn-sm btn-info" title="عرض التفاصيل">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <button type="button" class="btn btn-sm btn-primary" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#ordersModal{{ $breakdown['coupon']->id }}"
                                                                    title="عرض الطلبات">
                                                                <i class="fas fa-shopping-cart"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modals for Recent Orders -->
                    @foreach($couponBreakdown as $breakdown)
                    <div class="modal fade" id="ordersModal{{ $breakdown['coupon']->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        الطلبات الحديثة للكوبون: {{ $breakdown['coupon']->code }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    @if($breakdown['orders']->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>رقم الطلب</th>
                                                        <th>العميل</th>
                                                        <th>قيمة الخصم</th>
                                                        <th>إجمالي الطلب</th>
                                                        <th>التاريخ</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($breakdown['orders'] as $order)
                                                    <tr>
                                                        <td>
                                                            <a href="{{ route('admin.orders.show', $order) }}" 
                                                               class="text-decoration-none">
                                                                #{{ $order->order_number ?? $order->id }}
                                                            </a>
                                                        </td>
                                                        <td>{{ $order->user->name ?? 'غير محدد' }}</td>
                                                        <td class="text-success">{{ number_format($order->discount_amount, 2) }} ريال</td>
                                                        <td>{{ number_format($order->total_amount, 2) }} ريال</td>
                                                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center text-muted py-3">
                                            <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                                            <p>لا توجد طلبات حديثة</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    @else
                    <!-- No Data Message -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center py-5">
                                    <i class="fas fa-chart-bar fa-4x text-muted mb-3"></i>
                                    <h4 class="text-muted">لا توجد بيانات للفترة المحددة</h4>
                                    <p class="text-muted">
                                        لم يتم استخدام أي كوبونات في الفترة من {{ $startDate }} إلى {{ $endDate }}
                                    </p>
                                    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> إنشاء كوبون جديد
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid rgba(0, 0, 0, 0.125);
}

.table th {
    border-top: none;
    font-weight: 600;
}

.badge {
    font-size: 0.75em;
}

.btn-group .btn {
    border-radius: 0.25rem;
}

.btn-group .btn:not(:last-child) {
    margin-right: 2px;
}

.text-primary {
    color: #0d6efd !important;
}

.text-success {
    color: #198754 !important;
}

.bg-light {
    background-color: #f8f9fa !important;
}

.fs-6 {
    font-size: 1rem !important;
}
</style>
@endpush

@push('scripts')
@if($dailyUsage->count() > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Daily Usage Chart
    const ctx = document.getElementById('dailyUsageChart').getContext('2d');
    const dailyData = @json($dailyUsage);
    
    const labels = Object.keys(dailyData);
    const ordersData = labels.map(date => dailyData[date].orders_count);
    const savingsData = labels.map(date => dailyData[date].total_savings);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'عدد الطلبات',
                data: ordersData,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1,
                yAxisID: 'y'
            }, {
                label: 'إجمالي التوفير (ريال)',
                data: savingsData,
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                tension: 0.1,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true,
                        text: 'التاريخ'
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'عدد الطلبات'
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'التوفير (ريال)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: 'استخدام الكوبونات اليومي'
                },
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });
});
</script>
@endif
@endpush