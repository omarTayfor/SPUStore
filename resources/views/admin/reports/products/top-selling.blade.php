@extends('layouts.admin')

@section('title', 'تقرير المنتجات الأعلى مبيعاً')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">تقرير المنتجات الأعلى مبيعاً</h3>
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
                            <form method="GET" action="{{ route('admin.reports.products.top-selling') }}" class="row g-3">
                                <div class="col-md-3">
                                    <label for="category_id" class="form-label">الفئة</label>
                                    <select name="category_id" id="category_id" class="form-select">
                                        <option value="">جميع الفئات</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="col-md-3">
                                    <label for="brand_id" class="form-label">البراند</label>
                                    <select name="brand_id" id="brand_id" class="form-select">
                                        <option value="">جميع البراندات</option>
                                        @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                                {{ $brand->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="col-md-2">
                                    <label for="limit" class="form-label">عدد المنتجات</label>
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
                                    <th>اسم المنتج</th>
                                    <th>الفئة</th>
                                    <th>البراند</th>
                                    <th>الكمية المباعة</th>
                                    <th>إجمالي الإيرادات</th>
                                    <th>متوسط السعر</th>
                                    <th>المخزون الحالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topProducts as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if($item->product)
                                                <strong>{{ $item->product->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $item->product->sku }}</small>
                                            @else
                                                <span class="text-danger">منتج محذوف</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->product && $item->product->category)
                                                {{ $item->product->category->name }}
                                            @else
                                                <span class="text-muted">غير محدد</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->product && $item->product->brand)
                                                {{ $item->product->brand->name }}
                                            @else
                                                <span class="text-muted">غير محدد</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ number_format($item->total_quantity) }}</span>
                                        </td>
                                        <td>
                                            <strong class="text-success">{{ number_format($item->total_revenue, 2) }} ر.س</strong>
                                        </td>
                                        <td>
                                            {{ $item->total_quantity > 0 ? number_format($item->total_revenue / $item->total_quantity, 2) : '0.00' }} ر.س
                                        </td>
                                        <td>
                                            @if($item->product)
                                                @if($item->product->stock_quantity > 10)
                                                    <span class="badge bg-success">{{ $item->product->stock_quantity }}</span>
                                                @elseif($item->product->stock_quantity > 0)
                                                    <span class="badge bg-warning">{{ $item->product->stock_quantity }}</span>
                                                @else
                                                    <span class="badge bg-danger">نفد المخزون</span>
                                                @endif
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="fas fa-box-open fa-3x mb-3"></i>
                                            <br>
                                            لا توجد بيانات مبيعات للمنتجات
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($topProducts->count() > 0)
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>ملاحظة:</strong> يتم حساب المبيعات بناءً على الطلبات المكتملة والمشحونة فقط (باستثناء الطلبات الملغية).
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
    params.set('type', 'top_selling');
    
    window.location.href = '{{ route("admin.reports.products.export") }}?' + params.toString();
}
</script>
@endsection