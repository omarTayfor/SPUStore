<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>فاتورة رقم {{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Arial Unicode MS', Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            direction: rtl;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: white;
        }
        
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #3498db;
        }
        
        .company-info {
            flex: 1;
        }
        
        .company-name {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .company-details {
            color: #7f8c8d;
            line-height: 1.8;
        }
        
        .invoice-title {
            text-align: center;
            flex: 1;
        }
        
        .invoice-title h1 {
            font-size: 32px;
            color: #e74c3c;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .invoice-number {
            font-size: 18px;
            color: #34495e;
            font-weight: 600;
        }
        
        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            gap: 40px;
        }
        
        .info-section {
            flex: 1;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-right: 4px solid #3498db;
        }
        
        .info-section h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 16px;
            font-weight: 600;
            border-bottom: 1px solid #ecf0f1;
            padding-bottom: 8px;
        }
        
        .info-section p {
            margin-bottom: 8px;
            color: #5a6c7d;
        }
        
        .info-section strong {
            color: #2c3e50;
        }
        
        .order-items {
            margin-bottom: 30px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .items-table thead {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
        }
        
        .items-table th {
            padding: 15px 12px;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
        }
        
        .items-table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .items-table tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        .items-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .product-name {
            text-align: right !important;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .product-sku {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 4px;
        }
        
        .price {
            font-weight: 600;
            color: #27ae60;
        }
        
        .total-section {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
        }
        
        .total-table {
            width: 350px;
            border-collapse: collapse;
        }
        
        .total-table tr {
            border-bottom: 1px solid #ecf0f1;
        }
        
        .total-table tr:last-child {
            border-bottom: 3px solid #3498db;
            background: #f8f9fa;
        }
        
        .total-table td {
            padding: 12px 15px;
            font-size: 14px;
        }
        
        .total-table .label {
            text-align: right;
            color: #5a6c7d;
            font-weight: 500;
        }
        
        .total-table .amount {
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .total-table tr:last-child .amount {
            font-size: 18px;
            color: #e74c3c;
            font-weight: 700;
        }
        
        .discount-row {
            color: #27ae60 !important;
        }
        
        .invoice-footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #ecf0f1;
            text-align: center;
        }
        
        .footer-note {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-right: 4px solid #f39c12;
            margin-bottom: 20px;
        }
        
        .footer-note h4 {
            color: #f39c12;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .footer-note p {
            color: #5a6c7d;
            font-size: 13px;
            line-height: 1.6;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #cce5ff; color: #004085; }
        .status-shipped { background: #e2e3ff; color: #383d41; }
        .status-delivered { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        
        .payment-pending { background: #fff3cd; color: #856404; }
        .payment-paid { background: #d4edda; color: #155724; }
        .payment-failed { background: #f8d7da; color: #721c24; }
        .payment-refunded { background: #e2e3ff; color: #383d41; }
        
        @media print {
            body { font-size: 12px; }
            .invoice-container { padding: 10px; }
            .invoice-header { margin-bottom: 20px; }
            .info-section { padding: 15px; }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div class="company-info">
                <div class="company-name">{{ $siteName ?? 'متجر قطع الغيار المستعملة' }}</div>
                <div class="company-details">
                    <p><strong>الهاتف:</strong> {{ $sitePhone ?? '+966501234567' }}</p>
                    <p><strong>البريد الإلكتروني:</strong> {{ $siteEmail ?? 'info@autoparts.com' }}</p>
                    <p><strong>العنوان:</strong> الرياض، المملكة العربية السعودية</p>
                </div>
            </div>
            
            <div class="invoice-title">
                <h1>فاتورة</h1>
                <div class="invoice-number">رقم: {{ $order->order_number }}</div>
            </div>
        </div>

        <!-- Invoice Info -->
        <div class="invoice-info">
            <div class="info-section">
                <h3>معلومات العميل</h3>
                <p><strong>الاسم:</strong> {{ $order->user->name }}</p>
                <p><strong>البريد الإلكتروني:</strong> {{ $order->user->email }}</p>
                @if($order->user->phone)
                    <p><strong>الهاتف:</strong> {{ $order->user->phone }}</p>
                @endif
                @if($order->user->city)
                    <p><strong>المدينة:</strong> {{ $order->user->city }}</p>
                @endif
            </div>
            
            <div class="info-section">
                <h3>تفاصيل الطلب</h3>
                <p><strong>تاريخ الطلب:</strong> {{ $order->created_at->format('Y-m-d') }}</p>
                <p><strong>وقت الطلب:</strong> {{ $order->created_at->format('H:i') }}</p>
                <p><strong>حالة الطلب:</strong> 
                    <span class="status-badge status-{{ $order->status }}">{{ $order->status_label }}</span>
                </p>
                <p><strong>حالة الدفع:</strong> 
                    <span class="status-badge payment-{{ $order->payment_status }}">{{ $order->payment_status_label }}</span>
                </p>
                @if($order->shippingMethod)
                    <p><strong>طريقة الشحن:</strong> {{ $order->shippingMethod->name }}</p>
                @endif
            </div>
        </div>

        <!-- Order Items -->
        <div class="order-items">
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 50%">المنتج</th>
                        <th style="width: 15%">الكمية</th>
                        <th style="width: 17.5%">السعر</th>
                        <th style="width: 17.5%">الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td class="product-name">
                                <div>{{ $item->product->name }}</div>
                                <div class="product-sku">SKU: {{ $item->product->sku }}</div>
                            </td>
                            <td>{{ $item->quantity }}</td>
                            <td class="price">{{ number_format($item->price, 2) }} ر.س</td>
                            <td class="price">{{ number_format($item->total, 2) }} ر.س</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Total Section -->
        <div class="total-section">
            <table class="total-table">
                <tr>
                    <td class="label">المبلغ الفرعي:</td>
                    <td class="amount">{{ number_format($order->total_amount - $order->shipping_amount - $order->tax_amount + $order->discount_amount, 2) }} ر.س</td>
                </tr>
                <tr>
                    <td class="label">الشحن:</td>
                    <td class="amount">{{ number_format($order->shipping_amount, 2) }} ر.س</td>
                </tr>
                <tr>
                    <td class="label">الضريبة (15%):</td>
                    <td class="amount">{{ number_format($order->tax_amount, 2) }} ر.س</td>
                </tr>
                @if($order->discount_amount > 0)
                    <tr class="discount-row">
                        <td class="label">الخصم:</td>
                        <td class="amount">-{{ number_format($order->discount_amount, 2) }} ر.س</td>
                    </tr>
                @endif
                <tr>
                    <td class="label"><strong>الإجمالي النهائي:</strong></td>
                    <td class="amount">{{ number_format($order->total_amount, 2) }} ر.س</td>
                </tr>
            </table>
        </div>

        <!-- Shipping Address -->
        @if($order->shipping_address && is_array($order->shipping_address))
            <div class="info-section" style="margin-top: 30px;">
                <h3>عنوان الشحن</h3>
                <p><strong>الاسم:</strong> {{ $order->shipping_address['name'] ?? '' }}</p>
                <p><strong>العنوان:</strong> {{ $order->shipping_address['address'] ?? '' }}</p>
                <p><strong>المدينة:</strong> {{ $order->shipping_address['city'] ?? '' }}</p>
                <p><strong>الهاتف:</strong> {{ $order->shipping_address['phone'] ?? '' }}</p>
            </div>
        @endif

        <!-- Footer -->
        <div class="invoice-footer">
            <div class="footer-note">
                <h4>ملاحظات مهمة</h4>
                <p>• يرجى الاحتفاظ بهذه الفاتورة كإثبات للشراء</p>
                <p>• في حالة وجود أي استفسار، يرجى التواصل معنا على الأرقام المذكورة أعلاه</p>
                <p>• شكراً لكم لاختياركم متجرنا</p>
            </div>
            
            <p style="color: #7f8c8d; font-size: 12px;">
                تم إنشاء هذه الفاتورة تلقائياً في {{ now()->format('Y-m-d H:i:s') }}
            </p>
        </div>
    </div>
</body>
</html>