@extends('layouts.admin')

@section('title', 'تفاصيل طريقة الدفع - ' . $paymentMethod->name)

@section('content')
<div class="container-fluid">
    <!-- Payment Method Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="payment-icon me-3">
                                    @switch($paymentMethod->slug)
                                        @case('cash')
                                            💵
                                            @break
                                        @case('bank-transfer')
                                            🏦
                                            @break
                                        @case('credit-card')
                                            💳
                                            @break
                                        @case('paypal')
                                            🅿️
                                            @break
                                        @default
                                            💰
                                    @endswitch
                                </div>
                                <div>
                                    <h3 class="mb-1">{{ $paymentMethod->name }}</h3>
                                    <p class="text-muted mb-0">
                                        <i class="fas fa-tag me-1"></i> {{ $paymentMethod->slug }}
                                        <span class="ms-3">
                                            <i class="fas fa-calendar me-1"></i> 
                                            تاريخ الإنشاء: {{ $paymentMethod->created_at->format('Y-m-d H:i') }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="mb-2">
                                @if($paymentMethod->is_active)
                                    <span class="badge badge-success fs-6">نشط</span>
                                @else
                                    <span class="badge badge-danger fs-6">غير نشط</span>
                                @endif
                            </div>
                            <div class="mb-3">
                                <form action="{{ route('admin.payment-methods.toggle-status', $paymentMethod) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" 
                                            class="btn {{ $paymentMethod->is_active ? 'btn-warning' : 'btn-success' }}"
                                            onclick="return confirm('هل تريد تغيير حالة طريقة الدفع؟')">
                                        @if($paymentMethod->is_active)
                                            <i class="fas fa-toggle-off"></i> تعطيل
                                        @else
                                            <i class="fas fa-toggle-on"></i> تفعيل
                                        @endif
                                    </button>
                                </form>
                            </div>
                            <a href="{{ route('admin.payment-methods.edit', $paymentMethod) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> تعديل
                            </a>
                            <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> العودة للقائمة
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-shopping-cart fa-2x text-primary mb-2"></i>
                    <h4 class="mb-1">{{ $paymentMethod->orders->count() }}</h4>
                    <p class="text-muted mb-0">إجمالي الطلبات</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-money-bill-wave fa-2x text-success mb-2"></i>
                    <h4 class="mb-1">{{ number_format($paymentMethod->orders->sum('total_amount'), 2) }} ر.س</h4>
                    <p class="text-muted mb-0">إجمالي المبيعات</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-chart-line fa-2x text-info mb-2"></i>
                    <h4 class="mb-1">{{ number_format($paymentMethod->orders->avg('total_amount') ?? 0, 2) }} ر.س</h4>
                    <p class="text-muted mb-0">متوسط قيمة الطلب</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-sort-numeric-up fa-2x text-warning mb-2"></i>
                    <h4 class="mb-1">{{ $paymentMethod->sort_order }}</h4>
                    <p class="text-muted mb-0">ترتيب العرض</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Method Details and Configuration -->
    <div class="row">
        <!-- Payment Method Information -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">معلومات طريقة الدفع</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>الاسم:</strong></td>
                            <td>{{ $paymentMethod->name }}</td>
                        </tr>
                        <tr>
                            <td><strong>الرمز:</strong></td>
                            <td><code>{{ $paymentMethod->slug }}</code></td>
                        </tr>
                        <tr>
                            <td><strong>الوصف:</strong></td>
                            <td>{{ $paymentMethod->description ?? 'لا يوجد وصف' }}</td>
                        </tr>
                        <tr>
                            <td><strong>ترتيب العرض:</strong></td>
                            <td>{{ $paymentMethod->sort_order }}</td>
                        </tr>
                        <tr>
                            <td><strong>الحالة:</strong></td>
                            <td>
                                @if($paymentMethod->is_active)
                                    <span class="badge badge-success">نشط</span>
                                @else
                                    <span class="badge badge-danger">غير نشط</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>تاريخ الإنشاء:</strong></td>
                            <td>{{ $paymentMethod->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>آخر تحديث:</strong></td>
                            <td>{{ $paymentMethod->updated_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Configuration Details -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">إعدادات طريقة الدفع</h5>
                </div>
                <div class="card-body">
                    @if($paymentMethod->config && count($paymentMethod->config) > 0)
                        <table class="table table-borderless">
                            @foreach($paymentMethod->config as $key => $value)
                                <tr>
                                    <td><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong></td>
                                    <td>
                                        @if(is_array($value))
                                            <pre class="bg-light p-2 rounded">{{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                        @elseif(is_bool($value))
                                            <span class="badge badge-{{ $value ? 'success' : 'danger' }}">
                                                {{ $value ? 'نعم' : 'لا' }}
                                            </span>
                                        @elseif(is_numeric($value))
                                            <code>{{ $value }}</code>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-cog fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">لا توجد إعدادات</h5>
                            <p class="text-muted">لم يتم تكوين أي إعدادات خاصة لهذه طريقة الدفع.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    @if($paymentMethod->orders->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">الطلبات الحديثة</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>رقم الطلب</th>
                                    <th>العميل</th>
                                    <th>التاريخ</th>
                                    <th>الحالة</th>
                                    <th>المبلغ</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($paymentMethod->orders->take(10) as $order)
                                    <tr>
                                        <td>
                                            <strong>#{{ $order->order_number ?? $order->id }}</strong>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.customers.show', $order->user) }}">
                                                {{ $order->user->name }}
                                            </a>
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
                                            <a href="{{ route('admin.orders.show', $order) }}" 
                                               class="btn btn-sm btn-info" 
                                               title="عرض تفاصيل الطلب">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($paymentMethod->orders->count() > 10)
                        <div class="text-center mt-3">
                            <p class="text-muted">عرض 10 من أصل {{ $paymentMethod->orders->count() }} طلب</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.payment-icon {
    font-size: 3em;
    width: 80px;
    text-align: center;
}
</style>
@endpush