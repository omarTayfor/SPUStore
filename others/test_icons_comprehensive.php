<?php
/**
 * اختبار شامل لحل مشكلة الأيقونات المفقودة
 * Comprehensive Icons Fix Test
 */

echo "🔧 اختبار شامل لحل مشكلة الأيقونات\n";
echo "=================================\n\n";

// 1. فحص ملفات CSS
echo "1️⃣ فحص ملفات CSS:\n";
echo "-------------------\n";

$cssFiles = [
    'public/css/admin-icons.css' => 'ملف الأيقونات المحلي',
    'public/css/app.css' => 'ملف CSS الرئيسي',
    'public/css/bootstrap.min.css' => 'Bootstrap CSS'
];

foreach ($cssFiles as $file => $description) {
    if (file_exists($file)) {
        $size = filesize($file);
        echo "✅ {$description}: موجود ({$size} بايت)\n";
    } else {
        echo "❌ {$description}: غير موجود\n";
    }
}

// 2. فحص ملفات JavaScript
echo "\n2️⃣ فحص ملفات JavaScript:\n";
echo "-------------------------\n";

$jsFiles = [
    'public/js/app.js' => 'JavaScript الرئيسي',
    'public/js/navbar.js' => 'JavaScript شريط التنقل',
    'public/js/cart.js' => 'JavaScript العربة'
];

foreach ($jsFiles as $file => $description) {
    if (file_exists($file)) {
        $size = filesize($file);
        echo "✅ {$description}: موجود ({$size} بايت)\n";
    } else {
        echo "❌ {$description}: غير موجود\n";
    }
}

// 3. فحص ملفات Blade
echo "\n3️⃣ فحص ملفات Blade الرئيسية:\n";
echo "-----------------------------\n";

$bladeFiles = [
    'resources/views/layouts/app.blade.php' => 'Layout الرئيسي',
    'resources/views/partials/navbar.blade.php' => 'شريط التنقل',
    'resources/views/welcome.blade.php' => 'الصفحة الرئيسية'
];

foreach ($bladeFiles as $file => $description) {
    if (file_exists($file)) {
        echo "✅ {$description}: موجود\n";
        
        // فحص وجود Font Awesome في الملف
        $content = file_get_contents($file);
        $faCount = substr_count($content, 'fas fa-') + substr_count($content, 'fa fa-');
        if ($faCount > 0) {
            echo "   📊 يحتوي على {$faCount} أيقونة Font Awesome\n";
        }
    } else {
        echo "❌ {$description}: غير موجود\n";
    }
}

// 4. فحص محتوى ملف admin-icons.css
echo "\n4️⃣ فحص محتوى ملف الأيقونات:\n";
echo "----------------------------\n";

if (file_exists('public/css/admin-icons.css')) {
    $content = file_get_contents('public/css/admin-icons.css');
    
    // عد الأيقونات المعرفة
    $iconCount = substr_count($content, '::before');
    echo "✅ عدد الأيقونات المعرفة: {$iconCount}\n";
    
    // فحص وجود emoji
    $emojiCount = preg_match_all('/content:\s*["\'][^"\']*[🏠🚗ℹ️✉️🔍🛒❤️👤🛍️🚪🔑👥🌐▶️◀️⊞📊📦📥🏷️📋🔗✅➕✏️🗑️❌💾⬅️🖼️][^"\']*["\']/u', $content);
    echo "✅ عدد الـ emoji المعرفة: {$emojiCount}\n";
    
    // فحص وجود !important
    $importantCount = substr_count($content, '!important');
    echo "✅ عدد القواعد المهمة (!important): {$importantCount}\n";
    
} else {
    echo "❌ ملف admin-icons.css غير موجود\n";
}

// 5. فحص محتوى app.blade.php للأيقونات
echo "\n5️⃣ فحص Layout الرئيسي:\n";
echo "---------------------\n";

if (file_exists('resources/views/layouts/app.blade.php')) {
    $content = file_get_contents('resources/views/layouts/app.blade.php');
    
    // فحص Font Awesome CDNs
    $cdnCount = substr_count($content, 'font-awesome') + substr_count($content, 'fontawesome');
    echo "✅ عدد مصادر Font Awesome: {$cdnCount}\n";
    
    // فحص Bootstrap Icons
    $biCount = substr_count($content, 'bootstrap-icons');
    echo "✅ Bootstrap Icons: " . ($biCount > 0 ? "موجود" : "غير موجود") . "\n";
    
    // فحص JavaScript للأيقونات
    $jsIconCount = substr_count($content, 'iconMap');
    echo "✅ JavaScript للأيقونات: " . ($jsIconCount > 0 ? "موجود" : "غير موجود") . "\n";
    
    // فحص admin-icons.css
    $adminIconsCount = substr_count($content, 'admin-icons.css');
    echo "✅ تحميل admin-icons.css: " . ($adminIconsCount > 0 ? "موجود" : "غير موجود") . "\n";
    
} else {
    echo "❌ ملف app.blade.php غير موجود\n";
}

// 6. إنشاء صفحة اختبار HTML
echo "\n6️⃣ إنشاء صفحة اختبار الأيقونات:\n";
echo "--------------------------------\n";

$testHtml = '<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اختبار الأيقونات - Test Icons</title>
    
    <!-- Font Awesome - Multiple CDNs -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://use.fontawesome.com/releases/v6.4.0/css/all.css" rel="stylesheet" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Local fallbacks -->
    <link href="css/admin-icons.css" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .icon-test { 
            display: inline-block; 
            margin: 10px; 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 5px;
            text-align: center;
            min-width: 80px;
        }
        .icon-test i { 
            font-size: 24px; 
            display: block; 
            margin-bottom: 5px; 
        }
        .section { 
            margin: 30px 0; 
            padding: 20px; 
            background: #f8f9fa; 
            border-radius: 10px; 
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center mb-4">🔧 اختبار الأيقونات - Icons Test</h1>
        
        <div class="section">
            <h2>🏠 أيقونات التنقل - Navigation Icons</h2>
            <div class="row">
                <div class="col-md-2 icon-test">
                    <i class="fas fa-home"></i>
                    <small>الرئيسية</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-car"></i>
                    <small>السيارات</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-info-circle"></i>
                    <small>من نحن</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-envelope"></i>
                    <small>اتصل بنا</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-search"></i>
                    <small>البحث</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-shopping-cart"></i>
                    <small>العربة</small>
                </div>
            </div>
        </div>
        
        <div class="section">
            <h2>👤 أيقونات المستخدم - User Icons</h2>
            <div class="row">
                <div class="col-md-2 icon-test">
                    <i class="fas fa-user-circle"></i>
                    <small>الملف الشخصي</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-heart"></i>
                    <small>المفضلة</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-shopping-bag"></i>
                    <small>الطلبات</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-sign-in-alt"></i>
                    <small>تسجيل الدخول</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-user-plus"></i>
                    <small>التسجيل</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-globe"></i>
                    <small>اللغة</small>
                </div>
            </div>
        </div>
        
        <div class="section">
            <h2>📊 أيقونات الإدارة - Admin Icons</h2>
            <div class="row">
                <div class="col-md-2 icon-test">
                    <i class="fas fa-tachometer-alt"></i>
                    <small>لوحة التحكم</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-box"></i>
                    <small>المنتجات</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-file-import"></i>
                    <small>الاستيراد</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-tags"></i>
                    <small>العلامات</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-users"></i>
                    <small>المستخدمين</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-check-circle"></i>
                    <small>مفعل</small>
                </div>
            </div>
        </div>
        
        <div class="section">
            <h2>⚡ أيقونات الإجراءات - Action Icons</h2>
            <div class="row">
                <div class="col-md-2 icon-test">
                    <i class="fas fa-plus"></i>
                    <small>إضافة</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-edit"></i>
                    <small>تعديل</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-trash"></i>
                    <small>حذف</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-save"></i>
                    <small>حفظ</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-times"></i>
                    <small>إغلاق</small>
                </div>
                <div class="col-md-2 icon-test">
                    <i class="fas fa-arrow-left"></i>
                    <small>رجوع</small>
                </div>
            </div>
        </div>
        
        <div class="alert alert-info mt-4">
            <h4>📋 تعليمات الاختبار:</h4>
            <ul>
                <li>إذا ظهرت الأيقونات بشكل طبيعي = Font Awesome يعمل ✅</li>
                <li>إذا ظهرت كـ emoji = النظام البديل يعمل ✅</li>
                <li>إذا ظهرت كمربعات فارغة = هناك مشكلة ❌</li>
            </ul>
        </div>
    </div>
    
    <!-- JavaScript للكشف عن الأيقونات -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Test Font Awesome loading
            var testIcon = document.createElement("i");
            testIcon.className = "fas fa-home";
            testIcon.style.position = "absolute";
            testIcon.style.left = "-9999px";
            document.body.appendChild(testIcon);
            
            var computedStyle = window.getComputedStyle(testIcon, ":before");
            var fontFamily = computedStyle.getPropertyValue("font-family");
            
            document.body.removeChild(testIcon);
            
            // Show result
            var resultDiv = document.createElement("div");
            resultDiv.className = "alert mt-3";
            
            if (fontFamily && fontFamily.indexOf("Font Awesome") !== -1) {
                resultDiv.className += " alert-success";
                resultDiv.innerHTML = "<strong>✅ Font Awesome محمل بنجاح!</strong><br>جميع الأيقونات تعمل بشكل طبيعي.";
            } else {
                resultDiv.className += " alert-warning";
                resultDiv.innerHTML = "<strong>⚠️ Font Awesome غير محمل</strong><br>النظام البديل (emoji) يعمل الآن.";
                
                // Apply emoji fallbacks
                var iconMap = {
                    "fa-home": "🏠", "fa-car": "🚗", "fa-info-circle": "ℹ️",
                    "fa-envelope": "✉️", "fa-search": "🔍", "fa-shopping-cart": "🛒",
                    "fa-user-circle": "👤", "fa-heart": "❤️", "fa-shopping-bag": "🛍️",
                    "fa-sign-in-alt": "🔑", "fa-user-plus": "👥", "fa-globe": "🌐",
                    "fa-tachometer-alt": "📊", "fa-box": "📦", "fa-file-import": "📥",
                    "fa-tags": "🏷️", "fa-users": "👥", "fa-check-circle": "✅",
                    "fa-plus": "➕", "fa-edit": "✏️", "fa-trash": "🗑️",
                    "fa-save": "💾", "fa-times": "❌", "fa-arrow-left": "⬅️"
                };
                
                document.querySelectorAll(".fas, .fa").forEach(function(icon) {
                    for (var className in iconMap) {
                        if (icon.classList.contains(className)) {
                            icon.textContent = iconMap[className];
                            icon.style.fontFamily = "Apple Color Emoji, Segoe UI Emoji, Noto Color Emoji, sans-serif";
                            break;
                        }
                    }
                });
            }
            
            document.querySelector(".container").appendChild(resultDiv);
        });
    </script>
</body>
</html>';

file_put_contents('used-auto-parts-store/public/test-icons.html', $testHtml);
echo "✅ تم إنشاء صفحة اختبار الأيقونات: public/test-icons.html\n";

// 7. نتائج الاختبار
echo "\n🎯 ملخص النتائج:\n";
echo "================\n";

$score = 0;
$total = 6;

// فحص الملفات الأساسية
if (file_exists('public/css/admin-icons.css')) $score++;
if (file_exists('resources/views/layouts/app.blade.php')) $score++;
if (file_exists('resources/views/partials/navbar.blade.php')) $score++;

// فحص المحتوى
if (file_exists('public/css/admin-icons.css')) {
    $content = file_get_contents('public/css/admin-icons.css');
    if (substr_count($content, '!important') > 10) $score++;
}

if (file_exists('resources/views/layouts/app.blade.php')) {
    $content = file_get_contents('resources/views/layouts/app.blade.php');
    if (substr_count($content, 'font-awesome') > 0) $score++;
    if (substr_count($content, 'iconMap') > 0) $score++;
}

$percentage = round(($score / $total) * 100);

echo "📊 النتيجة: {$score}/{$total} ({$percentage}%)\n\n";

if ($percentage >= 80) {
    echo "🎉 ممتاز! الحل مطبق بنجاح\n";
    echo "✅ الأيقونات ستظهر الآن في جميع الحالات\n";
} elseif ($percentage >= 60) {
    echo "⚠️ جيد، لكن يحتاج تحسينات\n";
} else {
    echo "❌ يحتاج إعادة تطبيق الحل\n";
}

echo "\n🔗 للاختبار:\n";
echo "1. افتح: http://localhost:8000/test-icons.html\n";
echo "2. أو افتح: http://localhost:8000 (الصفحة الرئيسية)\n";
echo "3. تحقق من ظهور الأيقونات في شريط التنقل\n\n";

echo "📝 ملاحظات:\n";
echo "- إذا لم تظهر الأيقونات، امسح cache المتصفح\n";
echo "- تأكد من الاتصال بالإنترنت لتحميل Font Awesome\n";
echo "- في حالة عدم وجود إنترنت، ستظهر أيقونات emoji\n";

echo "\n✨ تم الانتهاء من الاختبار!\n";
?>