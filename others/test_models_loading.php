<?php
/**
 * اختبار تحميل موديلات السيارات
 * Test Car Models Loading
 */

echo "🔧 اختبار تحميل موديلات السيارات\n";
echo "===============================\n\n";

// محاكاة طلب AJAX
$brandId = 1; // Ford
$url = "http://localhost:8000/admin/brands/{$brandId}/models";

echo "📡 اختبار الـ API:\n";
echo "URL: {$url}\n\n";

// استخدام cURL لاختبار الـ API
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json',
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "❌ خطأ في الاتصال: {$error}\n";
} else {
    echo "📊 HTTP Status Code: {$httpCode}\n";
    
    if ($httpCode == 200) {
        echo "✅ الـ API يعمل بنجاح!\n\n";
        echo "📋 الاستجابة:\n";
        
        $data = json_decode($response, true);
        if ($data && is_array($data)) {
            echo "عدد الموديلات: " . count($data) . "\n\n";
            
            foreach ($data as $model) {
                echo "- {$model['name']} (ID: {$model['id']})\n";
            }
            
            echo "\n🌐 JSON Response:\n";
            echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
        } else {
            echo "⚠️ الاستجابة ليست JSON صحيح\n";
            echo "Raw Response: {$response}\n";
        }
    } else {
        echo "❌ خطأ HTTP: {$httpCode}\n";
        echo "Response: {$response}\n";
    }
}

echo "\n🧪 اختبار JavaScript:\n";
echo "====================\n";

// إنشاء ملف HTML لاختبار JavaScript
$testHtml = '<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اختبار تحميل الموديلات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">🔧 اختبار تحميل موديلات السيارات</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label for="brand_id" class="form-label">العلامة التجارية:</label>
                        <select class="form-select" id="brand_id">
                            <option value="">اختر العلامة التجارية</option>
                            <option value="1">Ford</option>
                            <option value="2">Toyota</option>
                            <option value="3">Honda</option>
                            <option value="4">Chevrolet</option>
                            <option value="5">Nissan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="model_id" class="form-label">الموديل:</label>
                        <select class="form-select" id="model_id">
                            <option value="">اختر الموديل</option>
                        </select>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h5>نتيجة الاختبار:</h5>
                    <div id="test-result" class="alert alert-info">
                        اختر علامة تجارية لرؤية الموديلات...
                    </div>
                </div>
                
                <div class="mt-3">
                    <h6>سجل الأحداث:</h6>
                    <div id="log" class="bg-light p-3 rounded" style="height: 200px; overflow-y: auto; font-family: monospace; font-size: 12px;"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function addLog(message) {
            const log = document.getElementById("log");
            const time = new Date().toLocaleTimeString();
            log.innerHTML += `[${time}] ${message}<br>`;
            log.scrollTop = log.scrollHeight;
        }

        $(document).ready(function() {
            addLog("✅ تم تحميل الصفحة بنجاح");
            
            $("#brand_id").change(function() {
                const brandId = $(this).val();
                const brandName = $(this).find("option:selected").text();
                const modelSelect = $("#model_id");
                const resultDiv = $("#test-result");
                
                addLog(`🔄 تم اختيار العلامة التجارية: ${brandName} (ID: ${brandId})`);
                
                modelSelect.html("<option value=\"\">اختر الموديل</option>");
                
                if (brandId) {
                    addLog(`📡 إرسال طلب AJAX إلى: /admin/brands/${brandId}/models`);
                    
                    $.ajax({
                        url: `/admin/brands/${brandId}/models`,
                        method: "GET",
                        success: function(models) {
                            addLog(`✅ تم استلام ${models.length} موديل بنجاح`);
                            
                            if (models.length > 0) {
                                models.forEach(function(model) {
                                    modelSelect.append(`<option value="${model.id}">${model.name}</option>`);
                                    addLog(`➕ تم إضافة الموديل: ${model.name} (ID: ${model.id})`);
                                });
                                
                                resultDiv.removeClass("alert-info alert-danger").addClass("alert-success");
                                resultDiv.html(`✅ تم تحميل ${models.length} موديل بنجاح للعلامة التجارية ${brandName}`);
                            } else {
                                resultDiv.removeClass("alert-info alert-success").addClass("alert-warning");
                                resultDiv.html(`⚠️ لا توجد موديلات للعلامة التجارية ${brandName}`);
                                addLog(`⚠️ لا توجد موديلات للعلامة التجارية ${brandName}`);
                            }
                        },
                        error: function(xhr, status, error) {
                            addLog(`❌ خطأ في تحميل الموديلات: ${error}`);
                            addLog(`📄 HTTP Status: ${xhr.status}`);
                            addLog(`📝 Response: ${xhr.responseText}`);
                            
                            resultDiv.removeClass("alert-info alert-success").addClass("alert-danger");
                            resultDiv.html(`❌ فشل في تحميل الموديلات: ${error}`);
                        }
                    });
                } else {
                    resultDiv.removeClass("alert-success alert-danger").addClass("alert-info");
                    resultDiv.html("اختر علامة تجارية لرؤية الموديلات...");
                    addLog("🔄 تم إلغاء اختيار العلامة التجارية");
                }
            });
            
            $("#model_id").change(function() {
                const modelName = $(this).find("option:selected").text();
                const modelId = $(this).val();
                
                if (modelId) {
                    addLog(`✅ تم اختيار الموديل: ${modelName} (ID: ${modelId})`);
                }
            });
        });
    </script>
</body>
</html>';

file_put_contents('used-auto-parts-store/public/test-models-loading.html', $testHtml);
echo "✅ تم إنشاء صفحة اختبار JavaScript: public/test-models-loading.html\n";

echo "\n🔗 روابط الاختبار:\n";
echo "==================\n";
echo "1. اختبار JavaScript: http://localhost:8000/test-models-loading.html\n";
echo "2. اختبار API مباشر: http://localhost:8000/admin/brands/1/models\n";
echo "3. صفحة إضافة منتج: http://localhost:8000/admin/products/create\n";

echo "\n📝 التعليمات:\n";
echo "=============\n";
echo "1. افتح صفحة اختبار JavaScript في المتصفح\n";
echo "2. اختر علامة تجارية من القائمة المنسدلة\n";
echo "3. يجب أن تظهر الموديلات في القائمة الثانية\n";
echo "4. راقب سجل الأحداث لمتابعة العملية\n";

echo "\n✅ انتهى الاختبار!\n";
?>