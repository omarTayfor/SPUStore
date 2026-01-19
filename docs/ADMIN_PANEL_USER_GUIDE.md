# دليل المستخدم للوحة التحكم الإدارية
# Admin Panel User Guide

## 📋 جدول المحتويات / Table of Contents

1. [مقدمة / Introduction](#introduction)
2. [تسجيل الدخول / Login](#login)
3. [لوحة المعلومات الرئيسية / Dashboard](#dashboard)
4. [إدارة الطلبات / Order Management](#order-management)
5. [إدارة العملاء / Customer Management](#customer-management)
6. [إدارة المنتجات / Product Management](#product-management)
7. [إدارة الكوبونات / Coupon Management](#coupon-management)
8. [إدارة طرق الدفع / Payment Methods](#payment-methods)
9. [إدارة طرق الشحن / Shipping Methods](#shipping-methods)
10. [إدارة الصفحات الثابتة / Static Pages](#static-pages)
11. [إدارة الأسئلة الشائعة / FAQ Management](#faq-management)
12. [التقارير والإحصائيات / Reports & Analytics](#reports-analytics)
13. [الإعدادات العامة / General Settings](#general-settings)
14. [إدارة المستخدمين والأدوار / User & Role Management](#user-role-management)
15. [سجل النشاطات / Activity Logs](#activity-logs)

---

## 1. مقدمة / Introduction {#introduction}

مرحباً بك في دليل المستخدم للوحة التحكم الإدارية لمتجر قطع غيار السيارات المستعملة. هذا الدليل سيساعدك على فهم واستخدام جميع ميزات النظام بكفاءة.

Welcome to the Admin Panel User Guide for the Used Auto Parts Store. This guide will help you understand and efficiently use all system features.

### الميزات الرئيسية / Key Features:
- ✅ إدارة شاملة للطلبات والعملاء
- ✅ نظام تقارير متقدم
- ✅ إدارة المخزون والمنتجات
- ✅ نظام كوبونات وخصومات
- ✅ إعدادات مرنة للدفع والشحن
- ✅ أمان متقدم وتسجيل النشاطات

---

## 2. تسجيل الدخول / Login {#login}

### الوصول للوحة التحكم / Accessing Admin Panel

1. **الرابط / URL**: `https://yourstore.com/admin/login`
2. **أدخل بيانات الدخول / Enter Credentials**:
   - البريد الإلكتروني / Email
   - كلمة المرور / Password
3. **انقر على "تسجيل الدخول" / Click "Login"**

### متطلبات الأمان / Security Requirements:
- ✅ يجب أن تكون مستخدم إداري
- ✅ الحساب غير محظور
- ✅ كلمة مرور قوية مطلوبة

---

## 3. لوحة المعلومات الرئيسية / Dashboard {#dashboard}

لوحة المعلومات هي نقطة البداية وتعرض ملخص شامل لحالة المتجر.

### الإحصائيات الرئيسية / Key Statistics:
- **إجمالي الطلبات / Total Orders**
- **الطلبات المكتملة / Completed Orders**  
- **الطلبات المعلقة / Pending Orders**
- **إجمالي العملاء / Total Customers**
- **إجمالي المنتجات / Total Products**

### الرسوم البيانية / Charts:
- **مبيعات شهرية / Monthly Sales**
- **أداء المنتجات / Product Performance**
- **نشاط العملاء / Customer Activity**

### الطلبات الحديثة / Recent Orders:
- عرض آخر 5 طلبات
- إمكانية الانتقال السريع لتفاصيل الطلب

### المنتجات منخفضة المخزون / Low Stock Products:
- تنبيهات للمنتجات التي تحتاج إعادة تخزين
- عرض الكمية المتبقية

---

## 4. إدارة الطلبات / Order Management {#order-management}

### عرض قائمة الطلبات / Order List

**المسار / Path**: `Admin → Orders`

#### الميزات المتاحة / Available Features:
- **البحث / Search**: بحث برقم الطلب أو اسم العميل
- **الفلترة / Filtering**: حسب الحالة، التاريخ، العميل
- **الترتيب / Sorting**: حسب التاريخ، المبلغ، الحالة
- **التصفح / Pagination**: 20 طلب في الصفحة

#### حالات الطلبات / Order Statuses:
- 🟡 **معلق / Pending**: طلب جديد في انتظار المعالجة
- 🔵 **قيد المعالجة / Processing**: جاري تحضير الطلب
- 🟠 **تم الشحن / Shipped**: تم إرسال الطلب
- 🟢 **تم التسليم / Delivered**: وصل للعميل
- 🔴 **ملغي / Cancelled**: تم إلغاء الطلب

### تفاصيل الطلب / Order Details

**انقر على أي طلب لعرض التفاصيل الكاملة:**

#### معلومات الطلب / Order Information:
- رقم الطلب وتاريخ الإنشاء
- حالة الطلب الحالية
- معلومات العميل الكاملة
- عنوان الشحن

#### المنتجات المطلوبة / Ordered Products:
- قائمة بجميع المنتجات
- الكمية والسعر لكل منتج
- إجمالي المبلغ

#### معلومات الدفع والشحن / Payment & Shipping:
- طريقة الدفع المختارة
- تكلفة الشحن
- معلومات الكوبون (إن وجد)

### تحديث حالة الطلب / Update Order Status

1. **اختر الحالة الجديدة / Select New Status**
2. **انقر "تحديث الحالة" / Click "Update Status"**
3. **سيتم إرسال إشعار للعميل تلقائياً / Customer notification sent automatically**

### طباعة الفاتورة / Print Invoice

- **انقر على "طباعة الفاتورة" / Click "Print Invoice"**
- **سيتم توليد ملف PDF احترافي / Professional PDF generated**
- **يحتوي على جميع تفاصيل الطلب / Contains all order details**

---

## 5. إدارة العملاء / Customer Management {#customer-management}

### قائمة العملاء / Customer List

**المسار / Path**: `Admin → Customers`

#### المعلومات المعروضة / Displayed Information:
- الاسم والبريد الإلكتروني
- رقم الهاتف والمدينة
- عدد الطلبات
- إجمالي المشتريات
- حالة الحساب (نشط/محظور)

### تفاصيل العميل / Customer Details

#### المعلومات الشخصية / Personal Information:
- الاسم الكامل
- البريد الإلكتروني
- رقم الهاتف
- المدينة

#### إحصائيات العميل / Customer Statistics:
- إجمالي الطلبات
- إجمالي المبلغ المنفق
- متوسط قيمة الطلب
- تاريخ آخر طلب

#### سجل الطلبات / Order History:
- قائمة بجميع طلبات العميل
- إمكانية الانتقال لتفاصيل أي طلب

### إدارة حالة العميل / Customer Status Management

#### حظر العميل / Block Customer:
1. **انقر على "حظر العميل" / Click "Block Customer"**
2. **تأكيد العملية / Confirm Action**
3. **سيتم منع العميل من تسجيل الدخول / Customer login blocked**

#### إلغاء الحظر / Unblock Customer:
1. **انقر على "إلغاء الحظر" / Click "Unblock Customer"**
2. **سيتم السماح للعميل بالدخول مرة أخرى / Customer access restored**

---

## 6. إدارة المنتجات / Product Management {#product-management}

### قائمة المنتجات / Product List

**المسار / Path**: `Admin → Products`

#### الميزات المتاحة / Available Features:
- **البحث / Search**: بالاسم أو الوصف
- **الفلترة / Filtering**: حسب الفئة، العلامة التجارية، الحالة
- **إدارة المخزون / Stock Management**
- **تحديث الأسعار / Price Updates**

### إضافة منتج جديد / Add New Product

1. **انقر على "إضافة منتج" / Click "Add Product"**
2. **املأ المعلومات المطلوبة / Fill Required Information**:
   - اسم المنتج
   - الوصف
   - السعر
   - كمية المخزون
   - الفئة والعلامة التجارية
   - صور المنتج

### تحديث المخزون / Stock Updates

- **تحديث الكمية المتاحة / Update Available Quantity**
- **تنبيهات المخزون المنخفض / Low Stock Alerts**
- **تتبع حركة المخزون / Stock Movement Tracking**

---

## 7. إدارة الكوبونات / Coupon Management {#coupon-management}

### إنشاء كوبون جديد / Create New Coupon

**المسار / Path**: `Admin → Coupons → Add New`

#### المعلومات المطلوبة / Required Information:
- **كود الكوبون / Coupon Code**: كود فريد
- **نوع الخصم / Discount Type**: نسبة مئوية أو مبلغ ثابت
- **قيمة الخصم / Discount Value**
- **الحد الأدنى للطلب / Minimum Order Amount**
- **حد الاستخدام / Usage Limit**
- **تاريخ البداية والانتهاء / Start & End Dates**

### إدارة الكوبونات الموجودة / Manage Existing Coupons

#### العمليات المتاحة / Available Actions:
- **تفعيل/تعطيل / Activate/Deactivate**
- **تعديل التفاصيل / Edit Details**
- **عرض الإحصائيات / View Statistics**
- **حذف الكوبون / Delete Coupon**

### تقارير الكوبونات / Coupon Reports

- **إحصائيات الاستخدام / Usage Statistics**
- **الوفورات المحققة / Savings Generated**
- **أداء الكوبونات / Coupon Performance**

---

## 8. إدارة طرق الدفع / Payment Methods {#payment-methods}

### إعداد طرق الدفع / Payment Method Setup

**المسار / Path**: `Admin → Payment Methods`

#### الطرق المتاحة / Available Methods:
- **الدفع نقداً عند الاستلام / Cash on Delivery**
- **التحويل البنكي / Bank Transfer**
- **بوابات الدفع الإلكترونية / Electronic Payment Gateways**

### تكوين طريقة الدفع / Configure Payment Method

1. **اختر طريقة الدفع / Select Payment Method**
2. **أدخل الإعدادات المطلوبة / Enter Required Settings**
3. **فعّل أو عطّل الطريقة / Enable or Disable Method**
4. **احفظ التغييرات / Save Changes**

---

## 9. إدارة طرق الشحن / Shipping Methods {#shipping-methods}

### إضافة شركة شحن / Add Shipping Company

**المعلومات المطلوبة / Required Information:**
- اسم شركة الشحن
- تكلفة الشحن
- مدة التوصيل المتوقعة
- المناطق المتاحة للشحن

### إدارة مناطق الشحن / Shipping Zones Management

- **إضافة مدن جديدة / Add New Cities**
- **تحديد أسعار الشحن / Set Shipping Prices**
- **إدارة أوقات التوصيل / Manage Delivery Times**

---

## 10. إدارة الصفحات الثابتة / Static Pages {#static-pages}

### إنشاء صفحة جديدة / Create New Page

**المسار / Path**: `Admin → Pages → Add New`

#### المعلومات المطلوبة / Required Information:
- **عنوان الصفحة / Page Title**
- **المحتوى / Content**: محرر نصوص غني
- **الرابط المختصر / Slug**: يتم إنشاؤه تلقائياً
- **حالة النشر / Publication Status**

### الصفحات الأساسية / Essential Pages:
- **من نحن / About Us**
- **سياسة الخصوصية / Privacy Policy**
- **شروط الاستخدام / Terms of Service**
- **اتصل بنا / Contact Us**

---

## 11. إدارة الأسئلة الشائعة / FAQ Management {#faq-management}

### إضافة سؤال جديد / Add New FAQ

**المعلومات المطلوبة / Required Information:**
- **السؤال / Question**
- **الجواب / Answer**
- **ترتيب العرض / Display Order**
- **حالة النشر / Publication Status**

### ترتيب الأسئلة / Question Ordering

- **استخدم خاصية السحب والإفلات / Use Drag & Drop**
- **أو حدد رقم الترتيب يدوياً / Or Set Order Number Manually**

---

## 12. التقارير والإحصائيات / Reports & Analytics {#reports-analytics}

### تقارير المبيعات / Sales Reports

**المسار / Path**: `Admin → Reports → Sales`

#### أنواع التقارير / Report Types:
- **تقرير يومي / Daily Report**
- **تقرير أسبوعي / Weekly Report**
- **تقرير شهري / Monthly Report**
- **تقرير مخصص / Custom Range Report**

### تقارير المنتجات / Product Reports

#### التقارير المتاحة / Available Reports:
- **المنتجات الأعلى مبيعاً / Top Selling Products**
- **تقرير المخزون / Inventory Report**
- **المنتجات منخفضة المخزون / Low Stock Report**

### تقارير العملاء / Customer Reports

- **العملاء الأعلى شراءً / Top Customers**
- **إحصائيات العملاء / Customer Analytics**
- **تحليل سلوك العملاء / Customer Behavior Analysis**

### تصدير التقارير / Export Reports

#### الصيغ المتاحة / Available Formats:
- **PDF**: للطباعة والأرشفة
- **Excel**: للتحليل المتقدم
- **CSV**: للاستيراد في أنظمة أخرى

---

## 13. الإعدادات العامة / General Settings {#general-settings}

### إعدادات الموقع الأساسية / Basic Site Settings

**المسار / Path**: `Admin → Settings`

#### الإعدادات المتاحة / Available Settings:
- **اسم المتجر / Store Name**
- **وصف المتجر / Store Description**
- **العملة / Currency**
- **بريد التواصل / Contact Email**
- **رقم الهاتف / Phone Number**

### رفع الشعار / Logo Upload

1. **انقر على "اختيار ملف" / Click "Choose File"**
2. **اختر صورة الشعار / Select Logo Image**
3. **معاينة فورية / Instant Preview**
4. **احفظ التغييرات / Save Changes**

### روابط التواصل الاجتماعي / Social Media Links

- **فيسبوك / Facebook**
- **تويتر / Twitter**
- **إنستغرام / Instagram**
- **يوتيوب / YouTube**

---

## 14. إدارة المستخدمين والأدوار / User & Role Management {#user-role-management}

### إنشاء دور جديد / Create New Role

**المسار / Path**: `Admin → Roles → Add New`

#### الصلاحيات المتاحة / Available Permissions:
- **إدارة الطلبات / Order Management**
- **إدارة المنتجات / Product Management**
- **إدارة العملاء / Customer Management**
- **عرض التقارير / View Reports**
- **إدارة الإعدادات / Settings Management**

### تعيين الأدوار للمستخدمين / Assign Roles to Users

1. **اختر المستخدم / Select User**
2. **حدد الأدوار المطلوبة / Select Required Roles**
3. **احفظ التغييرات / Save Changes**

---

## 15. سجل النشاطات / Activity Logs {#activity-logs}

### عرض سجل النشاطات / View Activity Logs

**المسار / Path**: `Admin → Activity Logs`

#### المعلومات المسجلة / Logged Information:
- **المستخدم / User**: من قام بالعملية
- **النشاط / Activity**: نوع العملية
- **التاريخ والوقت / Date & Time**
- **التفاصيل / Details**: معلومات إضافية

### فلترة السجل / Filter Logs

#### خيارات الفلترة / Filter Options:
- **حسب المستخدم / By User**
- **حسب نوع النشاط / By Activity Type**
- **حسب التاريخ / By Date Range**
- **حسب النموذج / By Model Type**

---

## 🔧 نصائح للاستخدام الأمثل / Best Practices

### الأمان / Security:
- ✅ استخدم كلمات مرور قوية
- ✅ سجل الخروج بعد انتهاء العمل
- ✅ راجع سجل النشاطات بانتظام
- ✅ حدّث الصلاحيات حسب الحاجة

### الأداء / Performance:
- ✅ استخدم الفلاتر لتقليل البيانات المعروضة
- ✅ صدّر التقارير الكبيرة في أوقات الذروة المنخفضة
- ✅ نظف سجل النشاطات القديم دورياً

### إدارة البيانات / Data Management:
- ✅ اعمل نسخ احتياطية منتظمة
- ✅ راجع المخزون بانتظام
- ✅ تابع أداء الكوبونات والعروض
- ✅ حلل تقارير المبيعات لاتخاذ قرارات مدروسة

---

## 📞 الدعم الفني / Technical Support

في حالة مواجهة أي مشاكل أو الحاجة لمساعدة إضافية:

**البريد الإلكتروني / Email**: support@yourstore.com  
**الهاتف / Phone**: +1234567890  
**ساعات العمل / Working Hours**: 9:00 AM - 6:00 PM

---

**تم إعداد هذا الدليل بواسطة فريق التطوير**  
**آخر تحديث: 2025-07-20**