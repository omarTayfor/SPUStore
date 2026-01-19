@extends('layouts.admin')

@section('title', 'تفاصيل طريقة الشحن')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">تفاصيل طريقة الشحن: {{ $shippingMethod->name }}</h3>
                    <div>
                        <a href="{{ route('admin.shipping-methods.edit', $shippingMethod) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        <a href="{{ route('admin.shipping-methods.index') }}" class="btn btn-secondary">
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
                                            <td><strong>الاسم:</strong></td>
                                            <td>{{ $shippingMethod->name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>الوصف:</strong></td>
                                            <td>{{ $shippingMethod->description ?: 'لا يوجد وصف' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>الحالة:</strong></td>
                                            <td>
                                                <span class="badge {{ $shippingMethod->is_active ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $shippingMethod->is_active ? 'نشط' : 'غير نشط' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>تاريخ الإنشاء:</strong></td>
                                            <td>{{ $shippingMethod->created_at->format('Y-m-d H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>آخر تحديث:</strong></td>
                                            <td>{{ $shippingMethod->updated_at->format('Y-m-d H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Cost Information -->
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">معلومات التكلفة</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>التكلفة الأساسية:</strong></td>
                                            <td>
                                                <span class="badge bg-info fs-6">{{ number_format($shippingMethod->base_cost, 2) }} ريال</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>تكلفة الكيلوجرام:</strong></td>
                                            <td>
                                                <span class="badge bg-secondary fs-6">{{ number_format($shippingMethod->cost_per_kg, 2) }} ريال</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>المدة المتوقعة:</strong></td>
                                            <td>
                                                <span class="badge bg-warning text-dark fs-6">{{ $shippingMethod->estimated_days }} يوم</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>عدد الطلبات:</strong></td>
                                            <td>
                                                <span class="badge bg-primary fs-6">{{ $ordersCount }} طلب</span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Zones -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">مناطق الشحن</h5>
                                </div>
                                <div class="card-body">
                                    @if($shippingMethod->zones && count($shippingMethod->zones) > 0)
                                        <div class="row">
                                            @foreach($shippingMethod->zones as $zone)
                                            <div class="col-md-6 mb-3">
                                                <div class="card border-primary">
                                                    <div class="card-header bg-primary text-white">
                                                        <h6 class="mb-0">{{ $zone['name'] }}</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="mb-2">
                                                            <strong>التكلفة الإضافية:</strong>
                                                            <span class="badge bg-info">{{ number_format($zone['additional_cost'] ?? 0, 2) }} ريال</span>
                                                        </div>
                                                        
                                                        @if(!empty($zone['countries']))
                                                        <div class="mb-2">
                                                            <strong>الدول:</strong>
                                                            <div class="mt-1">
                                                                @foreach($zone['countries'] as $country)
                                                                    <span class="badge bg-success me-1 mb-1">{{ $country }}</span>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                        @endif
                                                        
                                                        @if(!empty($zone['cities']))
                                                        <div class="mb-2">
                                                            <strong>المدن:</strong>
                                                            <div class="mt-1">
                                                                @foreach($zone['cities'] as $city)
                                                                    <span class="badge bg-secondary me-1 mb-1">{{ $city }}</span>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center text-muted py-4">
                                            <i class="fas fa-map-marker-alt fa-3x mb-3"></i>
                                            <p>لا توجد مناطق شحن محددة</p>
                                            <a href="{{ route('admin.shipping-methods.edit', $shippingMethod) }}" class="btn btn-primary">
                                                إضافة مناطق الشحن
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cost Calculator -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">حاسبة التكلفة</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="calc_weight" class="form-label">الوزن (كجم)</label>
                                            <input type="number" step="0.1" min="0" class="form-control" 
                                                   id="calc_weight" value="1">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="calc_zone" class="form-label">المنطقة</label>
                                            <select class="form-select" id="calc_zone">
                                                <option value="">بدون منطقة محددة</option>
                                                @if($shippingMethod->zones)
                                                    @foreach($shippingMethod->zones as $zone)
                                                        <option value="{{ $zone['name'] }}" data-cost="{{ $zone['additional_cost'] ?? 0 }}">
                                                            {{ $zone['name'] }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">التكلفة الإجمالية</label>
                                            <div class="form-control bg-light" id="calc_result">
                                                {{ number_format($shippingMethod->base_cost, 2) }} ريال
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">المدة المتوقعة</label>
                                            <div class="form-control bg-light">
                                                {{ $shippingMethod->estimated_days }} يوم
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="alert alert-info">
                                                <strong>تفاصيل الحساب:</strong>
                                                <div id="calc_breakdown">
                                                    التكلفة الأساسية: {{ number_format($shippingMethod->base_cost, 2) }} ريال
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    @if($recentOrders->count() > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">الطلبات الحديثة (آخر 10 طلبات)</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>رقم الطلب</th>
                                                    <th>العميل</th>
                                                    <th>المبلغ الإجمالي</th>
                                                    <th>تكلفة الشحن</th>
                                                    <th>الحالة</th>
                                                    <th>التاريخ</th>
                                                    <th>الإجراءات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($recentOrders as $order)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $order->order_number }}</strong>
                                                    </td>
                                                    <td>{{ $order->user->name }}</td>
                                                    <td>{{ number_format($order->total_amount, 2) }} ريال</td>
                                                    <td>{{ number_format($order->shipping_amount, 2) }} ريال</td>
                                                    <td>
                                                        <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($order->status) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $order->created_at->format('Y-m-d') }}</td>
                                                    <td>
                                                        @if(Route::has('admin.orders.show'))
                                                        <a href="{{ route('admin.orders.show', $order) }}" 
                                                           class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        @endif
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

                    <!-- Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">الإجراءات</h5>
                                </div>
                                <div class="card-body">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.shipping-methods.edit', $shippingMethod) }}" 
                                           class="btn btn-warning">
                                            <i class="fas fa-edit"></i> تعديل
                                        </a>
                                        
                                        <form method="POST" action="{{ route('admin.shipping-methods.toggle-status', $shippingMethod) }}" 
                                              style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn {{ $shippingMethod->is_active ? 'btn-danger' : 'btn-success' }}">
                                                <i class="fas fa-{{ $shippingMethod->is_active ? 'pause' : 'play' }}"></i>
                                                {{ $shippingMethod->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}
                                            </button>
                                        </form>
                                        
                                        @if($ordersCount === 0)
                                        <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                                            <i class="fas fa-trash"></i> حذف
                                        </button>
                                        @else
                                        <button type="button" class="btn btn-danger" disabled title="لا يمكن حذف طريقة الشحن لأنها مستخدمة في {{ $ordersCount }} طلب">
                                            <i class="fas fa-trash"></i> حذف
                                        </button>
                                        @endif
                                    </div>
                                    
                                    @if($ordersCount === 0)
                                    <form id="delete-form" action="{{ route('admin.shipping-methods.destroy', $shippingMethod) }}" 
                                          method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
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

<!-- Delete Confirmation Modal -->
@if($ordersCount === 0)
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تأكيد الحذف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                هل أنت متأكد من حذف طريقة الشحن "{{ $shippingMethod->name }}"؟ لا يمكن التراجع عن هذا الإجراء.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-danger" id="confirm-delete">حذف</button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
const baseCost = {{ $shippingMethod->base_cost }};
const costPerKg = {{ $shippingMethod->cost_per_kg }};

function calculateCost() {
    const weight = parseFloat(document.getElementById('calc_weight').value) || 0;
    const zoneSelect = document.getElementById('calc_zone');
    const selectedOption = zoneSelect.options[zoneSelect.selectedIndex];
    const additionalCost = parseFloat(selectedOption.dataset.cost || 0);
    
    const weightCost = weight * costPerKg;
    const totalCost = baseCost + weightCost + additionalCost;
    
    document.getElementById('calc_result').textContent = totalCost.toFixed(2) + ' ريال';
    
    // Update breakdown
    let breakdown = `التكلفة الأساسية: ${baseCost.toFixed(2)} ريال`;
    if (weight > 0) {
        breakdown += `<br>تكلفة الوزن (${weight} كجم × ${costPerKg.toFixed(2)}): ${weightCost.toFixed(2)} ريال`;
    }
    if (additionalCost > 0) {
        breakdown += `<br>تكلفة المنطقة (${selectedOption.text}): ${additionalCost.toFixed(2)} ريال`;
    }
    breakdown += `<br><strong>الإجمالي: ${totalCost.toFixed(2)} ريال</strong>`;
    
    document.getElementById('calc_breakdown').innerHTML = breakdown;
}

// Add event listeners
document.getElementById('calc_weight').addEventListener('input', calculateCost);
document.getElementById('calc_zone').addEventListener('change', calculateCost);

// Delete confirmation
@if($ordersCount === 0)
function confirmDelete() {
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

document.getElementById('confirm-delete').addEventListener('click', function() {
    document.getElementById('delete-form').submit();
});
@endif

// Initial calculation
calculateCost();
</script>
@endpush