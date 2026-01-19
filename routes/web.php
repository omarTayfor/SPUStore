<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ImportController;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Language switching route
Route::get('/locale/{locale}', function ($locale) {
    if (in_array($locale, array_keys(config('app.available_locales', ['ar' => 'العربية', 'en' => 'English'])))) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('locale.switch');

// Route to reset locale to default (English)
Route::get('/reset-locale', function () {
    session(['locale' => 'en']);
    return redirect('/');
});

// Route to set English directly
Route::get('/set-english', function () {
    session(['locale' => 'en']);
    return redirect()->back();
});

// About Us page route
Route::get('/about-us', function () {
    return view('pages.about');
})->name('about-us');

// Pages route for dynamic pages
Route::get('/pages/{slug}', function ($slug) {
    // This would normally fetch from database
    return view('pages.' . $slug);
})->name('pages.dynamic');

// Product routes
Route::get('/products', [App\Http\Controllers\ProductController::class, 'index'])->name('products.index');

Route::get('/products/search', [App\Http\Controllers\SearchController::class, 'index'])->name('products.search');

// Categories routes
Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])->name('categories.index');

Route::get('/products/brand/{brand}', [App\Http\Controllers\ProductController::class, 'byBrand'])->name('products.brand');

Route::get('/products/category/{category}', [App\Http\Controllers\ProductController::class, 'byCategory'])->name('products.category');

Route::get('/products/{sku}', [App\Http\Controllers\ProductController::class, 'show'])->name('products.show');

// Cart routes with reasonable rate limiting
Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart');
Route::middleware('rate.limit:120,1')->group(function () {
    Route::post('/cart/add', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{id}', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
});

// Wishlist routes with reasonable rate limiting
Route::get('/wishlist', [App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
Route::middleware('rate.limit:120,1')->group(function () {
    Route::post('/wishlist/add', [App\Http\Controllers\WishlistController::class, 'add'])->name('wishlist.add');
    Route::post('/wishlist/toggle', [App\Http\Controllers\WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{id}', [App\Http\Controllers\WishlistController::class, 'remove'])->name('wishlist.remove');
    Route::delete('/wishlist/product', [App\Http\Controllers\WishlistController::class, 'removeByProduct'])->name('wishlist.remove.product');
    Route::delete('/wishlist/clear', [App\Http\Controllers\WishlistController::class, 'clear'])->name('wishlist.clear');
});

// Authentication routes with rate limiting
Route::get('/login', [App\Http\Controllers\Auth\AuthController::class, 'showLoginForm'])->name('login');
Route::get('/register', [App\Http\Controllers\Auth\AuthController::class, 'showRegistrationForm'])->name('register');

// API routes for AJAX functionality
Route::prefix('api')->group(function () {
    // Cart API
    Route::get('/cart/count', function () {
        return response()->json(['count' => 0]);
    });
    
    // Notifications API
    Route::get('/notifications/unread', function () {
        return response()->json(['count' => 0]);
    });
    
    // System health API
    Route::get('/system/status', function () {
        return response()->json(['status' => 'ok', 'timestamp' => now()]);
    });
    
    // Products API
    Route::get('/products/refresh', function () {
        return response()->json(['success' => true, 'updated' => false, 'message' => 'Products are up to date']);
    });
    
    // Search suggestions API
    Route::get('/search/suggestions', function () {
        return response()->json(['suggestions' => []]);
    });
    
    // Search API
    Route::get('/search', function () {
        return response()->json(['has_results' => false, 'products' => [], 'pagination' => ['from' => 0, 'to' => 0, 'total' => 0]]);
    });
});

Route::middleware('rate.limit:100,1')->group(function () {
    Route::post('/login', [App\Http\Controllers\Auth\AuthController::class, 'login']);
    Route::post('/register', [App\Http\Controllers\Auth\AuthController::class, 'register']);
});

Route::post('/logout', [App\Http\Controllers\Auth\AuthController::class, 'logout'])->name('logout');

// Password reset routes with rate limiting
Route::get('/forgot-password', [App\Http\Controllers\Auth\AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\AuthController::class, 'showResetPasswordForm'])->name('password.reset');

Route::middleware('rate.limit:5,5')->group(function () {
    Route::post('/forgot-password', [App\Http\Controllers\Auth\AuthController::class, 'forgotPassword'])->name('password.email');
    Route::post('/reset-password', [App\Http\Controllers\Auth\AuthController::class, 'resetPassword'])->name('password.update');
});

// User profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Static pages
Route::get('/about', [App\Http\Controllers\PagesController::class, 'about'])->name('about');
Route::get('/contact', [App\Http\Controllers\PagesController::class, 'contact'])->name('contact');
Route::middleware('rate.limit:10,10')->group(function () {
    Route::post('/contact', [App\Http\Controllers\PagesController::class, 'contactSubmit'])->name('contact.submit');
});
Route::get('/terms', [App\Http\Controllers\PagesController::class, 'terms'])->name('terms');
Route::get('/privacy', [App\Http\Controllers\PagesController::class, 'privacy'])->name('privacy');
Route::get('/faq', [App\Http\Controllers\FAQController::class, 'index'])->name('faq');
Route::get('/faqs/search', [App\Http\Controllers\FAQController::class, 'search'])->name('faqs.search');
Route::get('/faqs/{faq}', [App\Http\Controllers\FAQController::class, 'show'])->name('faqs.show');

// Dynamic Pages will be moved to the end

// API routes for AJAX calls (rate limiting temporarily disabled)
Route::prefix('api')->group(function () {
    Route::get('/brands/{brand}/models', function ($brandId) {
        $cacheService = app(\App\Services\CacheService::class);
        $models = $cacheService->getBrandModels($brandId);
        return response()->json($models);
    })->name('api.brands.models');
    
    Route::get('/models/{model}/generations', function ($modelId) {
        try {
            $model = \App\Models\CarModel::findOrFail($modelId);
            $generations = $model->generations()
                ->select('id', 'generation_years', 'generation_display')
                ->orderBy('generation_years')
                ->get();
            return response()->json($generations);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Model not found'], 404);
        }
    })->name('api.models.generations');
    
    Route::get('/cart/count', [App\Http\Controllers\CartController::class, 'count'])->name('api.cart.count');
    Route::get('/wishlist/count', [App\Http\Controllers\WishlistController::class, 'count'])->name('api.wishlist.count');
    Route::get('/wishlist/check', [App\Http\Controllers\WishlistController::class, 'check'])->name('api.wishlist.check');
    
    // Search API routes with reasonable rate limiting
    Route::middleware('rate.limit:60,1')->group(function () {
        Route::get('/search', [App\Http\Controllers\SearchController::class, 'ajax'])->name('api.search');
        Route::get('/search/suggestions', [App\Http\Controllers\SearchController::class, 'suggestions'])->name('api.search.suggestions');
    });
    
    // Product API routes
    Route::get('/products', [App\Http\Controllers\ProductController::class, 'ajax'])->name('products.ajax');
    
    // Shipping API routes
    Route::get('/shipping/calculate', [App\Http\Controllers\Api\ShippingController::class, 'calculate'])->name('api.shipping.calculate');
    Route::get('/shipping/zones/{country}', [App\Http\Controllers\Api\ShippingController::class, 'getZonesForCountry'])->name('api.shipping.zones');
    Route::get('/shipping/methods/{zone}', [App\Http\Controllers\Api\ShippingController::class, 'getMethodsForZone'])->name('api.shipping.methods');
    Route::post('/shipping/validate', [App\Http\Controllers\Api\ShippingController::class, 'validateSelection'])->name('api.shipping.validate');
    Route::get('/shipping/breakdown', [App\Http\Controllers\Api\ShippingController::class, 'getBreakdown'])->name('api.shipping.breakdown');
    Route::get('/shipping/cheapest', [App\Http\Controllers\Api\ShippingController::class, 'getCheapest'])->name('api.shipping.cheapest');
    Route::get('/shipping/fastest', [App\Http\Controllers\Api\ShippingController::class, 'getFastest'])->name('api.shipping.fastest');
    Route::get('/shipping/availability', [App\Http\Controllers\Api\ShippingController::class, 'checkAvailability'])->name('api.shipping.availability');
    Route::post('/shipping/bulk-calculate', [App\Http\Controllers\Api\ShippingController::class, 'bulkCalculate'])->name('api.shipping.bulk-calculate');
    Route::get('/shipping/statistics', [App\Http\Controllers\Api\ShippingController::class, 'getStatistics'])->name('api.shipping.statistics');
    
    // Coupon API routes
    Route::post('/coupons/validate', [App\Http\Controllers\Api\CouponController::class, 'validateCoupon'])->name('api.coupons.validate');
    Route::post('/coupons/apply', [App\Http\Controllers\Api\CouponController::class, 'apply'])->name('api.coupons.apply');
    Route::post('/coupons/remove', [App\Http\Controllers\Api\CouponController::class, 'remove'])->name('api.coupons.remove');
    Route::get('/coupons/active', [App\Http\Controllers\Api\CouponController::class, 'getActive'])->name('api.coupons.active');
    Route::get('/coupons/recommendations', [App\Http\Controllers\Api\CouponController::class, 'getRecommendations'])->name('api.coupons.recommendations');
    Route::post('/coupons/bulk-validate', [App\Http\Controllers\Api\CouponController::class, 'bulkValidate'])->name('api.coupons.bulk-validate');
    Route::get('/coupons/{coupon}/stats', [App\Http\Controllers\Api\CouponController::class, 'getUsageStats'])->name('api.coupons.stats');
    Route::get('/coupons/system-stats', [App\Http\Controllers\Api\CouponController::class, 'getSystemStats'])->name('api.coupons.system-stats');
    Route::get('/coupons/top-performing', [App\Http\Controllers\Api\CouponController::class, 'getTopPerforming'])->name('api.coupons.top-performing');
    Route::post('/coupons/generate-report', [App\Http\Controllers\Api\CouponController::class, 'generateReport'])->name('api.coupons.generate-report');
    Route::post('/coupons/cleanup-expired', [App\Http\Controllers\Api\CouponController::class, 'cleanupExpired'])->name('api.coupons.cleanup-expired');
});

// Test route for layout
Route::get('/test-layout', function () {
    return view('test-layout');
})->name('test.layout');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Login routes
    Route::get('/login', [App\Http\Controllers\Admin\AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Admin\AdminAuthController::class, 'login']);
    Route::post('/logout', [App\Http\Controllers\Admin\AdminAuthController::class, 'logout'])->name('logout');
});

// Admin Routes with activity logging and auth middleware
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin', 'log.admin.activity'])->group(function () {
    // Dashboard
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index']);
    
    // Dashboard API Routes
    Route::get('/dashboard/stats', [App\Http\Controllers\Admin\DashboardController::class, 'getStats'])->name('dashboard.stats');
    Route::get('/dashboard/monthly-sales', [App\Http\Controllers\Admin\DashboardController::class, 'getMonthlySalesData'])->name('dashboard.monthly-sales');
    Route::get('/dashboard/daily-sales', [App\Http\Controllers\Admin\DashboardController::class, 'getDailySalesData'])->name('dashboard.daily-sales');
    Route::get('/dashboard/top-products', [App\Http\Controllers\Admin\DashboardController::class, 'getTopProducts'])->name('dashboard.top-products');
    Route::get('/dashboard/top-customers', [App\Http\Controllers\Admin\DashboardController::class, 'getTopCustomers'])->name('dashboard.top-customers');
    Route::get('/dashboard/order-status', [App\Http\Controllers\Admin\DashboardController::class, 'getOrderStatusDistribution'])->name('dashboard.order-status');
    Route::get('/dashboard/sales-by-category', [App\Http\Controllers\Admin\DashboardController::class, 'getSalesByCategory'])->name('dashboard.sales-by-category');
    Route::get('/dashboard/sales-by-brand', [App\Http\Controllers\Admin\DashboardController::class, 'getSalesByBrand'])->name('dashboard.sales-by-brand');
    Route::get('/dashboard/low-stock', [App\Http\Controllers\Admin\DashboardController::class, 'getLowStockProducts'])->name('dashboard.low-stock');
    Route::get('/dashboard/sales-comparison', [App\Http\Controllers\Admin\DashboardController::class, 'getSalesComparison'])->name('dashboard.sales-comparison');
    Route::get('/dashboard/customer-acquisition', [App\Http\Controllers\Admin\DashboardController::class, 'getCustomerAcquisitionData'])->name('dashboard.customer-acquisition');
    Route::get('/dashboard/revenue-growth', [App\Http\Controllers\Admin\DashboardController::class, 'getRevenueGrowthRate'])->name('dashboard.revenue-growth');
    Route::get('/dashboard/export', [App\Http\Controllers\Admin\DashboardController::class, 'exportData'])->name('dashboard.export');
    Route::post('/dashboard/refresh-cache', [App\Http\Controllers\Admin\DashboardController::class, 'refreshCache'])->name('dashboard.refresh-cache');
    
    // Products Management
    Route::get('/products', [App\Http\Controllers\Admin\AdminController::class, 'products'])->name('products.index');
    Route::get('/products/create', [App\Http\Controllers\Admin\AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [App\Http\Controllers\Admin\AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/toggle-status', [App\Http\Controllers\Admin\ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    
    // Brands Management
    Route::get('/brands', [App\Http\Controllers\Admin\AdminController::class, 'brands'])->name('brands.index');
    Route::get('/brands/create', [App\Http\Controllers\Admin\AdminController::class, 'createBrand'])->name('brands.create');
    Route::post('/brands', [App\Http\Controllers\Admin\AdminController::class, 'storeBrand'])->name('brands.store');
    Route::get('/brands/{brand}/edit', [App\Http\Controllers\Admin\AdminController::class, 'editBrand'])->name('brands.edit');
    Route::put('/brands/{brand}', [App\Http\Controllers\Admin\AdminController::class, 'updateBrand'])->name('brands.update');
    Route::delete('/brands/{brand}', [App\Http\Controllers\Admin\AdminController::class, 'destroyBrand'])->name('brands.destroy');
    
    // Categories Management
    Route::get('/categories', [App\Http\Controllers\Admin\AdminController::class, 'categories'])->name('categories.index');
    Route::get('/categories/create', [App\Http\Controllers\Admin\AdminController::class, 'createCategory'])->name('categories.create');
    Route::post('/categories', [App\Http\Controllers\Admin\AdminController::class, 'storeCategory'])->name('categories.store');
    Route::get('/categories/{category}/edit', [App\Http\Controllers\Admin\AdminController::class, 'editCategory'])->name('categories.edit');
    Route::put('/categories/{category}', [App\Http\Controllers\Admin\AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [App\Http\Controllers\Admin\AdminController::class, 'destroyCategory'])->name('categories.destroy');
    Route::post('/categories/bulk-delete', [App\Http\Controllers\Admin\AdminController::class, 'bulkDeleteCategories'])->name('categories.bulk-delete');
    Route::get('/csrf-token', function() {
        return response()->json(['token' => csrf_token()]);
    })->name('csrf-token');
    
    // Car Models Management
    Route::resource('/car-models', App\Http\Controllers\Admin\CarModelController::class)->names('car-models');
    
    // Car Generations Management
    Route::resource('/car-generations', App\Http\Controllers\Admin\CarGenerationController::class)->names('car-generations');

    
    // Users Management
    Route::get('/users', [App\Http\Controllers\Admin\AdminController::class, 'users'])->name('users.index');
    Route::get('/users/{user}/edit', [App\Http\Controllers\Admin\AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [App\Http\Controllers\Admin\AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [App\Http\Controllers\Admin\AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::post('/users/{user}/toggle-status', [App\Http\Controllers\Admin\AdminController::class, 'toggleUserStatus'])->name('users.toggle-status');
    
    // AJAX Routes for Admin
    Route::get('/brands/{brandId}/models', [App\Http\Controllers\Admin\ProductController::class, 'getModels'])->name('brands.models');
    Route::get('/models/{modelId}/generations', [App\Http\Controllers\Admin\ProductController::class, 'getGenerations'])->name('models.generations');
    Route::post('/products/generate-sku', [App\Http\Controllers\Admin\ProductController::class, 'generateSku'])->name('products.generate-sku');
    
    // Product Display Management
    Route::get('/products/display', [App\Http\Controllers\Admin\ProductDisplayController::class, 'index'])->name('products.display');
    Route::put('/products/{product}/display', [App\Http\Controllers\Admin\ProductDisplayController::class, 'update'])->name('products.display.update');
    Route::post('/products/display/bulk-update', [App\Http\Controllers\Admin\ProductDisplayController::class, 'bulkUpdate'])->name('products.display.bulk-update');
    
    // Import Routes
    Route::get('/import', [ImportController::class, 'index'])->name('import.index');
    Route::post('/import', [ImportController::class, 'import'])->name('import.process');
    Route::get('/import/template', [ImportController::class, 'downloadTemplate'])->name('import.template');
    
    // Orders Management
    Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('/orders/{order}/invoice', [App\Http\Controllers\Admin\OrderController::class, 'generateInvoice'])->name('orders.invoice');
    Route::get('/orders/export', [App\Http\Controllers\Admin\OrderController::class, 'export'])->name('orders.export');
    Route::delete('/orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'destroy'])->name('orders.destroy');
    
    // Customers Management
    Route::get('/customers', [App\Http\Controllers\Admin\AdminController::class, 'customers'])->name('customers.index');
    Route::get('/customers/create', [App\Http\Controllers\Admin\AdminController::class, 'createCustomer'])->name('customers.create');
    Route::post('/customers', [App\Http\Controllers\Admin\AdminController::class, 'storeCustomer'])->name('customers.store');
    Route::get('/customers/{customer}', [App\Http\Controllers\Admin\AdminController::class, 'showCustomer'])->name('customers.show');
    Route::get('/customers/{customer}/edit', [App\Http\Controllers\Admin\AdminController::class, 'editCustomer'])->name('customers.edit');
    Route::put('/customers/{customer}', [App\Http\Controllers\Admin\AdminController::class, 'updateCustomer'])->name('customers.update');
    Route::get('/customers/{customer}/orders', [App\Http\Controllers\Admin\AdminController::class, 'customerOrders'])->name('customers.orders');
    Route::post('/customers/{customer}/toggle-status', [App\Http\Controllers\Admin\AdminController::class, 'toggleCustomerStatus'])->name('customers.toggle-status');
    
    // Payment Methods Management
    Route::resource('/payment-methods', App\Http\Controllers\Admin\PaymentMethodController::class)->names('payment-methods');
    Route::post('/payment-methods/{paymentMethod}/toggle-status', [App\Http\Controllers\Admin\PaymentMethodController::class, 'toggleStatus'])->name('payment-methods.toggle-status');
    
    // Shipping Methods Management
    Route::resource('/shipping-methods', App\Http\Controllers\Admin\ShippingMethodController::class)->names('shipping-methods');
    Route::patch('/shipping-methods/{shippingMethod}/toggle-status', [App\Http\Controllers\Admin\ShippingMethodController::class, 'toggleStatus'])->name('shipping-methods.toggle-status');
    Route::post('/shipping-methods/bulk-update-status', [App\Http\Controllers\Admin\ShippingMethodController::class, 'bulkUpdateStatus'])->name('shipping-methods.bulk-update-status');
    Route::get('/shipping-methods/{shippingMethod}/calculate-cost', [App\Http\Controllers\Admin\ShippingMethodController::class, 'calculateCost'])->name('shipping-methods.calculate-cost');
    Route::get('/shipping-methods/{shippingMethod}/zones', [App\Http\Controllers\Admin\ShippingMethodController::class, 'getZones'])->name('shipping-methods.zones');
    
    // Shipping Zones Management
    Route::resource('/shipping-zones', App\Http\Controllers\Admin\ShippingZoneController::class)->names('shipping-zones');
    Route::patch('/shipping-zones/{shippingZone}/toggle-status', [App\Http\Controllers\Admin\ShippingZoneController::class, 'toggleStatus'])->name('shipping-zones.toggle-status');
    Route::post('/shipping-zones/bulk-update-status', [App\Http\Controllers\Admin\ShippingZoneController::class, 'bulkUpdateStatus'])->name('shipping-zones.bulk-update-status');
    Route::post('/shipping-zones/update-sort-order', [App\Http\Controllers\Admin\ShippingZoneController::class, 'updateSortOrder'])->name('shipping-zones.update-sort-order');
    Route::get('/shipping-zones/{shippingZone}/calculate-cost', [App\Http\Controllers\Admin\ShippingZoneController::class, 'calculateCost'])->name('shipping-zones.calculate-cost');
    Route::get('/shipping-zones/country/{country}', [App\Http\Controllers\Admin\ShippingZoneController::class, 'getZonesForCountry'])->name('shipping-zones.country');
    Route::get('/shipping-zones/detect-zone', [App\Http\Controllers\Admin\ShippingZoneController::class, 'detectZone'])->name('shipping-zones.detect');
    
    // Coupons Management
    Route::resource('/coupons', App\Http\Controllers\Admin\CouponController::class)->names('coupons');
    Route::patch('/coupons/{coupon}/toggle-status', [App\Http\Controllers\Admin\CouponController::class, 'toggleStatus'])->name('coupons.toggle-status');
    Route::post('/coupons/bulk-update-status', [App\Http\Controllers\Admin\CouponController::class, 'bulkUpdateStatus'])->name('coupons.bulk-update-status');
    Route::get('/coupons-statistics', [App\Http\Controllers\Admin\CouponController::class, 'statistics'])->name('coupons.statistics');
    Route::get('/coupons-reports', [App\Http\Controllers\Admin\CouponController::class, 'reports'])->name('coupons.reports');
    Route::get('/coupons-export', [App\Http\Controllers\Admin\CouponController::class, 'exportReport'])->name('coupons.export');
    Route::get('/coupons/generate-code', [App\Http\Controllers\Admin\CouponController::class, 'generateCode'])->name('coupons.generate-code');
    Route::post('/coupons/validate-code', [App\Http\Controllers\Admin\CouponController::class, 'validateCode'])->name('coupons.validate-code');
    
    // Pages Management
    Route::resource('/pages', App\Http\Controllers\Admin\PageController::class)->names('pages');
    Route::patch('/pages/{page}/toggle-status', [App\Http\Controllers\Admin\PageController::class, 'toggleStatus'])->name('pages.toggle-status');
    Route::post('/pages/bulk-update-status', [App\Http\Controllers\Admin\PageController::class, 'bulkUpdateStatus'])->name('pages.bulk-update-status');
    Route::post('/pages/update-sort-order', [App\Http\Controllers\Admin\PageController::class, 'updateSortOrder'])->name('pages.update-sort-order');
    Route::post('/pages/generate-slug', [App\Http\Controllers\Admin\PageController::class, 'generateSlug'])->name('pages.generate-slug');
    Route::post('/pages/preview', [App\Http\Controllers\Admin\PageController::class, 'preview'])->name('pages.preview');
    
    // FAQs Management
    Route::resource('/faqs', App\Http\Controllers\Admin\FAQController::class)->names('faqs');
    Route::patch('/faqs/{faq}/toggle-status', [App\Http\Controllers\Admin\FAQController::class, 'toggleStatus'])->name('faqs.toggle-status');
    Route::post('/faqs/bulk-update-status', [App\Http\Controllers\Admin\FAQController::class, 'bulkUpdateStatus'])->name('faqs.bulk-update-status');
    Route::post('/faqs/update-sort-order', [App\Http\Controllers\Admin\FAQController::class, 'updateSortOrder'])->name('faqs.update-sort-order');
    Route::get('/faqs/{faq}/duplicate', [App\Http\Controllers\Admin\FAQController::class, 'duplicate'])->name('faqs.duplicate');
    Route::post('/faqs/preview', [App\Http\Controllers\Admin\FAQController::class, 'preview'])->name('faqs.preview');
    
    // Settings Management
    Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    Route::get('/settings/clear-cache', [App\Http\Controllers\Admin\SettingController::class, 'clearCache'])->name('settings.clear-cache');
    
    // Color Schemes Management
    Route::resource('color-schemes', App\Http\Controllers\Admin\ColorSchemeController::class)->names('color-schemes');
    Route::post('color-schemes/{colorScheme}/set-active', [App\Http\Controllers\Admin\ColorSchemeController::class, 'setActive'])->name('color-schemes.set-active');
    Route::post('color-schemes/create-backup', [App\Http\Controllers\Admin\ColorSchemeController::class, 'createBackup'])->name('color-schemes.create-backup');
    Route::post('color-schemes/restore-backup', [App\Http\Controllers\Admin\ColorSchemeController::class, 'restoreFromBackup'])->name('color-schemes.restore-backup');
    Route::get('color-schemes/{colorScheme}/preview', [App\Http\Controllers\Admin\ColorSchemeController::class, 'preview'])->name('color-schemes.preview');
    Route::get('color-schemes/{colorScheme}/validate', [App\Http\Controllers\Admin\ColorSchemeController::class, 'validateScheme'])->name('color-schemes.validate');
    Route::post('color-schemes/generate-preview-css', [App\Http\Controllers\Admin\ColorSchemeController::class, 'generatePreviewCSS'])->name('color-schemes.generate-preview-css');
    
    // Color Backups Management
    Route::get('color-backups', [App\Http\Controllers\Admin\ColorBackupController::class, 'index'])->name('color-backups.index');
    Route::delete('color-backups/{colorBackup}', [App\Http\Controllers\Admin\ColorBackupController::class, 'destroy'])->name('color-backups.destroy');
    
    // Roles Management
    Route::middleware('permission:roles.view')->group(function () {
        Route::get('/roles', [App\Http\Controllers\Admin\RoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/{role}', [App\Http\Controllers\Admin\RoleController::class, 'show'])->name('roles.show');
    });
    Route::middleware('permission:roles.create')->group(function () {
        Route::get('/roles/create', [App\Http\Controllers\Admin\RoleController::class, 'create'])->name('roles.create');
        Route::post('/roles', [App\Http\Controllers\Admin\RoleController::class, 'store'])->name('roles.store');
    });
    Route::middleware('permission:roles.edit')->group(function () {
        Route::get('/roles/{role}/edit', [App\Http\Controllers\Admin\RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [App\Http\Controllers\Admin\RoleController::class, 'update'])->name('roles.update');
    });
    Route::middleware('permission:roles.delete')->group(function () {
        Route::delete('/roles/{role}', [App\Http\Controllers\Admin\RoleController::class, 'destroy'])->name('roles.destroy');
    });
    
    // Activity Logs Management
    Route::get('/activity-logs', [App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/activity-logs/{activityLog}', [App\Http\Controllers\Admin\ActivityLogController::class, 'show'])->name('activity-logs.show');
    Route::get('/activity-logs-data', [App\Http\Controllers\Admin\ActivityLogController::class, 'getData'])->name('activity-logs.data');
    Route::get('/activity-logs-export', [App\Http\Controllers\Admin\ActivityLogController::class, 'export'])->name('activity-logs.export');
    Route::post('/activity-logs-clean', [App\Http\Controllers\Admin\ActivityLogController::class, 'clean'])->name('activity-logs.clean');
    Route::get('/activity-logs-stats', [App\Http\Controllers\Admin\ActivityLogController::class, 'getStats'])->name('activity-logs.stats');
    
    // Sales Reports Management
    Route::prefix('reports/sales')->name('reports.sales.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\SalesReportController::class, 'index'])->name('index');
        Route::get('/daily', [App\Http\Controllers\Admin\SalesReportController::class, 'daily'])->name('daily');
        Route::get('/weekly', [App\Http\Controllers\Admin\SalesReportController::class, 'weekly'])->name('weekly');
        Route::get('/monthly', [App\Http\Controllers\Admin\SalesReportController::class, 'monthly'])->name('monthly');
        Route::get('/by-product', [App\Http\Controllers\Admin\SalesReportController::class, 'byProduct'])->name('by-product');
        Route::get('/by-category', [App\Http\Controllers\Admin\SalesReportController::class, 'byCategory'])->name('by-category');
        Route::get('/by-brand', [App\Http\Controllers\Admin\SalesReportController::class, 'byBrand'])->name('by-brand');
        Route::get('/export', [App\Http\Controllers\Admin\SalesReportController::class, 'export'])->name('export');
        Route::post('/comparison', [App\Http\Controllers\Admin\SalesReportController::class, 'comparison'])->name('comparison');
        Route::get('/data', [App\Http\Controllers\Admin\SalesReportController::class, 'getData'])->name('data');
    });
    
    // Product Reports Management
    Route::prefix('reports/products')->name('reports.products.')->group(function () {
        Route::get('/top-selling', [App\Http\Controllers\Admin\ProductReportController::class, 'topSellingProducts'])->name('top-selling');
        Route::get('/inventory', [App\Http\Controllers\Admin\ProductReportController::class, 'inventory'])->name('inventory');
        Route::get('/low-stock', [App\Http\Controllers\Admin\ProductReportController::class, 'lowStock'])->name('low-stock');
        Route::get('/export', [App\Http\Controllers\Admin\ProductReportController::class, 'export'])->name('export');
    });
    
    // Customer Reports Management
    Route::prefix('reports/customers')->name('reports.customers.')->group(function () {
        Route::get('/top-customers', [App\Http\Controllers\Admin\CustomerReportController::class, 'topCustomers'])->name('top-customers');
        Route::get('/analytics', [App\Http\Controllers\Admin\CustomerReportController::class, 'analytics'])->name('analytics');
        Route::get('/activity', [App\Http\Controllers\Admin\CustomerReportController::class, 'activity'])->name('activity');
        Route::get('/orders', [App\Http\Controllers\Admin\CustomerReportController::class, 'orders'])->name('orders');
        Route::get('/export', [App\Http\Controllers\Admin\CustomerReportController::class, 'export'])->name('export');
    });
    
    // Dashboard Routes
    Route::get('/dashboard-data', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard.data');
    Route::get('/dashboard/stats', [App\Http\Controllers\Admin\DashboardController::class, 'getStats'])->name('dashboard.stats');
    Route::get('/dashboard/monthly-sales', [App\Http\Controllers\Admin\DashboardController::class, 'getMonthlySalesData'])->name('dashboard.monthly-sales');
    Route::get('/dashboard/daily-sales', [App\Http\Controllers\Admin\DashboardController::class, 'getDailySalesData'])->name('dashboard.daily-sales');
    Route::get('/dashboard/export', [App\Http\Controllers\Admin\DashboardController::class, 'exportData'])->name('dashboard.export');
    
    // Settings Management
    Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    Route::get('/settings/clear-cache', [App\Http\Controllers\Admin\SettingController::class, 'clearCache'])->name('settings.clear-cache');
});

// Dynamic Pages (must be last to avoid conflicts with other routes)
Route::get('/{page}', [App\Http\Controllers\PageController::class, 'show'])->name('pages.show')->where('page', '[a-z0-9-]+');

// Simple API routes for search
Route::get("/api/brands/{brandId}/models", [App\Http\Controllers\Api\SimpleSearchController::class, "getModels"]);
Route::get("/api/categories", [App\Http\Controllers\Api\SimpleSearchController::class, "getCategories"]);

// AJAX routes for product updates
Route::get('/api/products/refresh', [App\Http\Controllers\ProductController::class, 'refreshData'])->name('products.refresh');
Route::get('/api/products/{id}/data', [App\Http\Controllers\ProductController::class, 'getProductData'])->name('products.data');