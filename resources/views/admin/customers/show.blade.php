@extends('layouts.admin')

@section('title', 'تفاصيل العميل - ' . $customer->name)

@section('content')
<div class="container-fluid">
    <!-- Customer Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="avatar-lg bg-primary rounded-circle d-flex align-items-center justify-content-center text-white me-3">
                                    {{ strtoupper(substr($customer->name, 0, 2)) }}
                                </div>
                                <div>
                                    <h3 class="mb-1">{{ $customer->name }}</h3>
                                    <p class="text-muted mb-0">
                                        البريد: {{ $customer->email }}
                                        @if($customer->phone)
                                            <span class="ms-3">
                                                الهاتف: {{ $customer->phone }}
                                            </span>
                                        @endif
                                    </p>
                                    <p class="text-muted mb-0">
                                        عضو منذ {{ $customer->created_at->format('Y-m-d') }}
                                        @if($customer->city)
                                            <span class="ms-3">
                                                المدينة: {{ $customer->city }}
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="mb-2">
                                @if($customer->is_blocked)
                                    <span class="badge badge-danger fs-6">حساب محظور</span>
                                @elseif($customer->is_active)
                                    <span class="badge badge-success fs-6">حساب نشط</span>
                                @else
                                    <span class="badge badge-warning fs-6">حساب غير نشط</span>
                                @endif
                            </div>
                            <div class="mb-3">
                                @if($customer->is_blocked)
                                    <form action="{{ route('admin.customers.toggle-status', $customer) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success" 
                                                onclick="return confirm('هل أنت متأكد من إلغاء حظر هذا العميل؟')">
                                            إلغاء الحظر
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.customers.toggle-status', $customer) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('هل أنت متأكد من حظر هذا العميل؟')">
                                            حظر العميل
                                        </button>
                                    </form>
                                @endif
                            </div>
                            <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-warning">
                                تعديل البيانات
                            </a>
                            <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">
                                العودة للقائمة
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card text-center border-left-primary shadow">
                <div class="card-body">
                    <div class="display-6 text-primary mb-2">🛒</div>
                    <h4 class="mb-1">{{ $stats['total_orders'] }}</h4>
                    <p class="text-muted mb-0">إجمالي الطلبات</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center border-left-success shadow">
                <div class="card-body">
                    <div class="display-6 text-success mb-2">✅</div>
                    <h4 class="mb-1">{{ $stats['completed_orders'] }}</h4>
                    <p class="text-muted mb-0">طلبات مكتملة</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center border-left-danger shadow">
                <div class="card-body">
                    <div class="display-6 text-danger mb-2">❌</div>
                    <h4 class="mb-1">{{ $stats['cancelled_orders'] }}</h4>
                    <p class="text-muted mb-0">طلبات ملغية</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-left-success shadow">
                <div class="card-body">
                    <div class="display-6 text-success mb-2">💰</div>
                    <h4 class="mb-1">{{ number_format($stats['total_spent'], 2) }} ر.س</h4>
                    <p class="text-muted mb-0">إجمالي المشتريات</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center border-left-info shadow">
                <div class="card-body">
                    <div class="display-6 text-info mb-2">📊</div>
                    <h4 class="mb-1">{{ number_format($stats['average_order_value'], 2) }} ر.س</h4>
                    <p class="text-muted mb-0">متوسط قيمة الطلب</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer Details and Orders -->
    <div class="row">
        <!-- Customer Information -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">معلومات العميل</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>الاسم:</strong></td>
                            <td>{{ $customer->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>البريد الإلكتروني:</strong></td>
                            <td>{{ $customer->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>الهاتف:</strong></td>
                            <td>{{ $customer->phone ?? 'غير محدد' }}</td>
                        </tr>
                        <tr>
                            <td><strong>المدينة:</strong></td>
                            <td>{{ $customer->city ?? 'غير محدد' }}</td>
                        </tr>
                        <tr>
                            <td><strong>العنوان:</strong></td>
                            <td>{{ $customer->address ?? 'غير محدد' }}</td>
                        </tr>
                        <tr>
                            <td><strong>تاريخ التسجيل:</strong></td>
                            <td>{{ $customer->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>آخر طلب:</strong></td>
                            <td>
                                @if($stats['last_order_date'])
                                    {{ $stats['last_order_date']->format('Y-m-d') }}
                                @else
                                    لا توجد طلبات
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>حالة الحساب:</strong></td>
                            <td>
                                @if($customer->is_blocked)
                                    <span class="badge badge-danger">محظور</span>
                                @elseif($customer->is_active)
                                    <span class="badge badge-success">نشط</span>
                                @else
                                    <span class="badge badge-warning">غير نشط</span>
                                @endif
                            </td>
                        </tr>
                        @if($customer->is_blocked)
                        <tr>
                            <td><strong>تاريخ الحظر:</strong></td>
                            <td>{{ $customer->blocked_at ? $customer->blocked_at->format('Y-m-d H:i') : 'غير محدد' }}</td>
                        </tr>
                        <tr>
                            <td><strong>سبب الحظر:</strong></td>
                            <td>{{ $customer->block_reason ?? 'غير محدد' }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <!-- Orders History -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">سجل الطلبات</h5>
                </div>
                <div class="card-body">
                    @if($customer->orders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>رقم الطلب</th>
                                        <th>التاريخ</th>
                                        <th>الحالة</th>
                                        <th>المبلغ</th>
                                        <th>عدد المنتجات</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($customer->orders as $order)
                                        <tr>
                                            <td>
                                                <strong>#{{ $order->order_number ?? $order->id }}</strong>
                                            </td>
                                            <td>
                                                <small>{{ $order->created_at->format('Y-m-d H:i') }}</small>
                                            </td>
                                            <td>
                                                @php
                                                    $statusClass = match($order->status) {
                                                        'pending' => 'warning',
                                                        'processing' => 'info',
                                                        'shipped' => 'primary',
                                                        'delivered' => 'success',
                                                        'cancelled' => 'danger',
                                                        default => 'secondary'
                                                    };
                                                @endphp
                                                <span class="badge badge-{{ $statusClass }}">
                                                    {{ $order->status_label }}
                                                </span>
                                            </td>
                                            <td>
                                                <strong>{{ number_format($order->total_amount, 2) }} ر.س</strong>
                                            </td>
                                            <td>
                                                <span class="badge badge-light">
                                                    {{ $order->items->sum('quantity') }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.orders.show', $order) }}" 
                                                   class="btn btn-sm btn-outline-info" 
                                                   title="عرض تفاصيل الطلب">
                                                    عرض
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="display-1 text-muted mb-3">🛒</div>
                            <h5 class="text-muted">لا توجد طلبات</h5>
                            <p class="text-muted">لم يقم هذا العميل بأي طلبات حتى الآن.</p>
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
.avatar-lg {
    width: 60px;
    height: 60px;
    font-size: 20px;
    font-weight: bold;
}
</style>
@endpush