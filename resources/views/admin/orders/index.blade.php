@extends('layouts.admin')

@section('title', 'إدارة الطلبات')

@section('breadcrumb')
    <li class="breadcrumb-item active">الطلبات</li>
@endsection

@section('content')
<!-- Header Actions -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>إدارة الطلبات</h2>
        <p class="text-muted mb-0">إدارة جميع طلبات المتجر</p>
    </div>
    <div>
        <a href="{{ route('admin.orders.export') }}" class="admin-btn admin-btn-outline">
            <i class="fas fa-download me-2"></i>تصدير الطلبات
        </a>
    </div>
</div>

<!-- Order Statistics -->
<div class="row mb-4">
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="admin-stat-card primary">
            <div class="admin-stat-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="admin-stat-number">{{ $stats['total_orders'] ?? 0 }}</div>
            <div class="admin-stat-label">إجمالي الطلبات</div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="admin-stat-card success">
            <div class="admin-stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="admin-stat-number">{{ $stats['completed_orders'] ?? 0 }}</div>
            <div class="admin-stat-label">طلبات مكتملة</div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="admin-stat-card warning">
            <div class="admin-stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="admin-stat-number">{{ $stats['pending_orders'] ?? 0 }}</div>
            <div class="admin-stat-label">طلبات معلقة</div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="admin-stat-card danger">
            <div class="admin-stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="admin-stat-number">{{ number_format($stats['total_revenue'] ?? 0) }}</div>
            <div class="admin-stat-label">إجمالي الإيرادات</div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="admin-filters">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3">
        <div class="col-md-3">
            <div class="admin-filter-group">
                <label class="admin-filter-label">البحث</label>
                <div class="admin-search">
                    <input type="text" name="search" class="admin-search-input" 
                           placeholder="البحث برقم الطلب أو اسم العميل..." 
                           value="{{ request('search') }}">
                    <i class="fas fa-search admin-search-icon"></i>
                </div>
            </div>
        </div>
        
        <div class="col-md-2">
            <div class="admin-filter-group">
                <label class="admin-filter-label">الحالة</label>
                <select name="status" class="admin-form-control">
                    <option value="">جميع الحالات</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>معلق</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>قيد المعالجة</option>
                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>تم الشحن</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>تم التسليم</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                </select>
            </div>
        </div>
        
        <div class="col-md-2">
            <div class="admin-filter-group">
                <label class="admin-filter-label">تاريخ الطلب</label>
                <select name="date_range" class="admin-form-control">
                    <option value="">جميع التواريخ</option>
                    <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>اليوم</option>
                    <option value="week" {{ request('date_range') == 'week' ? 'selected' : '' }}>هذا الأسبوع</option>
                    <option value="month" {{ request('date_range') == 'month' ? 'selected' : '' }}>هذا الشهر</option>
                    <option value="year" {{ request('date_range') == 'year' ? 'selected' : '' }}>هذا العام</option>
                </select>
            </div>
        </div>
        
        <div class="col-md-2">
            <div class="admin-filter-group">
                <label class="admin-filter-label">طريقة الدفع</label>
                <select name="payment_method" class="admin-form-control">
                    <option value="">جميع الطرق</option>
                    <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>نقدي</option>
                    <option value="card" {{ request('payment_method') == 'card' ? 'selected' : '' }}>بطاقة ائتمان</option>
                    <option value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>تحويل بنكي</option>
                </select>
            </div>
        </div>
        
        <div class="col-md-2">
            <div class="admin-filter-group">
                <label class="admin-filter-label">الترتيب</label>
                <select name="sort" class="admin-form-control">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>الأحدث</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>الأقدم</option>
                    <option value="amount_high" {{ request('sort') == 'amount_high' ? 'selected' : '' }}>الأعلى قيمة</option>
                    <option value="amount_low" {{ request('sort') == 'amount_low' ? 'selected' : '' }}>الأقل قيمة</option>
                </select>
            </div>
        </div>
        
        <div class="col-md-1">
            <div class="admin-filter-group">
                <label class="admin-filter-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="admin-btn admin-btn-accent">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="{{ route('admin.orders.index') }}" class="admin-btn admin-btn-outline">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Orders Table -->
<div class="admin-table">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>رقم الطلب</th>
                <th>العميل</th>
                <th>المنتجات</th>
                <th>المبلغ الإجمالي</th>
                <th>طريقة الدفع</th>
                <th>الحالة</th>
                <th>تاريخ الطلب</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($orders) && $orders->count() > 0)
                @foreach($orders as $order)
                    <tr>
                        <td>
                            <div class="fw-bold">#{{ $order->id }}</div>
                            <small class="text-muted">{{ $order->order_number ?? 'N/A' }}</small>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 35px; height: 35px;">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 me-3">
                                    <div class="fw-bold">{{ $order->customer->name ?? 'عميل غير محدد' }}</div>
                                    <small class="text-muted">{{ $order->customer->email ?? 'N/A' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="admin-badge admin-badge-primary">{{ $order->items_count ?? 0 }} منتج</div>
                            @if($order->items_count > 1)
                                <small class="text-muted d-block">+{{ $order->items_count - 1 }} أخرى</small>
                            @endif
                        </td>
                        <td>
                            <div class="fw-bold text-success">{{ number_format($order->total) }} ر.س</div>
                            @if($order->discount > 0)
                                <small class="text-muted">خصم: {{ number_format($order->discount) }} ر.س</small>
                            @endif
                        </td>
                        <td>
                            @switch($order->payment_method)
                                @case('cash')
                                    <span class="admin-badge admin-badge-success">نقدي</span>
                                    @break
                                @case('card')
                                    <span class="admin-badge admin-badge-primary">بطاقة ائتمان</span>
                                    @break
                                @case('bank_transfer')
                                    <span class="admin-badge admin-badge-warning">تحويل بنكي</span>
                                    @break
                                @default
                                    <span class="admin-badge admin-badge-secondary">{{ $order->payment_method ?? 'غير محدد' }}</span>
                            @endswitch
                        </td>
                        <td>
                            @switch($order->status)
                                @case('pending')
                                    <span class="admin-badge admin-badge-warning">معلق</span>
                                    @break
                                @case('processing')
                                    <span class="admin-badge admin-badge-info">قيد المعالجة</span>
                                    @break
                                @case('shipped')
                                    <span class="admin-badge admin-badge-primary">تم الشحن</span>
                                    @break
                                @case('delivered')
                                    <span class="admin-badge admin-badge-success">تم التسليم</span>
                                    @break
                                @case('cancelled')
                                    <span class="admin-badge admin-badge-danger">ملغي</span>
                                    @break
                                @default
                                    <span class="admin-badge admin-badge-secondary">{{ $order->status ?? 'غير محدد' }}</span>
                            @endswitch
                        </td>
                        <td>
                            <div>{{ $order->created_at->format('Y-m-d') }}</div>
                            <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.orders.show', $order) }}" 
                                   class="admin-btn admin-btn-outline btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <div class="dropdown">
                                    <button class="admin-btn admin-btn-outline btn-sm dropdown-toggle" 
                                            type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-cog"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="#" onclick="updateOrderStatus({{ $order->id }}, 'processing')">
                                            <i class="fas fa-cog me-2"></i>قيد المعالجة
                                        </a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateOrderStatus({{ $order->id }}, 'shipped')">
                                            <i class="fas fa-shipping-fast me-2"></i>تم الشحن
                                        </a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateOrderStatus({{ $order->id }}, 'delivered')">
                                            <i class="fas fa-check-circle me-2"></i>تم التسليم
                                        </a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateOrderStatus({{ $order->id }}, 'cancelled')">
                                            <i class="fas fa-times-circle me-2"></i>إلغاء الطلب
                                        </a></li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <div class="admin-empty-state">
                            <i class="fas fa-shopping-cart"></i>
                            <h4>لا توجد طلبات</h4>
                            <p>لم يتم إنشاء أي طلبات بعد</p>
                        </div>
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

<!-- Pagination -->
@if(isset($orders) && $orders->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $orders->links() }}
    </div>
@endif

<!-- Status Update Form -->
<form id="statusUpdateForm" method="POST" style="display: none;">
    @csrf
    @method('PATCH')
</form>
@endsection

@push('scripts')
<script>
function updateOrderStatus(orderId, newStatus) {
    const statusTexts = {
        'processing': 'قيد المعالجة',
        'shipped': 'تم الشحن',
        'delivered': 'تم التسليم',
        'cancelled': 'إلغاء الطلب'
    };
    
    if (confirm(`هل أنت متأكد من تغيير حالة الطلب إلى "${statusTexts[newStatus]}"؟`)) {
        const form = document.getElementById('statusUpdateForm');
        form.action = `/admin/orders/${orderId}/status`;
        
        // إضافة حقل الحالة الجديدة
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = newStatus;
        form.appendChild(statusInput);
        
        form.submit();
    }
}

// Auto-submit search form on enter
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.closest('form').submit();
            }
        });
    }
    
    // Add loading state to action buttons
    const actionButtons = document.querySelectorAll('.admin-btn');
    actionButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (this.type === 'submit' || this.href) {
                this.classList.add('loading');
            }
        });
    });
});
</script>
@endpush