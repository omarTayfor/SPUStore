<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقرير العملاء</title>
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
        
        .rank {
            font-weight: bold;
            color: #ffc107;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>تقرير العملاء</h1>
        <p>تاريخ التقرير: {{ date('Y-m-d H:i:s') }}</p>
    </div>
    
    <div class="report-info">
        <h3>
            @if($type == 'top_customers')
                تقرير العملاء الأعلى شراءً
            @elseif($type == 'all_customers')
                تقرير جميع العملاء
            @endif
        </h3>
        <p>عدد العملاء: {{ count($data) }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                @if($type == 'top_customers')
                    <th>الترتيب</th>
                    <th>اسم العميل</th>
                    <th>البريد الإلكتروني</th>
                    <th>الهاتف</th>
                    <th>المدينة</th>
                    <th>عدد الطلبات</th>
                    <th>إجمالي المشتريات</th>
                    <th>متوسط قيمة الطلب</th>
                    <th>تاريخ التسجيل</th>
                @elseif($type == 'all_customers')
                    <th>اسم العميل</th>
                    <th>البريد الإلكتروني</th>
                    <th>الهاتف</th>
                    <th>المدينة</th>
                    <th>عدد الطلبات</th>
                    <th>إجمالي المشتريات</th>
                    <th>متوسط قيمة الطلب</th>
                    <th>تاريخ التسجيل</th>
                    <th>آخر دخول</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $customer)
                <tr>
                    @if($type == 'top_customers')
                        <td class="text-center">
                            @if($index < 3)
                                <span class="rank">
                                    @if($index == 0) 🥇
                                    @elseif($index == 1) 🥈
                                    @else 🥉
                                    @endif
                                </span>
                            @else
                                {{ $index + 1 }}
                            @endif
                        </td>
                    @endif
                    
                    <td>{{ $customer['name'] }}</td>
                    <td>{{ $customer['email'] }}</td>
                    <td>{{ $customer['phone'] }}</td>
                    <td>{{ $customer['city'] }}</td>
                    <td class="text-center">{{ number_format($customer['orders_count']) }}</td>
                    <td class="text-success">{{ number_format($customer['total_spent'], 2) }} ر.س</td>
                    <td>{{ number_format($customer['average_order_value'], 2) }} ر.س</td>
                    <td>{{ $customer['registration_date'] }}</td>
                    
                    @if($type == 'all_customers')
                        <td>{{ $customer['last_login'] }}</td>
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
    
    @if(count($data) > 0)
        <div style="background-color: #f8f9fa; padding: 15px; margin-top: 20px; border-radius: 5px;">
            <h4>إحصائيات التقرير:</h4>
            <ul>
                <li>إجمالي العملاء: {{ count($data) }}</li>
                <li>متوسط عدد الطلبات: {{ number_format(collect($data)->avg('orders_count'), 1) }}</li>
                <li>متوسط قيمة المشتريات: {{ number_format(collect($data)->avg('total_spent'), 2) }} ر.س</li>
                <li>إجمالي المشتريات: {{ number_format(collect($data)->sum('total_spent'), 2) }} ر.س</li>
            </ul>
        </div>
    @endif
    
    <div class="footer">
        <p>تم إنشاء هذا التقرير بواسطة نظام إدارة متجر قطع الغيار المستعملة</p>
        <p>{{ config('app.name') }} - {{ date('Y') }}</p>
    </div>
</body>
</html>