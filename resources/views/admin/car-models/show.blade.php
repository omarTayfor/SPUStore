@extends('layouts.admin')

@section('title', 'عرض الموديل: ' . $carModel->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">🚗 تفاصيل الموديل: {{ $carModel->name }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.car-models.edit', $carModel) }}" class="btn btn-warning">
                            ✏️ تعديل
                        </a>
                        <a href="{{ route('admin.car-models.index') }}" class="btn btn-secondary">
                            ⬅️ العودة للقائمة
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Model Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>📋 معلومات الموديل</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="30%">🆔 الرقم</th>
                                            <td><strong>#{{ $carModel->id }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>🚗 اسم الموديل</th>
                                            <td><strong class="text-primary">{{ $carModel->name }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>🔗 الرابط (Slug)</th>
                                            <td><code class="bg-light p-1">{{ $carModel->slug }}</code></td>
                                        </tr>
                                        <tr>
                                            <th>🏷️ البراند</th>
                                            <td>
                                                <span class="badge bg-info text-white px-3 py-2">
                                                    {{ $carModel->brand->name }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>📅 تاريخ الإنشاء</th>
                                            <td>{{ $carModel->created_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                        <tr>
                                            <th>✏️ آخر تحديث</th>
                                            <td>{{ $carModel->updated_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <!-- Statistics -->
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="card bg-info text-white">
                                        <div class="card-body text-center">
                                            <h5>📦 إجمالي المنتجات</h5>
                                            <h2>{{ $carModel->products->count() }}</h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="card bg-success text-white">
                                        <div class="card-body text-center">
                                            <h5>🔄 الأجيال المتاحة</h5>
                                            <h2>{{ $carModel->generations->count() }}</h2>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>⚡ إجراءات سريعة</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a href="{{ route('admin.products.create', ['model_id' => $carModel->id]) }}" 
                                           class="btn btn-success">
                                            ➕ إضافة منتج لهذا الموديل
                                        </a>
                                        <a href="{{ route('admin.products.index', ['model_id' => $carModel->id]) }}" 
                                           class="btn btn-info">
                                            📋 عرض منتجات هذا الموديل
                                        </a>
                                        <a href="{{ route('admin.car-models.edit', $carModel) }}" 
                                           class="btn btn-warning">
                                            ✏️ تعديل الموديل
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Car Generations -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4>📅 أجيال الموديل ({{ $carModel->generations->count() }})</h4>
                                    <a href="{{ route('admin.car-models.edit', $carModel) }}" class="btn btn-primary btn-sm">
                                        ➕ إدارة الأجيال
                                    </a>
                                </div>
                                <div class="card-body">
                                    @if($carModel->generations->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-sm table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>الرقم</th>
                                                        <th>سنوات الإنتاج</th>
                                                        <th>اسم الجيل</th>
                                                        <th>عدد المنتجات</th>
                                                        <th>تاريخ الإضافة</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($carModel->generations as $generation)
                                                    <tr>
                                                        <td><strong>#{{ $generation->id }}</strong></td>
                                                        <td>
                                                            <span class="badge bg-secondary px-3 py-2">
                                                                📅 {{ $generation->generation_years }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <strong>{{ $generation->generation_display }}</strong>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge bg-info px-3 py-2">
                                                                📦 {{ $generation->products()->count() }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <small>{{ $generation->created_at->format('Y-m-d H:i') }}</small>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <div class="text-muted">
                                                <h5>📭 لا توجد أجيال</h5>
                                                <p>لم يتم إضافة أي أجيال لهذا الموديل بعد</p>
                                                <a href="{{ route('admin.car-models.edit', $carModel) }}" class="btn btn-primary">
                                                    ➕ إضافة جيل جديد
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Related Products -->
                    @if($carModel->products->count() > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4>المنتجات المرتبطة ({{ $carModel->products->count() }})</h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped">
                                            <thead>
                                                <tr>
                                                    <th>اسم المنتج</th>
                                                    <th>الفئة</th>
                                                    <th>السعر</th>
                                                    <th>المخزون</th>
                                                    <th>الحالة</th>
                                                    <th>الإجراءات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($carModel->products->take(10) as $product)
                                                <tr>
                                                    <td>{{ $product->name }}</td>
                                                    <td>
                                                        @if($product->category)
                                                            <span class="badge badge-secondary">{{ $product->category->name }}</span>
                                                        @else
                                                            <span class="text-muted">غير محدد</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ number_format($product->price, 2) }} ريال</td>
                                                    <td>
                                                        <span class="badge {{ $product->stock_quantity > 0 ? 'badge-success' : 'badge-danger' }}">
                                                            {{ $product->stock_quantity }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-secondary' }}">
                                                            {{ $product->is_active ? 'نشط' : 'غير نشط' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.products.show', $product) }}" 
                                                           class="btn btn-sm btn-info">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('admin.products.edit', $product) }}" 
                                                           class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    @if($carModel->products->count() > 10)
                                    <div class="text-center mt-3">
                                        <a href="{{ route('admin.products.index', ['model_id' => $carModel->id]) }}" 
                                           class="btn btn-outline-primary">
                                            عرض جميع المنتجات ({{ $carModel->products->count() }})
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Related Generations -->
                    @if($carModel->generations->count() > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4>الأجيال المتاحة ({{ $carModel->generations->count() }})</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($carModel->generations as $generation)
                                        <div class="col-md-4 mb-3">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h6 class="card-title">{{ $generation->name }}</h6>
                                                    <p class="card-text">
                                                        <small class="text-muted">
                                                            {{ $generation->start_year }} - {{ $generation->end_year ?? 'الآن' }}
                                                        </small>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="card-footer">
                    <a href="{{ route('admin.car-models.edit', $carModel) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> تعديل الموديل
                    </a>
                    <button type="button" class="btn btn-danger" onclick="deleteModel()">
                        <i class="fas fa-trash"></i> حذف الموديل
                    </button>
                    <a href="{{ route('admin.car-models.index') }}" class="btn btn-secondary">
                        <i class="fas fa-list"></i> العودة للقائمة
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">تأكيد الحذف</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من حذف الموديل <strong>{{ $carModel->name }}</strong>؟</p>
                @if($carModel->products->count() > 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        تحذير: هذا الموديل مرتبط بـ {{ $carModel->products->count() }} منتج. 
                        لا يمكن حذفه حتى يتم حذف أو نقل جميع المنتجات المرتبطة.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                @if($carModel->products->count() == 0)
                <form action="{{ route('admin.car-models.destroy', $carModel) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">حذف</button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function deleteModel() {
    $('#deleteModal').modal('show');
}
</script>
@endpush