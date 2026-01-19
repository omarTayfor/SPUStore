@extends('layouts.admin')

@section('title', 'تحليلات العملاء')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">تحليلات العملاء</h3>
                </div>
                
                <div class="card-body">
                    <!-- Customer Segmentation -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5>تصنيف العملاء حسب قيمة المشتريات</h5>
                        </div>
                        
                        <div class="col-lg-4 col-md-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3>{{ number_format($customerSegmentation['high_value']) }}</h3>
                                    <p>عملاء عالي القيمة (أكثر من 1000 ر.س)</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-crown"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-4 col-md-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>{{ number_format($customerSegmentation['medium_value']) }}</h3>
                                    <p>عملاء متوسط القيمة (500-1000 ر.س)</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-4 col-md-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>{{ number_format($customerSegmentation['low_value']) }}</h3>
                                    <p>عملاء منخفض القيمة (أقل من 500 ر.س)</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-user"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Customer Acquisition Chart -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">اكتساب العملاء الجدد (آخر 12 شهر)</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="customerAcquisitionChart" height="100"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Customer Metrics -->
                    <div class="row mb-4">
                        <div class="col-lg-6 col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">متوسط القيمة الدائمة للعميل</h5>
                                </div>
                                <div class="card-body text-center">
                                    <h2 class="text-success">{{ number_format($lifetimeValueData['average_lifetime_value'], 2) }} ر.س</h2>
                                    <p class="text-muted">متوسط إجمالي مشتريات العميل الواحد</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6 col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">معدل العملاء المتكررين</h5>
                                </div>
                                <div class="card-body text-center">
                                    <h2 class="text-info">{{ number_format($repeatCustomerRate['repeat_rate'], 1) }}%</h2>
                                    <p class="text-muted">
                                        {{ number_format($repeatCustomerRate['repeat_customers']) }} من أصل 
                                        {{ number_format($repeatCustomerRate['total_customers']) }} عميل
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Customer Segmentation Chart -->
                    <div class="row mb-4">
                        <div class="col-lg-6 col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">توزيع العملاء حسب القيمة</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="customerSegmentationChart" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6 col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">نصائح لتحسين تجربة العملاء</h5>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <i class="fas fa-lightbulb text-warning"></i>
                                            <strong>للعملاء عالي القيمة:</strong> قدم خصومات حصرية وخدمة عملاء مميزة
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-lightbulb text-warning"></i>
                                            <strong>للعملاء متوسط القيمة:</strong> شجعهم على زيادة مشترياتهم بعروض مجمعة
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-lightbulb text-warning"></i>
                                            <strong>للعملاء منخفض القيمة:</strong> اجذبهم بعروض ترويجية وكوبونات خصم
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-lightbulb text-warning"></i>
                                            <strong>لزيادة العملاء المتكررين:</strong> طور برنامج ولاء وتواصل دوري
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Insights -->
                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>رؤى مهمة:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>العملاء عالي القيمة يمثلون أهم شريحة لنمو الأعمال</li>
                                    <li>معدل العملاء المتكررين يشير إلى مستوى رضا العملاء</li>
                                    <li>متوسط القيمة الدائمة للعميل يساعد في تحديد ميزانية التسويق</li>
                                    <li>تتبع اكتساب العملاء الجدد يساعد في قياس فعالية الحملات التسويقية</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Customer Acquisition Chart
const acquisitionCtx = document.getElementById('customerAcquisitionChart').getContext('2d');
const acquisitionData = @json($acquisitionData);

new Chart(acquisitionCtx, {
    type: 'line',
    data: {
        labels: acquisitionData.map(item => item.month_name),
        datasets: [{
            label: 'عملاء جدد',
            data: acquisitionData.map(item => item.new_customers),
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Customer Segmentation Pie Chart
const segmentationCtx = document.getElementById('customerSegmentationChart').getContext('2d');
const segmentationData = @json($customerSegmentation);

new Chart(segmentationCtx, {
    type: 'doughnut',
    data: {
        labels: ['عالي القيمة', 'متوسط القيمة', 'منخفض القيمة'],
        datasets: [{
            data: [
                segmentationData.high_value,
                segmentationData.medium_value,
                segmentationData.low_value
            ],
            backgroundColor: [
                '#28a745',
                '#ffc107',
                '#17a2b8'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endsection