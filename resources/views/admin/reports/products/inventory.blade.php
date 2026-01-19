@extends('layouts.admin')

@section('title', 'تقرير المخزون')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">تقرير المخزون</h3>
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
                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>{{ number_format($stockSummary['total_products']) }}</h3>
                                    <p>إجمالي المنتجات</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-boxes"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3>{{ number_format($stockSummary['in_stock']) }}</h3>
                                    <p>متوفر في المخزن</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>{{ number_format($stockSummary['low_stock']) }}</h3>
                                    <p>مخزون منخفض</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3>{{ number_format($stockSummary['out_of_stock']) }}</h3>
                                    <p>نفد المخزون</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-times-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Filters -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('admin.reports.products.inventory') }}" class="row g-3">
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
                                    <label for="stock_filter" class="form-label">حالة المخزون</label>
                                    <select name="stock_filter" id="stock_filter" class="form-select">
                                        <option value="all" {{ $stockFilter == 'all' ? 'selected' : '' }}>جميع المنتجات</option>
                                        <option value="in_stock" {{ $stockFilter == 'in_stock' ? 'selected' : '' }}>متوفر</option>
                                        <option value="low_stock" {{ $stockFilter == 'low_stock' ? 'selected' : '' }}>مخزون منخفض</option>
                                        <option value="out_of_stock" {{ $stockFilter == 'out_of_stock' ? 'selected' : '' }}>نفد المخزون</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-2">
                                    <label for="low_stock_threshold" class="form-label">حد المخزون المنخفض</label>
                                    <input type="number" name="low_stock_threshold" id="low_stock_threshold" 
                                           class="form-control" value="{{ $lowStockThreshold }}" min="1" max="100">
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
                                    <th>اسم المنتج</th>
                                    <th>رمز المنتج</th>
                                    <th>الفئة</th>
                                    <th>البراند</th>
                                    <th>الكمية</th>
                                    <th>السعر</th>
                                    <th>قيمة المخزون</th>
                                    <th>الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                    <tr>
                                        <td>
                                            <strong>{{ $product->name }}</strong>
                                        </td>
                                        <td>
                                            <code>{{ $product->sku }}</code>
                                        </td>
                                        <td>
                                            {{ $product->category->name ?? 'غير محدد' }}
                                        </td>
                                        <td>
                                            {{ $product->brand->name ?? 'غير محدد' }}
                                        </td>
                                        <td>
                                            @if($product->stock_quantity > $lowStockThreshold)
                                                <span class="badge bg-success">{{ number_format($product->stock_quantity) }}</span>
                                            @elseif($product->stock_quantity > 0)
                                                <span class="badge bg-warning">{{ number_format($product->stock_quantity) }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ number_format($product->stock_quantity) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ number_format($product->price, 2) }} ر.س
                                        </td>
                                        <td>
                                            <strong>{{ number_format($product->price * $product->stock_quantity, 2) }} ر.س</strong>
                                        </td>
                                        <td>
                                            @if($product->stock_quantity > $lowStockThreshold)
                                                <span class="badge bg-success">متوفر</span>
                                            @elseif($product->stock_quantity > 0)
                                                <span class="badge bg-warning">مخزون منخفض</span>
                                            @else
                                                <span class="badge bg-danger">نفد المخزون</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="fas fa-box-open fa-3x mb-3"></i>
                                            <br>
                                            لا توجد منتجات تطابق المعايير المحددة
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($products->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $products->appends(request()->query())->links() }}
                        </div>
                    @endif
                    
                    @if($products->count() > 0)
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>ملاحظة:</strong> يتم تحديث كميات المخزون تلقائياً عند إتمام الطلبات. 
                                    المنتجات ذات المخزون أقل من {{ $lowStockThreshold }} تعتبر "مخزون منخفض".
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
    params.set('type', 'inventory');
    
    window.location.href = '{{ route("admin.reports.products.export") }}?' + params.toString();
}
</script>
@endsection