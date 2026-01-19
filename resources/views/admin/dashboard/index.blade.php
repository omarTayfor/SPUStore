@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('breadcrumb')
    <li class="breadcrumb-item active">الرئيسية</li>
@endsection

@section('content')
<div class="row">
    <!-- إحصائيات سريعة -->
    <div class="col-12 mb-4">
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="admin-stat-card primary">
                    <div class="admin-stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="admin-stat-number">{{ $stats['total_products'] ?? 0 }}</div>
                    <div class="admin-stat-label">إجمالي المنتجات</div>
                    <div class="admin-stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        +12% من الشهر الماضي
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="admin-stat-card success">
                    <div class="admin-stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="admin-stat-number">{{ $stats['total_orders'] ?? 0 }}</div>
                    <div class="admin-stat-label">إجمالي الطلبات</div>
                    <div class="admin-stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        +8% من الشهر الماضي
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="admin-stat-card warning">
                    <div class="admin-stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="admin-stat-number">{{ $stats['total_customers'] ?? 0 }}</div>
                    <div class="admin-stat-label">إجمالي العملاء</div>
                    <div class="admin-stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        +15% من الشهر الماضي
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="admin-stat-card danger">
                    <div class="admin-stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="admin-stat-number">{{ number_format($stats['total_revenue'] ?? 0) }}</div>
                    <div class="admin-stat-label">إجمالي الإيرادات</div>
                    <div class="admin-stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        +22% من الشهر الماضي
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- الرسوم البيانية -->
    <div class="col-lg-8 mb-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-chart-line me-2"></i>المبيعات الشهرية</h5>
            </div>
            <div class="admin-card-body">
                <canvas id="salesChart" height="300"></canvas>
            </div>
        </div>
    </div>
    
    <!-- الطلبات الحديثة -->
    <div class="col-lg-4 mb-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-clock me-2"></i>الطلبات الحديثة</h5>
            </div>
            <div class="admin-card-body">
                @if(isset($recentOrders) && $recentOrders->count() > 0)
                    @foreach($recentOrders as $order)
                        <div class="d-flex align-items-center mb-3 p-2 border-bottom">
                            <div class="flex-shrink-0">
                                <div class="admin-badge admin-badge-primary">{{ $order->id }}</div>
                            </div>
                            <div class="flex-grow-1 me-3">
                                <div class="fw-bold">{{ $order->customer->name ?? 'عميل غير محدد' }}</div>
                                <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="admin-badge admin-badge-success">{{ number_format($order->total) }} ر.س</div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="admin-empty-state">
                        <i class="fas fa-shopping-cart"></i>
                        <h4>لا توجد طلبات حديثة</h4>
                        <p>لم يتم إنشاء أي طلبات جديدة مؤخراً</p>
                    </div>
                @endif
            </div>
            <div class="admin-card-footer">
                <a href="{{ route('admin.orders.index') }}" class="admin-btn admin-btn-outline">
                    <i class="fas fa-eye me-2"></i>عرض جميع الطلبات
                </a>
            </div>
        </div>
    </div>
    
    <!-- المنتجات منخفضة المخزون -->
    <div class="col-lg-6 mb-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-exclamation-triangle me-2"></i>المنتجات منخفضة المخزون</h5>
            </div>
            <div class="admin-card-body">
                @if(isset($lowStockProducts) && $lowStockProducts->count() > 0)
                    @foreach($lowStockProducts as $product)
                        <div class="d-flex align-items-center mb-3 p-2 border-bottom">
                            <div class="flex-shrink-0">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                         class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-image text-white"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow-1 me-3">
                                <div class="fw-bold">{{ $product->name }}</div>
                                <small class="text-muted">{{ $product->sku }}</small>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="admin-badge admin-badge-warning">{{ $product->stock_quantity }} متبقي</div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="admin-empty-state">
                        <i class="fas fa-check-circle"></i>
                        <h4>جميع المنتجات متوفرة</h4>
                        <p>لا توجد منتجات منخفضة المخزون حالياً</p>
                    </div>
                @endif
            </div>
            <div class="admin-card-footer">
                <a href="{{ route('admin.products.index') }}" class="admin-btn admin-btn-outline">
                    <i class="fas fa-eye me-2"></i>عرض جميع المنتجات
                </a>
            </div>
        </div>
    </div>
    
    <!-- العملاء الجدد -->
    <div class="col-lg-6 mb-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-user-plus me-2"></i>العملاء الجدد</h5>
            </div>
            <div class="admin-card-body">
                @if(isset($recentCustomers) && $recentCustomers->count() > 0)
                    @foreach($recentCustomers as $customer)
                        <div class="d-flex align-items-center mb-3 p-2 border-bottom">
                            <div class="flex-shrink-0">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 me-3">
                                <div class="fw-bold">{{ $customer->name }}</div>
                                <small class="text-muted">{{ $customer->email }}</small>
                            </div>
                            <div class="flex-shrink-0">
                                <small class="text-muted">{{ $customer->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="admin-empty-state">
                        <i class="fas fa-users"></i>
                        <h4>لا يوجد عملاء جدد</h4>
                        <p>لم يتم تسجيل أي عملاء جدد مؤخراً</p>
                    </div>
                @endif
            </div>
            <div class="admin-card-footer">
                <a href="{{ route('admin.customers.index') }}" class="admin-btn admin-btn-outline">
                    <i class="fas fa-eye me-2"></i>عرض جميع العملاء
                </a>
            </div>
        </div>
    </div>
    
    <!-- روابط سريعة -->
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="fas fa-rocket me-2"></i>روابط سريعة</h5>
            </div>
            <div class="admin-card-body">
                <div class="row">
                    <div class="col-md-3 col-sm-6 mb-3">
                        <a href="{{ route('admin.products.create') }}" class="admin-btn admin-btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>إضافة منتج جديد
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <a href="{{ route('admin.orders.index') }}" class="admin-btn admin-btn-accent w-100">
                            <i class="fas fa-shopping-cart me-2"></i>إدارة الطلبات
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <a href="{{ route('admin.customers.index') }}" class="admin-btn admin-btn-success w-100">
                            <i class="fas fa-users me-2"></i>إدارة العملاء
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <a href="{{ route('admin.settings.index') }}" class="admin-btn admin-btn-outline w-100">
                            <i class="fas fa-cog me-2"></i>الإعدادات
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // رسم بياني للمبيعات الشهرية
    const salesCtx = document.getElementById('salesChart');
    if (salesCtx) {
        const salesChart = new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'],
                datasets: [{
                    label: 'المبيعات',
                    data: [12000, 19000, 3000, 5000, 2000, 3000, 15000, 18000, 12000, 25000, 22000, 28000],
                    borderColor: 'var(--primary-color)',
                    backgroundColor: 'rgba(0, 9, 91, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'var(--border-light)'
                        },
                        ticks: {
                            color: 'var(--text-muted)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'var(--border-light)'
                        },
                        ticks: {
                            color: 'var(--text-muted)'
                        }
                    }
                }
            }
        });
    }
    
    // تحديث الإحصائيات كل 30 ثانية
    setInterval(function() {
        // يمكن إضافة AJAX هنا لتحديث الإحصائيات
        console.log('تحديث الإحصائيات...');
    }, 30000);
});
</script>
@endpush