<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير المنتجات</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            direction: rtl;
            text-align: right;
            margin: 0;
            padding: 20px;
            font-size: 12px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #333;
            margin: 0;
            font-size: 24px;
        }
        
        .header p {
            color: #666;
            margin: 5px 0;
        }
        
        .report-info {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .report-info h3 {
            margin: 0 0 10px 0;
            color: #333;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: right;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .text-success {
            color: #28a745;
        }
        
        .text-warning {
            color: #ffc107;
        }
        
        .text-danger {
            color: #dc3545;
        }
        
        .text-center {
            text-align: center;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        
        .badge-warning {
            background-color: #ffc107;
            color: #212529;
        }
        
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>تقرير المنتجات</h1>
        <p>تاريخ التقرير: {{ date('Y-m-d H:i:s') }}</p>
    </div>
    
    <div class="report-info">
        <h3>
            @if($type == 'top_selling')
                تقرير المنتجات الأعلى مبيعاً
            @elseif($type == 'inventory')
                تقرير المخزون
            @elseif($type == 'low_stock')
                تقرير المنتجات منخفضة المخزون
            @endif
        </h3>
        <p>عدد المنتجات: {{ count($data) }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                @if($type == 'top_selling')
                    <th>اسم المنتج</th>
                    <th>الفئة</th>
                    <th>البراند</th>
                    <th>الكمية المباعة</th>
                    <th>إجمالي الإيرادات</th>
                    <th>المخزون الحالي</th>
                @elseif($type == 'inventory')
                    <th>اسم المنتج</th>
                    <th>رمز المنتج</th>
                    <th>الفئة</th>
                    <th>البراند</th>
                    <th>الكمية</th>
                    <th>السعر</th>
                    <th>الحالة</th>
                @elseif($type == 'low_stock')
                    <th>اسم المنتج</th>
                    <th>رمز المنتج</th>
                    <th>الفئة</th>
                    <th>البراند</th>
                    <th>الكمية</th>
                    <th>السعر</th>
                    <th>الحالة</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
                <tr>
                    @if($type == 'top_selling')
                        <td>{{ $item['product_name'] }}</td>
                        <td>{{ $item['category'] }}</td>
                        <td>{{ $item['brand'] }}</td>
                        <td class="text-center">{{ number_format($item['total_quantity']) }}</td>
                        <td class="text-success">{{ number_format($item['total_revenue'], 2) }} ر.س</td>
                        <td class="text-center">
                            @if($item['stock_quantity'] > 10)
                                <span class="badge badge-success">{{ $item['stock_quantity'] }}</span>
                            @elseif($item['stock_quantity'] > 0)
                                <span class="badge badge-warning">{{ $item['stock_quantity'] }}</span>
                            @else
                                <span class="badge badge-danger">نفد المخزون</span>
                            @endif
                        </td>
                    @elseif($type == 'inventory')
                        <td>{{ $item['product_name'] }}</td>
                        <td>{{ $item['sku'] }}</td>
                        <td>{{ $item['category'] }}</td>
                        <td>{{ $item['brand'] }}</td>
                        <td class="text-center">{{ number_format($item['stock_quantity']) }}</td>
                        <td>{{ number_format($item['price'], 2) }} ر.س</td>
                        <td class="text-center">
                            @if($item['status'] == 'In Stock')
                                <span class="badge badge-success">متوفر</span>
                            @elseif($item['status'] == 'Low Stock')
                                <span class="badge badge-warning">مخزون منخفض</span>
                            @else
                                <span class="badge badge-danger">نفد المخزون</span>
                            @endif
                        </td>
                    @elseif($type == 'low_stock')
                        <td>{{ $item['product_name'] }}</td>
                        <td>{{ $item['sku'] }}</td>
                        <td>{{ $item['category'] }}</td>
                        <td>{{ $item['brand'] }}</td>
                        <td class="text-center">{{ number_format($item['stock_quantity']) }}</td>
                        <td>{{ number_format($item['price'], 2) }} ر.س</td>
                        <td class="text-center">
                            @if($item['status'] == 'Low Stock')
                                <span class="badge badge-warning">مخزون منخفض</span>
                            @else
                                <span class="badge badge-danger">نفد المخزون</span>
                            @endif
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
    
    @if(count($data) == 0)
        <div class="text-center" style="padding: 40px;">
            <p>لا توجد بيانات للعرض</p>
        </div>
    @endif
    
    <div class="footer">
        <p>تم إنشاء هذا التقرير بواسطة نظام إدارة متجر قطع الغيار المستعملة</p>
        <p>{{ config('app.name') }} - {{ date('Y') }}</p>
    </div>
</body>
</html>