@extends('layouts.admin')

@section('title', 'إحصائيات الكوبونات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">إحصائيات الكوبونات</h3>
                    <div>
                        <a href="{{ route('admin.coupons.reports') }}" class="btn btn-warning me-2">
                            <i class="fas fa-file-chart-line"></i> التقارير التفصيلية
                        </a>
                        <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> العودة للقائمة
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Overview Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-ticket-alt fa-2x mb-2"></i>
                                    <h3 class="mb-0">{{ number_format($stats['total_coupons']) }}</h3>
                                    <small>إجمالي الكوبونات</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                                    <h3 class="mb-0">{{ number_format($stats['active_coupons']) }}</h3>
                                    <small>الكوبونات النشطة</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-check fa-2x mb-2"></i>
                                    <h3 class="mb-0">{{ number_format($stats['valid_coupons']) }}</h3>
                                    <small>الكوبونات الصالحة</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-dark">
                                <div class="card-body text-center">
                                    <i class="fas fa-clock fa-2x mb-2"></i>
                                    <h3 class="mb-0">{{ number_format($stats['expired_coupons']) }}</h3>
                                    <small>الكوبونات المنتهية</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Usage Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card border-left-primary">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                الكوبونات المستخدمة
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ number_format($stats['used_coupons']) }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-left-success">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                إجمالي الاستخدامات
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ number_format($stats['total_usage']) }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-left-info">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                متوسط الاستخدام
                                            </div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ number_format($stats['average_usage'] ?? 0, 1) }}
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

                    <div class="row">
                        <!-- Top Used Coupons -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">الكوبونات الأكثر استخداماً</h5>
                                </div>
                                <div class="card-body">
                                    @if($topCoupons->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>الكود</th>
                                                        <th>النوع</th>
                                                        <th>القيمة</th>
                                                        <th>الاستخدامات</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($topCoupons as $coupon)
                                                    <tr>
                                                        <td>
                                                            <a href="{{ route('admin.coupons.show', $coupon) }}" 
                                                               class="text-decoration-none">
                                                                <strong>{{ $coupon->code }}</strong>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            @if($coupon->type === 'fixed')
                                                                <span class="badge bg-success">ثابت</span>
                                                            @else
                                                                <span class="badge bg-info">نسبة</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($coupon->type === 'fixed')
                                                                {{ number_format($coupon->value, 2) }} ريال
                                                            @else
                                                                {{ number_format($coupon->value, 1) }}%
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-primary">{{ $coupon->used_count }}</span>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center text-muted py-3">
                                            <i class="fas fa-chart-bar fa-2x mb-2"></i>
                                            <p>لا توجد كوبونات مستخدمة بعد</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Recent Coupons -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">الكوبونات الحديثة</h5>
                                </div>
                                <div class="card-body">
                                    @if($recentCoupons->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>الكود</th>
                                                        <th>النوع</th>
                                                        <th>الحالة</th>
                                                        <th>تاريخ الإنشاء</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($recentCoupons as $coupon)
                                                    <tr>
                                                        <td>
                                                            <a href="{{ route('admin.coupons.show', $coupon) }}" 
                                                               class="text-decoration-none">
                                                                <strong>{{ $coupon->code }}</strong>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            @if($coupon->type === 'fixed')
                                                                <span class="badge bg-success">ثابت</span>
                                                            @else
                                                                <span class="badge bg-info">نسبة</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($coupon->is_active)
                                                                @if($coupon->expires_at && $coupon->expires_at->isPast())
                                                                    <span class="badge bg-danger">منتهي</span>
                                                                @else
                                                                    <span class="badge bg-success">نشط</span>
                                                                @endif
                                                            @else
                                                                <span class="badge bg-secondary">غير نشط</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <small>{{ $coupon->created_at->format('Y-m-d') }}</small>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center text-muted py-3">
                                            <i class="fas fa-plus fa-2x mb-2"></i>
                                            <p>لا توجد كوبونات حديثة</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Expiring Soon -->
                    @if($expiringSoon->count() > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-dark">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        كوبونات تنتهي قريباً (خلال 7 أيام)
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>الكود</th>
                                                    <th>النوع</th>
                                                    <th>القيمة</th>
                                                    <th>الاستخدامات</th>
                                                    <th>تاريخ الانتهاء</th>
                                                    <th>الأيام المتبقية</th>
                                                    <th>الإجراءات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($expiringSoon as $coupon)
                                                <tr>
                                                    <td>
                                                        <strong class="text-warning">{{ $coupon->code }}</strong>
                                                    </td>
                                                    <td>
                                                        @if($coupon->type === 'fixed')
                                                            <span class="badge bg-success">ثابت</span>
                                                        @else
                                                            <span class="badge bg-info">نسبة</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($coupon->type === 'fixed')
                                                            {{ number_format($coupon->value, 2) }} ريال
                                                        @else
                                                            {{ number_format($coupon->value, 1) }}%
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{ $coupon->used_count }}
                                                        @if($coupon->usage_limit)
                                                            / {{ $coupon->usage_limit }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $coupon->expires_at->format('Y-m-d') }}</td>
                                                    <td>
                                                        <span class="badge bg-warning text-dark">
                                                            {{ $coupon->expires_at->diffInDays() }} أيام
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('admin.coupons.show', $coupon) }}" 
                                                               class="btn btn-sm btn-info" title="عرض">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('admin.coupons.edit', $coupon) }}" 
                                                               class="btn btn-sm btn-warning" title="تعديل">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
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
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

.text-xs {
    font-size: 0.7rem;
}

.font-weight-bold {
    font-weight: 700 !important;
}

.text-uppercase {
    text-transform: uppercase !important;
}

.text-gray-800 {
    color: #5a5c69 !important;
}

.text-gray-300 {
    color: #dddfeb !important;
}
</style>
@endpush