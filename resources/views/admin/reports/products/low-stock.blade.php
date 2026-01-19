@extends('layouts.admin')

@section('title', 'تقرير المنتجات منخفضة المخزون')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">تقرير المنتجات منخفضة المخزون</h3>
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
                    <!-- Threshold Setting -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('admin.reports.products.low-stock') }}" class="row g-3">
                                <div class="col-md-3">
                                    <label for="threshold" class="form-label">حد المخزون المنخفض</label>
                                    <input type="number" name="threshold" id="threshold" 
                                           class="form-control" value="{{ $threshold }}" min="1" max="100">
                                </div>
                                
                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> تحديث
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-lg-6 col-12">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>{{ $lowStockProducts->count() }}</h3>
                                    <p>منتجات بمخزون منخفض (أقل من {{ $threshold }})</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6 col-12">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3>{{ $outOfStockProducts->count() }}</h3>
                                    <p>منتجات نفد مخزونها</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-times-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Low Stock Products -->
                    @if($lowStockProducts->count() > 0)
                        <div class="card mb-4">
                            <div class="card-header bg-warning">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    منتجات بمخزون منخفض ({{ $lowStockProducts->count() }} منتج)
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-warning">
                                            <tr>
                                                <th>اسم المنتج</th>
                                                <th>رمز المنتج</th>
                                                <th>الفئة</th>
                                                <th>البراند</th>
                                                <th>الكمية المتبقية</th>
                                                <th>السعر</th>
                                                <th>آخر تحديث</th>
                                                <th>الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($lowStockProducts as $product)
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
                                                        <span class="badge bg-warning">{{ $product->stock_quantity }}</span>
                                                    </td>
                                                    <td>
                                                        {{ number_format($product->price, 2) }} ر.س
                                                    </td>
                                                    <td>
                                                        {{ $product->updated_at->diffForHumans() }}
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.products.edit', $product) }}" 
                                                           class="btn btn-sm btn-primary" title="تعديل المنتج">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Out of Stock Products -->
                    @if($outOfStockProducts->count() > 0)
                        <div class="card">
                            <div class="card-header bg-danger">
                                <h5 class="card-title mb-0 text-white">
                                    <i class="fas fa-times-circle"></i>
                                    منتجات نفد مخزونها ({{ $outOfStockProducts->count() }} منتج)
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-danger">
                                            <tr>
                                                <th>اسم المنتج</th>
                                                <th>رمز المنتج</th>
                                                <th>الفئة</th>
                                                <th>البراند</th>
                                                <th>الكمية</th>
                                                <th>السعر</th>
                                                <th>آخر تحديث</th>
                                                <th>الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($outOfStockProducts as $product)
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
                                                        <span class="badge bg-danger">{{ $product->stock_quantity }}</span>
                                                    </td>
                                                    <td>
                                                        {{ number_format($product->price, 2) }} ر.س
                                                    </td>
                                                    <td>
                                                        {{ $product->updated_at->diffForHumans() }}
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.products.edit', $product) }}" 
                                                           class="btn btn-sm btn-primary" title="تعديل المنتج">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @if($lowStockProducts->count() == 0 && $outOfStockProducts->count() == 0)
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-check-circle fa-3x mb-3 text-success"></i>
                            <h4>ممتاز! جميع المنتجات متوفرة في المخزن</h4>
                            <p>لا توجد منتجات بمخزون منخفض أو نفد مخزونها</p>
                        </div>
                    @endif
                    
                    @if($lowStockProducts->count() > 0 || $outOfStockProducts->count() > 0)
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>نصائح لإدارة المخزون:</strong>
                                    <ul class="mb-0 mt-2">
                                        <li>راجع المنتجات منخفضة المخزون بانتظام لتجنب نفاد المخزون</li>
                                        <li>قم بتحديث كميات المخزون عند استلام شحنات جديدة</li>
                                        <li>فكر في إزالة المنتجات التي نفد مخزونها لفترة طويلة من الموقع</li>
                                    </ul>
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
    params.set('type', 'low_stock');
    
    window.location.href = '{{ route("admin.reports.products.export") }}?' + params.toString();
}
</script>
@endsection