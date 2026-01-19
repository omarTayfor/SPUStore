<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تحديث حالة الطلب</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Tahoma', sans-serif;
            font-size: 16px;
            line-height: 1.6;
            color: #333;
            direction: rtl;
            background-color: #f8f9fa;
        }
        
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .email-header {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        
        .email-header h1 {
            font-size: 24px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .email-header p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .email-body {
            padding: 30px 20px;
        }
        
        .greeting {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .order-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-right: 4px solid #3498db;
        }
        
        .order-info h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .order-details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .order-details:last-child {
            border-bottom: none;
        }
        
        .order-details .label {
            font-weight: 600;
            color: #5a6c7d;
        }
        
        .order-details .value {
            color: #2c3e50;
            font-weight: 500;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #cce5ff; color: #004085; }
        .status-shipped { background: #e2e3ff; color: #383d41; }
        .status-delivered { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        
        .message-content {
            background: #e8f5e8;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-right: 4px solid #27ae60;
        }
        
        .message-content p {
            margin-bottom: 10px;
            color: #2c3e50;
            line-height: 1.8;
        }
        
        .action-button {
            text-align: center;
            margin: 30px 0;
        }
        
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
        }
        
        .email-footer {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .email-footer p {
            margin-bottom: 10px;
            opacity: 0.8;
        }
        
        .email-footer .company-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .contact-info {
            font-size: 14px;
            opacity: 0.7;
        }
        
        .divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, #3498db, transparent);
            margin: 20px 0;
        }
        
        @media (max-width: 600px) {
            .email-container {
                margin: 10px;
                border-radius: 5px;
            }
            
            .email-header, .email-body, .email-footer {
                padding: 20px 15px;
            }
            
            .order-details {
                flex-direction: column;
                gap: 5px;
            }
            
            .btn {
                padding: 12px 25px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>تحديث حالة الطلب</h1>
            <p>{{ $siteName ?? 'متجر قطع الغيار المستعملة' }}</p>
        </div>

        <!-- Body -->
        <div class="email-body">
            <div class="greeting">
                مرحباً {{ $order->user->name }}،
            </div>

            <p>نود إعلامك بأن حالة طلبك قد تم تحديثها.</p>

            <!-- Order Info -->
            <div class="order-info">
                <h3>تفاصيل الطلب</h3>
                <div class="order-details">
                    <span class="label">رقم الطلب:</span>
                    <span class="value">{{ $order->order_number }}</span>
                </div>
                <div class="order-details">
                    <span class="label">الحالة الجديدة:</span>
                    <span class="value">
                        <span class="status-badge status-{{ $newStatus }}">
                            {{ $statusLabels[$newStatus] ?? $newStatus }}
                        </span>
                    </span>
                </div>
                <div class="order-details">
                    <span class="label">المبلغ الإجمالي:</span>
                    <span class="value">{{ number_format($order->total_amount, 2) }} ر.س</span>
                </div>
                <div class="order-details">
                    <span class="label">تاريخ الطلب:</span>
                    <span class="value">{{ $order->created_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>

            <!-- Status-specific message -->
            <div class="message-content">
                @switch($newStatus)
                    @case('processing')
                        <p><strong>طلبك قيد التجهيز حالياً</strong></p>
                        <p>نحن نعمل على تجهيز طلبك وسيتم شحنه قريباً. سنقوم بإعلامك فور شحن الطلب.</p>
                        @break
                    
                    @case('shipped')
                        <p><strong>تم شحن طلبك بنجاح!</strong></p>
                        <p>طلبك في الطريق إليك وسيصل خلال الفترة المحددة.</p>
                        @if($order->shippingMethod)
                            <p><strong>طريقة الشحن:</strong> {{ $order->shippingMethod->name }}</p>
                        @endif
                        @break
                    
                    @case('delivered')
                        <p><strong>تم تسليم طلبك بنجاح!</strong></p>
                        <p>نشكرك لاختيارك متجرنا ونتمنى أن تكون راضياً عن مشترياتك.</p>
                        <p>إذا كان لديك أي ملاحظات أو تقييم، نسعد بسماعها منك.</p>
                        @break
                    
                    @case('cancelled')
                        <p><strong>تم إلغاء طلبك</strong></p>
                        <p>تم إلغاء طلبك كما طلبت. إذا كان لديك أي استفسار أو تحتاج مساعدة، لا تتردد في التواصل معنا.</p>
                        @break
                    
                    @default
                        <p>تم تحديث حالة طلبك. يمكنك مراجعة التفاصيل الكاملة من خلال الرابط أدناه.</p>
                @endswitch

                @if($order->notes)
                    <div class="divider"></div>
                    <p><strong>ملاحظات إضافية:</strong></p>
                    <p>{{ $order->notes }}</p>
                @endif
            </div>

            <!-- Action Button -->
            <div class="action-button">
                <a href="{{ url("/orders/{$order->id}") }}" class="btn">
                    عرض تفاصيل الطلب
                </a>
            </div>

            <div class="divider"></div>

            <p style="color: #7f8c8d; font-size: 14px; text-align: center;">
                إذا كان لديك أي استفسار، يرجى التواصل معنا على الأرقام المذكورة أدناه.
            </p>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <div class="company-name">{{ $siteName ?? 'متجر قطع الغيار المستعملة' }}</div>
            <div class="contact-info">
                <p>الهاتف: {{ $sitePhone ?? '+966501234567' }}</p>
                <p>البريد الإلكتروني: {{ $siteEmail ?? 'info@autoparts.com' }}</p>
                <p>شكراً لك لاختيارك متجرنا</p>
            </div>
        </div>
    </div>
</body>
</html>