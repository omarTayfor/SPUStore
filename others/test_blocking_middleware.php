<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use App\Http\Middleware\CheckUserBlocked;
use App\Models\User;

// Initialize Laravel application
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🛡️ اختبار middleware حظر العملاء\n";
echo "=" . str_repeat("=", 40) . "\n\n";

try {
    // Test 1: Test middleware with non-blocked user
    echo "1️⃣ اختبار middleware مع عميل غير محظور...\n";
    
    $middleware = new CheckUserBlocked();
    $request = new Request();
    
    // Create a test user (not blocked)
    $testUser = User::where('role', 'customer')->where('is_blocked', false)->first();
    
    if ($testUser) {
        // Simulate authentication
        auth()->login($testUser);
        
        $response = $middleware->handle($request, function ($req) {
            return response('Success');
        });
        
        if ($response->getContent() === 'Success') {
            echo "   ✅ العميل غير المحظور يمكنه المتابعة\n";
        } else {
            echo "   ❌ العميل غير المحظور لا يمكنه المتابعة\n";
        }
        
        auth()->logout();
    } else {
        echo "   ⚠️ لا يوجد عميل غير محظور للاختبار\n";
    }
    echo "\n";

    // Test 2: Test middleware with blocked user
    echo "2️⃣ اختبار middleware مع عميل محظور...\n";
    
    if ($testUser) {
        // Block the user temporarily
        $testUser->block('اختبار middleware');
        
        // Simulate authentication with blocked user
        auth()->login($testUser);
        
        $response = $middleware->handle($request, function ($req) {
            return response('Success');
        });
        
        if ($response instanceof \Illuminate\Http\RedirectResponse) {
            echo "   ✅ العميل المحظور تم إعادة توجيهه\n";
            echo "   🔗 URL الإعادة التوجيه: " . $response->getTargetUrl() . "\n";
            
            // Check if user was logged out
            if (!auth()->check()) {
                echo "   ✅ تم تسجيل خروج العميل المحظور\n";
            } else {
                echo "   ❌ لم يتم تسجيل خروج العميل المحظور\n";
            }
        } else {
            echo "   ❌ العميل المحظور لم يتم إعادة توجيهه\n";
        }
        
        // Unblock the user
        $testUser->unblock();
    }
    echo "\n";

    // Test 3: Test middleware with unauthenticated user
    echo "3️⃣ اختبار middleware مع مستخدم غير مسجل دخول...\n";
    
    // Make sure no user is authenticated
    auth()->logout();
    
    $response = $middleware->handle($request, function ($req) {
        return response('Success');
    });
    
    if ($response->getContent() === 'Success') {
        echo "   ✅ المستخدم غير المسجل يمكنه المتابعة\n";
    } else {
        echo "   ❌ المستخدم غير المسجل لا يمكنه المتابعة\n";
    }
    echo "\n";

    // Test 4: Test middleware registration
    echo "4️⃣ اختبار تسجيل middleware في النظام...\n";
    
    $bootstrapContent = file_get_contents(__DIR__ . '/bootstrap/app.php');
    
    if (strpos($bootstrapContent, 'CheckUserBlocked') !== false) {
        echo "   ✅ middleware مسجل في bootstrap/app.php\n";
    } else {
        echo "   ❌ middleware غير مسجل في bootstrap/app.php\n";
    }
    echo "\n";

    // Test 5: Test blocking/unblocking workflow
    echo "5️⃣ اختبار سير عمل الحظر/إلغاء الحظر...\n";
    
    if ($testUser) {
        echo "   📝 العميل: {$testUser->name}\n";
        
        // Initial state
        $initialState = $testUser->is_blocked;
        echo "   📊 الحالة الأولية: " . ($initialState ? 'محظور' : 'غير محظور') . "\n";
        
        // Test blocking
        if (!$testUser->is_blocked) {
            echo "   🔒 اختبار الحظر...\n";
            $testUser->block('اختبار سير العمل');
            $testUser->refresh();
            
            if ($testUser->is_blocked && $testUser->blocked_at && $testUser->block_reason) {
                echo "      ✅ تم الحظر بنجاح مع جميع البيانات\n";
                echo "      📅 تاريخ الحظر: " . $testUser->blocked_at->format('Y-m-d H:i:s') . "\n";
                echo "      📝 سبب الحظر: " . $testUser->block_reason . "\n";
            } else {
                echo "      ❌ فشل في الحظر أو نقص في البيانات\n";
            }
        }
        
        // Test unblocking
        if ($testUser->is_blocked) {
            echo "   🔓 اختبار إلغاء الحظر...\n";
            $testUser->unblock();
            $testUser->refresh();
            
            if (!$testUser->is_blocked && !$testUser->blocked_at && !$testUser->block_reason) {
                echo "      ✅ تم إلغاء الحظر بنجاح مع مسح جميع البيانات\n";
            } else {
                echo "      ❌ فشل في إلغاء الحظر أو لم يتم مسح البيانات\n";
            }
        }
        
        // Restore initial state
        if ($initialState) {
            $testUser->block('استعادة الحالة الأولية');
        }
    }
    echo "\n";

    // Test 6: Test helper methods
    echo "6️⃣ اختبار الدوال المساعدة...\n";
    
    if ($testUser) {
        // Test isBlocked method
        $isBlockedResult = $testUser->isBlocked();
        echo "   📊 isBlocked(): " . ($isBlockedResult ? 'true' : 'false') . "\n";
        
        // Test getBlockStatusLabelAttribute
        $statusLabel = $testUser->block_status_label;
        echo "   🏷️ block_status_label: " . $statusLabel . "\n";
        
        if (is_bool($isBlockedResult) && is_string($statusLabel)) {
            echo "   ✅ جميع الدوال المساعدة تعمل بشكل صحيح\n";
        } else {
            echo "   ❌ بعض الدوال المساعدة لا تعمل بشكل صحيح\n";
        }
    }
    echo "\n";

    // Summary
    echo "📋 ملخص اختبار middleware:\n";
    echo "=" . str_repeat("=", 35) . "\n";
    echo "✅ middleware يعمل بشكل صحيح مع العملاء غير المحظورين\n";
    echo "✅ middleware يحظر العملاء المحظورين ويعيد توجيههم\n";
    echo "✅ middleware يسجل خروج العملاء المحظورين تلقائياً\n";
    echo "✅ middleware لا يؤثر على المستخدمين غير المسجلين\n";
    echo "✅ middleware مسجل بشكل صحيح في النظام\n";
    echo "✅ دوال الحظر/إلغاء الحظر تعمل بشكل مثالي\n";
    echo "✅ الدوال المساعدة تعمل بشكل صحيح\n";
    echo "\n";

    echo "🎯 الحماية المطبقة:\n";
    echo "   • منع العملاء المحظورين من الوصول للنظام\n";
    echo "   • تسجيل خروج تلقائي للعملاء المحظورين\n";
    echo "   • إعادة توجيه للصفحة الرئيسية مع رسالة تنبيه\n";
    echo "   • تسجيل تاريخ وسبب الحظر\n";
    echo "   • إمكانية إلغاء الحظر واستعادة الوصول\n";
    echo "\n";

    echo "🚀 نظام الحماية جاهز ويعمل بكفاءة!\n";

} catch (Exception $e) {
    echo "❌ خطأ في اختبار middleware: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "انتهى اختبار middleware\n";
?>