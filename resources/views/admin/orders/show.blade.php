@extends('layouts.admin')

@section('title', 'تفاصيل الطلب - ' . $order->order_number)

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2>تفاصيل الطلب {{ $order->order_number }}</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة التحكم</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">الطلبات</a></li>
                            <li class="breadcrumb-item active">{{ $order->order_number }}</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary px-4">
                        العودة للطلبات
                    </a>
                    <a href="{{ route('admin.orders.invoice', $order) }}" class="btn btn-success px-4">
                        طباعة الفاتورة
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Order Info -->
        <div class="col-md-8">
            <!-- Order Status -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">حالة الطلب</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-4">
                                <label for="status" class="form-label">حالة الطلب</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>قيد التجهيز</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>تم الشحن</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>تم التسليم</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="notes" class="form-label">ملاحظات</label>
                                <input type="text" name="notes" id="notes" class="form-control" 
                                       placeholder="ملاحظات حول تحديث الحالة" value="{{ $order->notes }}">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    تحديث
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Status Timeline -->
                    <div class="mt-4">
                        <h6>تسلسل الحالات:</h6>
                        <div class="timeline">
                            <div class="timeline-item {{ $order->created_at ? 'completed' : '' }}">
                                <div class="timeline-icon">➕</div>
                                <span>تم إنشاء الطلب</span>
                                @if($order->created_at)
                                    <small class="text-muted">{{ $order->created_at->format('Y-m-d H:i') }}</small>
                                @endif
                            </div>
                            <div class="timeline-item {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'completed' : '' }}">
                                <div class="timeline-icon">⚙️</div>
                                <span>قيد التجهيز</span>
                            </div>
                            <div class="timeline-item {{ in_array($order->status, ['shipped', 'delivered']) ? 'completed' : '' }}">
                                <div class="timeline-icon">🚚</div>
                                <span>تم الشحن</span>
                                @if($order->shipped_at)
                                    <small class="text-muted">{{ $order->shipped_at->format('Y-m-d H:i') }}</small>
                                @endif
                            </div>
                            <div class="timeline-item {{ $order->status == 'delivered' ? 'completed' : '' }}">
                                <div class="timeline-icon">✅</div>
                                <span>تم التسليم</span>
                                @if($order->delivered_at)
                                    <small class="text-muted">{{ $order->delivered_at->format('Y-m-d H:i') }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">منتجات الطلب</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>المنتج</th>
                                    <th>الكمية</th>
                                    <th>السعر</th>
                                    <th>الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item->product->images->first())
                                                    <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}" 
                                                         alt="{{ $item->product->name }}" class="me-3" 
                                                         style="width: 50px; height: 50px; object-fit: cover;">
                                                @endif
                                                <div>
                                                    <strong>{{ $item->product->name }}</strong><br>
                                                    <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ number_format($item->price, 2) }} ر.س</td>
                                        <td><strong>{{ number_format($item->total, 2) }} ر.س</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Order Notes -->
            @if($order->notes)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">ملاحظات الطلب</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $order->notes }}</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- Customer Info -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">معلومات العميل</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>{{ $order->user->name }}</strong><br>
                        <small class="text-muted">{{ $order->user->email }}</small>
                    </div>
                    @if($order->user->phone)
                        <div class="mb-3">
                            <span class="text-muted">الهاتف:</span>
                            {{ $order->user->phone }}
                        </div>
                    @endif
                    @if($order->user->city)
                        <div class="mb-3">
                            <span class="text-muted">المدينة:</span>
                            {{ $order->user->city }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Summary -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">ملخص الطلب</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>المبلغ الفرعي:</span>
                        <span>{{ number_format($order->total_amount - $order->shipping_amount - $order->tax_amount + $order->discount_amount, 2) }} ر.س</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>الشحن:</span>
                        <span>{{ number_format($order->shipping_amount, 2) }} ر.س</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>الضريبة:</span>
                        <span>{{ number_format($order->tax_amount, 2) }} ر.س</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>الخصم:</span>
                            <span>-{{ number_format($order->discount_amount, 2) }} ر.س</span>
                        </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>الإجمالي:</strong>
                        <strong>{{ number_format($order->total_amount, 2) }} ر.س</strong>
                    </div>
                </div>
            </div>

            <!-- Payment & Shipping Info -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">معلومات الدفع والشحن</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>طريقة الدفع:</strong><br>
                        <span class="badge badge-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                            {{ $order->payment_method }}
                        </span>
                    </div>
                    <div class="mb-3">
                        <strong>حالة الدفع:</strong><br>
                        <span class="badge badge-{{ $order->payment_status == 'paid' ? 'success' : ($order->payment_status == 'failed' ? 'danger' : 'warning') }}">
                            {{ $order->payment_status_label }}
                        </span>
                    </div>
                    @if($order->shippingMethod)
                        <div class="mb-3">
                            <strong>طريقة الشحن:</strong><br>
                            {{ $order->shippingMethod->name }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Addresses -->
            @if($order->shipping_address)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">عنوان الشحن</h5>
                    </div>
                    <div class="card-body">
                        @if(is_array($order->shipping_address))
                            <address class="mb-0">
                                {{ $order->shipping_address['name'] ?? '' }}<br>
                                {{ $order->shipping_address['address'] ?? '' }}<br>
                                {{ $order->shipping_address['city'] ?? '' }}<br>
                                {{ $order->shipping_address['phone'] ?? '' }}
                            </address>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    padding-bottom: 20px;
    border-left: 2px solid #e9ecef;
}

.timeline-item:last-child {
    border-left: none;
}

.timeline-icon {
    position: absolute;
    left: -12px;
    top: 0;
    background: #fff;
    border: 2px solid #e9ecef;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.timeline-item.completed .timeline-icon {
    border-color: #28a745;
    background: #f8fff9;
}

.timeline-item span {
    margin-left: 15px;
    display: block;
    font-weight: 500;
}

.timeline-item small {
    margin-left: 15px;
    display: block;
    margin-top: 5px;
}

.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}

.border-left-danger {
    border-left: 0.25rem solid #e74a3b !important;
}

.text-gray-800 {
    color: #5a5c69 !important;
}

.text-xs {
    font-size: 0.7rem;
}

.font-weight-bold {
    font-weight: 700 !important;
}
</style>
@endpush