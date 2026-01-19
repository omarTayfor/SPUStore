<?php

echo "=== اختبار API مباشرة ===\n\n";

// تحديد الـ base URL
$baseUrl = 'http://127.0.0.1:8000';

// اختبار API brands.models
echo "=== اختبار api/brands/{brand}/models ===\n";
$brandsUrl = $baseUrl . '/api/brands/1/models';
echo "URL: $brandsUrl\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $brandsUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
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
    echo "❌ خطأ في الاتصال: $error\n";
} else {
    echo "HTTP Code: $httpCode\n";
    echo "Response: $response\n";
    
    if ($httpCode == 200) {
        $data = json_decode($response, true);
        if ($data && is_array($data) && count($data) > 0) {
            echo "✅ تم العثور على " . count($data) . " موديل\n";
            $firstModel = $data[0];
            $modelId = $firstModel['id'] ?? null;
            
            if ($modelId) {
                echo "\n=== اختبار api/models/{model}/generations ===\n";
                $generationsUrl = $baseUrl . '/api/models/' . $modelId . '/generations';
                echo "URL: $generationsUrl\n";
                
                $ch2 = curl_init();
                curl_setopt($ch2, CURLOPT_URL, $generationsUrl);
                curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch2, CURLOPT_TIMEOUT, 10);
                curl_setopt($ch2, CURLOPT_HTTPHEADER, [
                    'Accept: application/json',
                    'Content-Type: application/json'
                ]);
                
                $response2 = curl_exec($ch2);
                $httpCode2 = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
                $error2 = curl_error($ch2);
                curl_close($ch2);
                
                if ($error2) {
                    echo "❌ خطأ في الاتصال: $error2\n";
                } else {
                    echo "HTTP Code: $httpCode2\n";
                    echo "Response: $response2\n";
                    
                    if ($httpCode2 == 200) {
                        $data2 = json_decode($response2, true);
                        if ($data2 && is_array($data2)) {
                            echo "✅ تم العثور على " . count($data2) . " جيل\n";
                            if (count($data2) > 0) {
                                echo "مثال على الجيل الأول:\n";
                                print_r($data2[0]);
                            }
                        } else {
                            echo "⚠️ لا توجد أجيال لهذا الموديل\n";
                        }
                    } else {
                        echo "❌ خطأ HTTP: $httpCode2\n";
                    }
                }
            }
        } else {
            echo "⚠️ لا توجد موديلات للماركة\n";
        }
    } else {
        echo "❌ خطأ HTTP: $httpCode\n";
    }
}

echo "\n=== اختبار مباشر للـ Route ===\n";
echo "يمكنك اختبار الـ routes مباشرة في المتصفح:\n";
echo "1. $baseUrl/api/brands/1/models\n";
echo "2. $baseUrl/api/models/1/generations\n";

echo "\n=== نصائح لحل المشكلة ===\n";
echo "1. تأكد من أن الخادم يعمل على http://127.0.0.1:8000\n";
echo "2. تأكد من وجود بيانات في جداول brands, car_models, car_generations\n";
echo "3. تحقق من console المتصفح للأخطاء JavaScript\n";
echo "4. جرب إعادة تحميل الصفحة بـ Ctrl+F5\n";

echo "\n=== اكتمل الاختبار ===\n";

?>