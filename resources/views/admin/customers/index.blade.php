@extends('layouts.admin')

@section('title', 'إدارة العملاء')

@section('breadcrumb')
    <li class="breadcrumb-item active">العملاء</li>
@endsection

@section('content')
<!-- Header Actions -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0"><i class="fas fa-users me-2"></i>إدارة العملاء</h2>
        <p class="text-muted mb-0">إدارة جميع عملاء المتجر</p>
    </div>
    <div>
        <a href="{{ route('admin.customers.create') }}" class="admin-btn admin-btn-primary">
            <i class="fas fa-plus me-2"></i>إضافة عميل جديد
        </a>
    </div>
</div>

<!-- Filters -->
<div class="admin-filters">
    <form method="GET" action="{{ route('admin.customers.index') }}" class="row g-3">
        <div class="col-md-4">
            <div class="admin-filter-group">
                <label class="admin-filter-label">البحث</label>
                <div class="admin-search">
                    <input type="text" name="search" class="admin-search-input" 
                           placeholder="البحث بالاسم أو البريد الإلكتروني..." 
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
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                </select>
            </div>
        </div>
        
        <div class="col-md-2">
            <div class="admin-filter-group">
                <label class="admin-filter-label">تاريخ التسجيل</label>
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
                <label class="admin-filter-label">الترتيب</label>
                <select name="sort" class="admin-form-control">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>الأحدث</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>الأقدم</option>
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>الاسم</option>
                    <option value="orders" {{ request('sort') == 'orders' ? 'selected' : '' }}>عدد الطلبات</option>
                </select>
            </div>
        </div>
        
        <div class="col-md-2">
            <div class="admin-filter-group">
                <label class="admin-filter-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="admin-btn admin-btn-accent">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="{{ route('admin.customers.index') }}" class="admin-btn admin-btn-outline">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Customers Table -->
<div class="admin-table">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>العميل</th>
                <th>البريد الإلكتروني</th>
                <th>الهاتف</th>
                <th>المدينة</th>
                <th>عدد الطلبات</th>
                <th>إجمالي المشتريات</th>
                <th>تاريخ التسجيل</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($customers) && $customers->count() > 0)
                @foreach($customers as $customer)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 40px; height: 40px;">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 me-3">
                                    <div class="fw-bold">{{ $customer->name }}</div>
                                    <small class="text-muted">ID: {{ $customer->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div>{{ $customer->email }}</div>
                            @if($customer->email_verified_at)
                                <small class="text-success">
                                    <i class="fas fa-check-circle"></i> مفعل
                                </small>
                            @else
                                <small class="text-warning">
                                    <i class="fas fa-exclamation-circle"></i> غير مفعل
                                </small>
                            @endif
                        </td>
                        <td>
                            @if($customer->phone)
                                {{ $customer->phone }}
                            @else
                                <span class="text-muted">غير محدد</span>
                            @endif
                        </td>
                        <td>
                            @if($customer->city)
                                {{ $customer->city }}
                            @else
                                <span class="text-muted">غير محدد</span>
                            @endif
                        </td>
                        <td>
                            <div class="admin-badge admin-badge-primary">{{ $customer->orders_count ?? 0 }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-success">{{ number_format($customer->total_spent ?? 0) }} ر.س</div>
                        </td>
                        <td>
                            <div>{{ $customer->created_at->format('Y-m-d') }}</div>
                            <small class="text-muted">{{ $customer->created_at->diffForHumans() }}</small>
                        </td>
                        <td>
                            @if($customer->is_active)
                                <span class="admin-badge admin-badge-success">نشط</span>
                            @else
                                <span class="admin-badge admin-badge-danger">غير نشط</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.customers.show', $customer) }}" 
                                   class="admin-btn admin-btn-outline btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.customers.edit', $customer) }}" 
                                   class="admin-btn admin-btn-outline btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="admin-btn admin-btn-danger btn-sm" 
                                        onclick="toggleCustomerStatus({{ $customer->id }}, {{ $customer->is_active ? 'false' : 'true' }})">
                                    <i class="fas fa-{{ $customer->is_active ? 'ban' : 'check' }}"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="9" class="text-center py-5">
                        <div class="admin-empty-state">
                            <i class="fas fa-users"></i>
                            <h4>لا يوجد عملاء</h4>
                            <p>لم يتم تسجيل أي عملاء بعد</p>
                            <a href="{{ route('admin.customers.create') }}" class="admin-btn admin-btn-primary">
                                <i class="fas fa-plus me-2"></i>إضافة عميل جديد
                            </a>
                        </div>
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

<!-- Pagination -->
@if(isset($customers) && $customers->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $customers->links() }}
    </div>
@endif

<!-- Status Toggle Form -->
<form id="statusToggleForm" method="POST" style="display: none;">
    @csrf
    @method('PATCH')
</form>
@endsection

@push('scripts')
<script>
function toggleCustomerStatus(customerId, newStatus) {
    const statusText = newStatus === 'true' ? 'تفعيل' : 'إلغاء تفعيل';
    if (confirm(`هل أنت متأكد من ${statusText} هذا العميل؟`)) {
        const form = document.getElementById('statusToggleForm');
        form.action = `/admin/customers/${customerId}/toggle-status`;
        
        // إضافة حقل الحالة الجديدة
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'is_active';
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