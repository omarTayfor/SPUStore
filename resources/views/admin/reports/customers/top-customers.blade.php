@extends('layouts.admin')

@section('title', 'تقرير العملاء الأعلى شراءً')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">تقرير العملاء الأعلى شراءً</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-success btn-sm" onclick="exportReport('excel')">
                            <i class="fas fa-file-excel"></i> تصدير Excel
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="exportReport('pdf')">
                            <i class="fas fa-file-pdf"></i> تصدير PDF
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('admin.reports.customers.top-customers') }}" class="row g-3">
                                <div class="col-md-3">
                                    <label for="limit" class="form-label">عدد العملاء</label>
                                    <select name="limit" id="limit" class="form-select">
                                        <option value="10" {{ $limit == 10 ? 'selected' : '' }}>10</option>
                                        <option value="20" {{ $limit == 20 ? 'selected' : '' }}>20</option>
                                        <option value="50" {{ $limit == 50 ? 'selected' : '' }}>50</option>
                                        <option value="100" {{ $limit == 100 ? 'selected' : '' }}>100</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> بحث
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Results Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>اسم العميل</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الهاتف</th>
                                    <th>المدينة</th>
                                    <th>عدد الطلبات</th>
                                    <th>إجمالي المشتريات</th>
                                    <th>متوسط قيمة الطلب</th>
                                    <th>أول طلب</th>
                                    <th>آخر طلب</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topCustomers as $index => $customer)
                                    <tr>
                                        <td>
                                            @if($index < 3)
                                                <span class="badge bg-warning">
                                                    @if($index == 0) 🥇
                                                    @elseif($index == 1) 🥈
                                                    @else 🥉
                                                    @endif
                                                </span>
                                            @else
                                                {{ $index + 1 }}
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $customer->name }}</strong>
                                        </td>
                                        <td>
                                            <a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a>
                                        </td>
                                        <td>
                                            @if($customer->phone)
                                                <a href="tel:{{ $customer->phone }}">{{ $customer->phone }}</a>
                                            @else
                                                <span class="text-muted">غير محدد</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $customer->city ?? 'غير محدد' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ number_format($customer->orders_count) }}</span>
                                        </td>
                                        <td>
                                            <strong class="text-success">{{ number_format($customer->total_spent, 2) }} ر.س</strong>
                                        </td>
                                        <td>
                                            {{ number_format($customer->average_order_value, 2) }} ر.س
                                        </td>
                                        <td>
                                            @if($customer->first_order_date)
                                                <small>{{ \Carbon\Carbon::parse($customer->first_order_date)->format('Y-m-d') }}</small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($customer->last_order_date)
                                                <small>{{ \Carbon\Carbon::parse($customer->last_order_date)->diffForHumans() }}</small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.customers.show', $customer) }}" 
                                                   class="btn btn-sm btn-info" title="عرض تفاصيل العميل">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.reports.customers.orders', ['customer_id' => $customer->id]) }}" 
                                                   class="btn btn-sm btn-primary" title="عرض طلبات العميل">
                                                    <i class="fas fa-shopping-cart"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center text-muted py-4">
                                            <i class="fas fa-users fa-3x mb-3"></i>
                                            <br>
                                            لا توجد بيانات عملاء
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($topCustomers->count() > 0)
                        <!-- Customer Insights -->
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">أعلى عميل</h5>
                                        @if($topCustomers->first())
                                            <h3 class="text-success">{{ number_format($topCustomers->first()->total_spent, 2) }} ر.س</h3>
                                            <p class="text-muted">{{ $topCustomers->first()->name }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">متوسط المشتريات</h5>
                                        <h3 class="text-info">{{ number_format($topCustomers->avg('total_spent'), 2) }} ر.س</h3>
                                        <p class="text-muted">للعملاء الأعلى شراءً</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">متوسط عدد الطلبات</h5>
                                        <h3 class="text-warning">{{ number_format($topCustomers->avg('orders_count'), 1) }}</h3>
                                        <p class="text-muted">طلب لكل عميل</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>ملاحظة:</strong> يتم حساب المشتريات بناءً على الطلبات المكتملة والمشحونة فقط (باستثناء الطلبات الملغية).
                                    العملاء مرتبون حسب إجمالي قيمة مشترياتهم.
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportReport(format) {
    const params = new URLSearchParams(window.location.search);
    params.set('format', format);
    params.set('type', 'top_customers');
    
    window.location.href = '{{ route("admin.reports.customers.export") }}?' + params.toString();
}
</script>
@endsection