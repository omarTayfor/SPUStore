<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\ShippingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Search API Routes
Route::prefix('search')->group(function () {
    Route::get('/models/{brandId}', [SearchController::class, 'getModels']);
    Route::get('/years/{model}', [SearchController::class, 'getYears']);
    Route::get('/categories', [SearchController::class, 'getCategories']);
    Route::get('/products', [SearchController::class, 'searchProducts']);
});

// Alternative search routes
Route::get('/models/{brandId}', [SearchController::class, 'getModelsByBrand']);
Route::get('/years/{modelId}', [SearchController::class, 'getYearsByModel']);
Route::get('/categories', [SearchController::class, 'getCategories']);

// Coupon API Routes
Route::prefix('coupons')->group(function () {
    Route::post('/validate', [CouponController::class, 'validateCoupon']);
    Route::post('/apply', [CouponController::class, 'applyCoupon']);
});

// Shipping API Routes
Route::prefix('shipping')->group(function () {
    Route::post('/calculate', [ShippingController::class, 'calculateShipping']);
    Route::get('/zones', [ShippingController::class, 'getShippingZones']);
});

// Real-time AJAX endpoints (WebSocket replacement)
Route::prefix('realtime')->group(function () {
    Route::get('/cart/count', [\App\Http\Controllers\Api\RealtimeController::class, 'cartCount']);
    Route::get('/notifications/unread', [\App\Http\Controllers\Api\RealtimeController::class, 'notificationsCount']);
    Route::get('/system/status', [\App\Http\Controllers\Api\RealtimeController::class, 'systemStatus']);
});

// Direct endpoints for backward compatibility
Route::get('/cart/count', [\App\Http\Controllers\Api\RealtimeController::class, 'cartCount']);
Route::get('/notifications/unread', [\App\Http\Controllers\Api\RealtimeController::class, 'notificationsCount']);
Route::get('/system/status', [\App\Http\Controllers\Api\RealtimeController::class, 'systemStatus']);