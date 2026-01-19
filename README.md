# متجر قطع الغيار المستعملة - Used Auto Parts Store

## نظرة عامة

متجر إلكتروني شامل لبيع قطع الغيار المستعملة للسيارات مبني باستخدام Laravel 10 مع دعم اللغتين العربية والإنجليزية. يوفر النظام إمكانية استيراد المنتجات من ملفات CSV، توليد أسماء المنتجات تلقائياً، ونظام إدارة متقدم.

## المميزات الرئيسية

### 🚗 إدارة المنتجات
- استيراد المنتجات من ملفات CSV
- توليد أسماء المنتجات ورموز SKU تلقائياً
- إدارة شاملة للمنتجات (إضافة، تعديل، حذف)
- رفع وإدارة صور متعددة للمنتجات
- تصنيف المنتجات حسب نوع السيارة والفئة

### 🔍 البحث والفلترة
- بحث متقدم في المنتجات
- فلترة حسب البراند، الموديل، السنة، والفئة
- بحث مباشر مع اقتراحات
- ترتيب النتائج حسب السعر والتاريخ

### 🛒 عربة التسوق والمفضلة
- إضافة المنتجات لعربة التسوق
- قائمة المنتجات المفضلة
- تحديث فوري للعداد
- حفظ البيانات للمستخدمين المسجلين

### 👤 نظام المستخدمين
- تسجيل الدخول والتسجيل
- إدارة الملف الشخصي
- استعادة كلمة المرور
- نظام صلاحيات متقدم

### 🎛️ لوحة تحكم الأدمن
- إحصائيات شاملة
- إدارة المنتجات والمستخدمين
- استيراد CSV مع معاينة
- نظام النسخ الاحتياطية

### 🌐 دعم متعدد اللغات
- دعم العربية والإنجليزية
- تغيير اتجاه الصفحة (RTL/LTR)
- ترجمة شاملة لجميع النصوص

## متطلبات النظام

- **PHP**: 8.1 أو أحدث
- **MySQL**: 8.0 أو أحدث
- **Composer**: 2.0 أو أحدث
- **Node.js**: 16.0 أو أحدث (للتطوير)

### PHP Extensions المطلوبة
- BCMath, Ctype, cURL, DOM, Fileinfo
- JSON, Mbstring, OpenSSL, PCRE, PDO
- Tokenizer, XML, ZIP, GD

## التثبيت

### 1. استنساخ المشروع
```bash
git clone <repository-url>
cd used-auto-parts-store
```

### 2. تثبيت Dependencies
```bash
# تثبيت PHP dependencies
composer install

# تثبيت Node.js dependencies
npm install
npm run build
```

### 3. إعداد البيئة
```bash
# نسخ ملف البيئة
cp .env.example .env

# توليد مفتاح التطبيق
php artisan key:generate

# تعديل إعدادات قاعدة البيانات في .env
```

### 4. إعداد قاعدة البيانات
```bash
# تشغيل الهجرات
php artisan migrate

# إضافة البيانات التجريبية
php artisan db:seed
```

### 5. إعداد الصلاحيات
```bash
chmod -R 755 storage bootstrap/cache
chmod -R 755 public/images
```

### 6. تشغيل الخادم
```bash
php artisan serve
```

الموقع سيكون متاحاً على: `http://localhost:8000`

## الاستخدام

### الوصول للوحة التحكم
- الرابط: `/admin`
- البريد الإلكتروني: `admin@example.com`
- كلمة المرور: `password`

### استيراد المنتجات من CSV
1. اذهب إلى لوحة التحكم → استيراد المنتجات
2. حضر ملف CSV بالتنسيق المطلوب:
   ```csv
   brand,model,production_years,part_name,part_details,category,price
   Ford,Taurus,2010-2015,Engine,3.5 V6,Engine Parts,1500.00
   ```
3. ارفع الملف وراجع المعاينة
4. أكد الاستيراد

### إدارة المنتجات
- **إضافة منتج**: لوحة التحكم → المنتجات → إضافة جديد
- **تعديل منتج**: اضغط على أيقونة التعديل بجانب المنتج
- **حذف منتج**: اضغط على أيقونة الحذف مع التأكيد

## الاختبار

### اختبار شامل للنظام
```bash
php test_final_comprehensive.php
```

### اختبار الأداء
```bash
php test_performance_final.php
```

### اختبارات محددة
```bash
# اختبار المصادقة
php test_auth_complete.php

# اختبار العربة والمفضلة
php test_cart_wishlist_system.php

# اختبار لوحة التحكم
php test_admin_crud_complete.php
```

## النسخ الاحتياطية

### نسخة احتياطية لقاعدة البيانات
```bash
# إنشاء نسخة احتياطية
php scripts/backup_database.php create

# عرض النسخ المتاحة
php scripts/backup_database.php list

# استعادة نسخة احتياطية
php scripts/backup_database.php restore backup_file.sql
```

### نسخة احتياطية للملفات
```bash
# نسخة احتياطية شاملة
php scripts/backup_files.php full

# نسخة احتياطية للصور فقط
php scripts/backup_files.php uploads
```

## النشر على الخادم

راجع دليل النشر المفصل: [docs/DEPLOYMENT_GUIDE.md](docs/DEPLOYMENT_GUIDE.md)

### خطوات سريعة للنشر
1. رفع الملفات للخادم
2. تثبيت Dependencies: `composer install --no-dev`
3. إعداد ملف `.env` للإنتاج
4. تشغيل الهجرات: `php artisan migrate --force`
5. تحسين التطبيق:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
6. إعداد صلاحيات المجلدات
7. تكوين Web Server (Apache/Nginx)

## الأمان

### الميزات الأمنية المطبقة
- ✅ CSRF Protection
- ✅ XSS Protection
- ✅ SQL Injection Prevention
- ✅ Input Validation
- ✅ Secure File Uploads
- ✅ Rate Limiting
- ✅ Password Hashing

### توصيات إضافية للإنتاج
- استخدام HTTPS
- إعداد Security Headers
- تفعيل Firewall
- مراقبة ملفات السجل
- تحديثات أمنية دورية

## الأداء

### التحسينات المطبقة
- ✅ Database Indexing
- ✅ Query Optimization
- ✅ Caching System
- ✅ Image Optimization
- ✅ Asset Minification

### توصيات إضافية
- استخدام Redis للتخزين المؤقت
- تفعيل Gzip Compression
- استخدام CDN
- تحسين صور WebP

## التوثيق

### الأدلة المتاحة
- [دليل المستخدم للأدمن](docs/ADMIN_USER_GUIDE.md)
- [دليل استيراد CSV](docs/CSV_IMPORT_GUIDE.md)
- [توثيق الكود](docs/CODE_DOCUMENTATION.md)
- [دليل النشر](docs/DEPLOYMENT_GUIDE.md)

## هيكل المشروع

```
used-auto-parts-store/
├── app/
│   ├── Http/Controllers/     # Controllers
│   ├── Models/              # نماذج البيانات
│   ├── Services/            # خدمات منطق الأعمال
│   └── Helpers/             # دوال مساعدة
├── database/
│   ├── migrations/          # ملفات الهجرة
│   └── seeders/            # البيانات التجريبية
├── resources/
│   ├── views/              # ملفات Blade
│   └── lang/               # ملفات الترجمة
├── public/
│   ├── css/                # ملفات CSS
│   ├── js/                 # ملفات JavaScript
│   └── images/             # الصور
├── docs/                   # التوثيق
├── scripts/                # سكريبت النسخ الاحتياطية
└── tests/                  # ملفات الاختبار
```

## المساهمة

### إرشادات المساهمة
1. Fork المشروع
2. إنشاء branch جديد للميزة
3. كتابة الكود مع التوثيق
4. إضافة اختبارات للميزات الجديدة
5. إرسال Pull Request

### معايير الكود
- اتباع PSR-12 coding standards
- كتابة تعليقات واضحة
- إضافة اختبارات للوظائف الجديدة
- توثيق التغييرات

## الدعم الفني

### الحصول على المساعدة
- مراجعة التوثيق أولاً
- فحص ملفات السجل: `storage/logs/laravel.log`
- تشغيل الاختبارات للتأكد من سلامة النظام
- البحث في Issues المفتوحة

### الإبلاغ عن المشاكل
عند الإبلاغ عن مشكلة، يرجى تضمين:
- وصف مفصل للمشكلة
- خطوات إعادة إنتاج المشكلة
- رسائل الخطأ (إن وجدت)
- معلومات البيئة (PHP version, OS, etc.)
- لقطات شاشة (إن أمكن)

## الترخيص

هذا المشروع مرخص تحت رخصة MIT. راجع ملف [LICENSE](LICENSE) للتفاصيل.

## الشكر والتقدير

- Laravel Framework
- Bootstrap CSS Framework
- jQuery JavaScript Library
- جميع المساهمين في المشروع

---

**تم تطوير هذا المشروع بواسطة:** فريق التطوير  
**تاريخ آخر تحديث:** يناير 2025  
**الإصدار:** 1.0.0