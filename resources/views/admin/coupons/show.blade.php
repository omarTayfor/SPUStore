@extends('layouts.admin')

@section('title', 'تفاصيل الكوبون')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">تفاصيل الكوبون: {{ $coupon->code }}</h3>
                    <div>
                        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> العودة للقائمة
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">المعلومات الأساسية</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>الكود:</strong></td>
                                            <td>
                                                <span class="badge bg-primary fs-6">{{ $coupon->code }}</span>
                                                <button class="btn btn-sm btn-outline-secondary ms-2" 
                                                        onclick="copyToClipboard('{{ $coupon->code }}')">
                                                    <i class="fas fa-copy"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>النوع:</strong></td>
                                            <td>
                                                @if($coupon->type === 'fixed')
                                                    <span class="badge bg-success">مبلغ ثابت</span>
                                                @else
                                                    <span class="badge bg-info">نسبة مئوية</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>القيمة:</strong></td>
                                            <td>
                                                <strong class="text-success">
                                                    @if($coupon->type === 'fixed')
                                                        {{ number_format($coupon->value, 2) }} ريال
                                                    @else
                                                        {{ number_format($coupon->value, 1) }}%
                                                    @endif
                                                </strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>الحد الأدنى:</strong></td>
                                            <td>
                                                @if($coupon->minimum_amount > 0)
                                                    {{ number_format($coupon->minimum_amount, 2) }} ريال
                                                @else
                                                    <span class="text-muted">لا يوجد</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>تاريخ البداية:</strong></td>
                                            <td>
                                                @if($coupon->starts_at)
                                                    {{ $coupon->starts_at->format('Y-m-d H:i') }}
                                                    @if($coupon->starts_at->isFuture())
                                                        <span class="badge bg-warning text-dark">لم يبدأ</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">فوري</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>تاريخ الانتهاء:</strong></td>
                                            <td>
                                                @if($coupon->expires_at)
                                                    {{ $coupon->expires_at->format('Y-m-d H:i') }}
                                                    @if($coupon->expires_at->isPast())
                                                        <span class="badge bg-danger">منتهي</span>
                                                    @elseif($stats['days_until_expiry'] !== null && $stats['days_until_expiry'] <= 7)
                                                        <span class="badge bg-warning text-dark">
                                                            ينتهي خلال {{ $stats['days_until_expiry'] }} أيام
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="text-success">دائم</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>الحالة:</strong></td>
                                            <td>
                                                @if($stats['is_valid'] && $stats['can_be_used'])
                                                    <span class="badge bg-success">نشط وصالح</span>
                                                @else
                                                    <span class="badge bg-danger">{{ $stats['status_text'] }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Usage Statistics -->
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">إحصائيات الاستخدام</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="card bg-primary text-white">
                                                <div class="card-body">
                                                    <h3 class="mb-0">{{ $stats['total_usage'] }}</h3>
                                                    <small>مرات الاستخدام</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="card bg-info text-white">
                                                <div class="card-body">
                                                    <h3 class="mb-0">
                                                        @if($stats['remaining_usage'] !== null)
                                                            {{ $stats['remaining_usage'] }}
                                                        @else
                                                            ∞
                                                        @endif
                                                    </h3>
                                                    <small>الاستخدامات المتبقية</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if($coupon->usage_limit)
                                    <div class="mt-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>نسبة الاستخدام</span>
                                            <span>{{ $stats['usage_percentage'] }}%</span>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar" role="progressbar" 
                                                 style="width: {{ $stats['usage_percentage'] }}%"
                                                 aria-valuenow="{{ $stats['usage_percentage'] }}" 
                                                 aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="mt-3">
                                        <table class="table table-sm">
                                            <tr>
                                                <td><strong>حد الاستخدام:</strong></td>
                                                <td>
                                                    @if($coupon->usage_limit)
                                                        {{ number_format($coupon->usage_limit) }} مرة
                                                    @else
                                                        <span class="text-success">غير محدود</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>تاريخ الإنشاء:</strong></td>
                                                <td>{{ $coupon->created_at->format('Y-m-d H:i') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>آخر تحديث:</strong></td>
                                                <td>{{ $coupon->updated_at->format('Y-m-d H:i') }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Discount Calculator -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">حاسبة الخصم</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="calc_amount" class="form-label">قيمة الطلب (ريال)</label>
                                            <input type="number" step="0.01" min="0" class="form-control" 
                                                   id="calc_amount" value="100">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">قيمة الخصم</label>
                                            <div class="form-control bg-light" id="calc_discount">0.00 ريال</div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">المبلغ النهائي</label>
                                            <div class="form-control bg-light" id="calc_final">100.00 ريال</div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">الحالة</label>
                                            <div class="form-control bg-light" id="calc_status">جاري الحساب...</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders (Placeholder) -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">الطلبات الحديثة التي استخدمت هذا الكوبون</h5>
                                </div>
                                <div class="card-body">
                                    @if($recentOrders->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>رقم الطلب</th>
                                                        <th>العميل</th>
                                                        <th>قيمة الطلب</th>
                                                        <th>قيمة الخصم</th>
                                                        <th>التاريخ</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($recentOrders as $order)
                                                    <tr>
                                                        <td>{{ $order->order_number }}</td>
                                                        <td>{{ $order->user->name }}</td>
                                                        <td>{{ number_format($order->total_amount, 2) }} ريال</td>
                                                        <td>{{ number_format($order->discount_amount, 2) }} ريال</td>
                                                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center text-muted py-4">
                                            <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                                            <p>لم يتم استخدام هذا الكوبون في أي طلب بعد</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Copy to clipboard function
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const toast = document.createElement('div');
        toast.className = 'toast align-items-center text-white bg-success border-0 position-fixed';
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999;';
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    تم نسخ الكود بنجاح!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        document.body.appendChild(toast);
        
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        // Remove toast after it's hidden
        toast.addEventListener('hidden.bs.toast', function() {
            document.body.removeChild(toast);
        });
    });
}

// Calculate discount
function calculateDiscount() {
    const orderAmount = parseFloat(document.getElementById('calc_amount').value) || 0;
    const couponType = '{{ $coupon->type }}';
    const couponValue = {{ $coupon->value }};
    const minimumAmount = {{ $coupon->minimum_amount }};
    const isValid = {{ $stats['is_valid'] ? 'true' : 'false' }};
    const canBeUsed = {{ $stats['can_be_used'] ? 'true' : 'false' }};
    
    let discount = 0;
    let status = '';
    let statusClass = 'bg-light';
    
    if (!isValid || !canBeUsed) {
        status = '{{ $stats['status_text'] }}';
        statusClass = 'bg-danger text-white';
    } else if (orderAmount < minimumAmount) {
        status = `الطلب أقل من الحد الأدنى (${minimumAmount} ريال)`;
        statusClass = 'bg-warning';
    } else {
        if (couponType === 'percentage') {
            discount = (orderAmount * couponValue) / 100;
        } else {
            discount = Math.min(couponValue, orderAmount);
        }
        status = 'الكوبون صالح للتطبيق';
        statusClass = 'bg-success text-white';
    }
    
    const finalAmount = Math.max(0, orderAmount - discount);
    
    document.getElementById('calc_discount').textContent = discount.toFixed(2) + ' ريال';
    document.getElementById('calc_final').textContent = finalAmount.toFixed(2) + ' ريال';
    document.getElementById('calc_status').textContent = status;
    document.getElementById('calc_status').className = `form-control ${statusClass}`;
}

// Update calculation when amount changes
document.getElementById('calc_amount').addEventListener('input', calculateDiscount);

// Initial calculation
calculateDiscount();
</script>
@endpush