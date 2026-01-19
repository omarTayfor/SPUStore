<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\User;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard
     */
    public function dashboard()
    {
        // Get basic statistics
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'total_brands' => Brand::count(),
            'total_categories' => Category::count(),
            'total_users' => User::where('role', 'customer')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'cart_items' => Cart::sum('quantity'),
        ];

        // Get recent products
        $recent_products = Product::with(['brand', 'model', 'category'])
            ->latest()
            ->limit(5)
            ->get();

        // Get popular brands (brands with most products)
        $popular_brands = Brand::withCount('products')
            ->orderBy('products_count', 'desc')
            ->limit(5)
            ->get();

        // Get monthly product additions (last 6 months)
        $monthly_products = Product::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', now()->subMonths(6))
        ->groupBy('year', 'month')
        ->orderBy('year', 'desc')
        ->orderBy('month', 'desc')
        ->get();

        return view('admin.dashboard', compact('stats', 'recent_products', 'popular_brands', 'monthly_products'));
    }

    /**
     * Display products management page
     */
    public function products(Request $request)
    {
        $query = Product::with(['brand', 'model', 'category']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by brand
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // Sort
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        
        if (in_array($sort, ['name', 'price', 'created_at', 'updated_at'])) {
            $query->orderBy($sort, $direction);
        }

        $products = $query->paginate(20)->withQueryString();

        // Get filter options
        $brands = Brand::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'brands', 'categories'));
    }

    /**
     * Show the form for creating a new product
     */
    public function createProduct()
    {
        $brands = Brand::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        
        return view('admin.products.create', compact('brands', 'categories'));
    }

    /**
     * Show the form for editing a product
     */
    public function editProduct(Product $product)
    {
        $brands = Brand::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        
        return view('admin.products.edit', compact('product', 'brands', 'categories'));
    }

    // ===== BRANDS MANAGEMENT =====

    /**
     * Display brands management page
     */
    public function brands(Request $request)
    {
        $query = Brand::withCount('products');

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $brands = $query->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.brands.index', compact('brands'));
    }

    /**
     * Show the form for creating a new brand
     */
    public function createBrand()
    {
        return view('admin.brands.create');
    }

    /**
     * Store a newly created brand
     */
    public function storeBrand(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'nullable|boolean'
        ]);

        $data = [
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'is_active' => $request->has('is_active') ? true : false
        ];

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('brands', 'public');
            $data['logo'] = $logoPath;
        }

        Brand::create($data);

        return redirect()->route('admin.brands.index')
            ->with('success', 'تم إنشاء البراند بنجاح');
    }

    /**
     * Show the form for editing a brand
     */
    public function editBrand(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    /**
     * Update the specified brand
     */
    public function updateBrand(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $brand->id,
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'nullable|boolean'
        ]);

        $data = [
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'is_active' => $request->has('is_active') ? true : false
        ];

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($brand->logo) {
                \Storage::disk('public')->delete($brand->logo);
            }
            $logoPath = $request->file('logo')->store('brands', 'public');
            $data['logo'] = $logoPath;
        }

        $brand->update($data);

        return redirect()->route('admin.brands.index')
            ->with('success', 'تم تحديث البراند بنجاح');
    }

    /**
     * Remove the specified brand
     */
    public function destroyBrand(Brand $brand)
    {
        $productCount = $brand->products()->count();
        
        if ($productCount > 0) {
            // Create or get "No Brand" default brand
            $noBrand = Brand::firstOrCreate(
                ['slug' => 'no-brand'],
                ['name' => 'بدون براند', 'slug' => 'no-brand']
            );
            
            // Reassign products to "No Brand"
            $brand->products()->update(['brand_id' => $noBrand->id]);
        }

        // Delete logo if exists
        if ($brand->logo) {
            \Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        $message = $productCount > 0 
            ? "تم حذف البراند بنجاح وتم نقل {$productCount} منتج إلى 'بدون براند'"
            : 'تم حذف البراند بنجاح';

        return redirect()->route('admin.brands.index')
            ->with('success', $message);
    }

    // ===== CATEGORIES MANAGEMENT =====

    /**
     * Display categories management page
     */
    public function categories(Request $request)
    {
        $query = Category::withCount('products');

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $categories = $query->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category
     */
    public function createCategory()
    {
        $parentCategories = Category::whereNull('parent_id')->orderBy('name')->get();
        return view('admin.categories.create', compact('parentCategories'));
    }

    /**
     * Store a newly created category
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'parent_id' => 'nullable|exists:categories,id'
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'parent_id' => $request->parent_id
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم إنشاء الفئة بنجاح');
    }

    /**
     * Show the form for editing a category
     */
    public function editCategory(Category $category)
    {
        $parentCategories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('name')
            ->get();
        
        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    /**
     * Update the specified category
     */
    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'parent_id' => 'nullable|exists:categories,id'
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'parent_id' => $request->parent_id
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم تحديث الفئة بنجاح');
    }

    /**
     * Remove the specified category
     */
    public function destroyCategory(Category $category)
    {
        // Prevent deleting the "Uncategorized" category if it's the only category left
        if ($category->slug === 'uncategorized' && Category::count() <= 1) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'لا يمكن حذف فئة "غير مصنف" إذا كانت الفئة الوحيدة المتبقية');
        }

        $productCount = $category->products()->count();
        $subcategoryCount = $category->children()->count();
        $messages = [];

        // Handle products - move them to "Uncategorized" category
        if ($productCount > 0) {
            if ($category->slug === 'uncategorized') {
                // If deleting uncategorized, move products to first available category or create a new one
                $alternativeCategory = Category::where('slug', '!=', 'uncategorized')->first();
                
                if (!$alternativeCategory) {
                    $alternativeCategory = Category::create([
                        'name' => 'فئة عامة',
                        'slug' => 'general',
                        'is_active' => true,
                        'parent_id' => null
                    ]);
                }
                
                $category->products()->update(['category_id' => $alternativeCategory->id]);
                $messages[] = "تم نقل {$productCount} منتج إلى فئة '{$alternativeCategory->name}'";
            } else {
                // Create or get "Uncategorized" default category
                $uncategorized = Category::firstOrCreate(
                    ['slug' => 'uncategorized'],
                    [
                        'name' => 'غير مصنف',
                        'slug' => 'uncategorized',
                        'is_active' => true,
                        'parent_id' => null
                    ]
                );
                
                // Move products to uncategorized
                $category->products()->update(['category_id' => $uncategorized->id]);
                $messages[] = "تم نقل {$productCount} منتج إلى فئة 'غير مصنف'";
            }
        }

        // Handle subcategories - move them to parent category or make them root categories
        if ($subcategoryCount > 0) {
            if ($category->parent_id) {
                // Move subcategories to the parent category
                $category->children()->update(['parent_id' => $category->parent_id]);
                $messages[] = "تم نقل {$subcategoryCount} فئة فرعية إلى الفئة الأب";
            } else {
                // Make subcategories root categories
                $category->children()->update(['parent_id' => null]);
                $messages[] = "تم تحويل {$subcategoryCount} فئة فرعية إلى فئات رئيسية";
            }
        }

        // Delete the category
        $category->delete();

        $successMessage = 'تم حذف الفئة بنجاح';
        if (!empty($messages)) {
            $successMessage .= '. ' . implode('. ', $messages);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', $successMessage);
    }

    /**
     * Bulk delete categories
     */
    public function bulkDeleteCategories(Request $request)
    {
        $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id'
        ]);

        $categoryIds = $request->category_ids;
        $categories = Category::whereIn('id', $categoryIds)->get();
        
        $totalDeleted = 0;
        $totalProductsMoved = 0;
        $totalSubcategoriesMoved = 0;
        $errors = [];

        foreach ($categories as $category) {
            try {
                // Prevent deleting the "Uncategorized" category if it's the only category left
                if ($category->slug === 'uncategorized' && Category::count() <= count($categoryIds)) {
                    $errors[] = "تم تخطي فئة '{$category->name}' - لا يمكن حذف فئة 'غير مصنف' إذا كانت الفئة الوحيدة المتبقية";
                    continue;
                }

                $productCount = $category->products()->count();
                $subcategoryCount = $category->children()->count();

                // Handle products
                if ($productCount > 0) {
                    if ($category->slug === 'uncategorized') {
                        $alternativeCategory = Category::where('slug', '!=', 'uncategorized')
                            ->whereNotIn('id', $categoryIds)
                            ->first();
                        
                        if (!$alternativeCategory) {
                            $alternativeCategory = Category::create([
                                'name' => 'فئة عامة',
                                'slug' => 'general',
                                'is_active' => true,
                                'parent_id' => null
                            ]);
                        }
                        
                        $category->products()->update(['category_id' => $alternativeCategory->id]);
                    } else {
                        $uncategorized = Category::firstOrCreate(
                            ['slug' => 'uncategorized'],
                            [
                                'name' => 'غير مصنف',
                                'slug' => 'uncategorized',
                                'is_active' => true,
                                'parent_id' => null
                            ]
                        );
                        
                        $category->products()->update(['category_id' => $uncategorized->id]);
                    }
                    $totalProductsMoved += $productCount;
                }

                // Handle subcategories
                if ($subcategoryCount > 0) {
                    if ($category->parent_id) {
                        $category->children()->update(['parent_id' => $category->parent_id]);
                    } else {
                        $category->children()->update(['parent_id' => null]);
                    }
                    $totalSubcategoriesMoved += $subcategoryCount;
                }

                $category->delete();
                $totalDeleted++;

            } catch (\Exception $e) {
                $errors[] = "خطأ في حذف فئة '{$category->name}': " . $e->getMessage();
            }
        }

        $messages = [];
        if ($totalDeleted > 0) {
            $messages[] = "تم حذف {$totalDeleted} فئة بنجاح";
        }
        if ($totalProductsMoved > 0) {
            $messages[] = "تم نقل {$totalProductsMoved} منتج";
        }
        if ($totalSubcategoriesMoved > 0) {
            $messages[] = "تم نقل {$totalSubcategoriesMoved} فئة فرعية";
        }

        $successMessage = implode('. ', $messages);
        
        if (!empty($errors)) {
            $errorMessage = implode('. ', $errors);
            if ($successMessage) {
                return redirect()->route('admin.categories.index')
                    ->with('success', $successMessage)
                    ->with('warning', $errorMessage);
            } else {
                return redirect()->route('admin.categories.index')
                    ->with('error', $errorMessage);
            }
        }

        return redirect()->route('admin.categories.index')
            ->with('success', $successMessage ?: 'تمت العملية بنجاح');
    }

    // ===== CAR MODELS MANAGEMENT =====

    /**
     * Display car models management page
     */
    public function models(Request $request)
    {
        $query = \App\Models\CarModel::with('brand')->withCount('products');

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        $models = $query->orderBy('name')->paginate(20)->withQueryString();
        $brands = Brand::orderBy('name')->get();

        return view('admin.models.index', compact('models', 'brands'));
    }

    /**
     * Show the form for creating a new car model
     */
    public function createModel()
    {
        $brands = Brand::orderBy('name')->get();
        return view('admin.models.create', compact('brands'));
    }

    /**
     * Store a newly created car model
     */
    public function storeModel(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand_id' => 'required|exists:brands,id'
        ]);

        \App\Models\CarModel::create([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'brand_id' => $request->brand_id
        ]);

        return redirect()->route('admin.models.index')
            ->with('success', 'تم إنشاء الموديل بنجاح');
    }

    /**
     * Show the form for editing a car model
     */
    public function editModel(\App\Models\CarModel $model)
    {
        $brands = Brand::orderBy('name')->get();
        return view('admin.models.edit', compact('model', 'brands'));
    }

    /**
     * Update the specified car model
     */
    public function updateModel(Request $request, \App\Models\CarModel $model)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand_id' => 'required|exists:brands,id'
        ]);

        $model->update([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'brand_id' => $request->brand_id
        ]);

        return redirect()->route('admin.models.index')
            ->with('success', 'تم تحديث الموديل بنجاح');
    }

    /**
     * Remove the specified car model
     */
    public function destroyModel(\App\Models\CarModel $model)
    {
        // Check if model has products
        if ($model->products()->count() > 0) {
            return redirect()->route('admin.models.index')
                ->with('error', 'لا يمكن حذف الموديل لأنه يحتوي على منتجات');
        }

        $model->delete();

        return redirect()->route('admin.models.index')
            ->with('success', 'تم حذف الموديل بنجاح');
    }

    // ===== USERS MANAGEMENT =====

    /**
     * Display users management page
     */
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for editing a user
     */
    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user
     */
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:customer,admin',
            'is_active' => 'boolean'
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'is_active' => $request->boolean('is_active', true)
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'تم تحديث المستخدم بنجاح');
    }

    /**
     * Remove the specified user
     */
    public function destroyUser(User $user)
    {
        // Prevent deleting the current admin user
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'لا يمكنك حذف حسابك الخاص');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'تم حذف المستخدم بنجاح');
    }

    /**
     * Toggle user status
     */
    public function toggleUserStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'تم تفعيل' : 'تم تعطيل';
        
        return redirect()->route('admin.users.index')
            ->with('success', "$status المستخدم بنجاح");
    }

    // ===== CUSTOMERS MANAGEMENT =====

    /**
     * Display customers management page
     */
    public function customers(Request $request)
    {
        $query = User::where('role', 'customer')
            ->withCount(['orders' => function($q) {
                $q->whereNotNull('id');
            }])
            ->withSum(['orders' => function($q) {
                $q->where('status', '!=', 'cancelled');
            }], 'total_amount');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by city
        if ($request->filled('city')) {
            $query->where('city', 'like', "%{$request->city}%");
        }

        // Filter by account status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true)->where('is_blocked', false);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false)->where('is_blocked', false);
            } elseif ($request->status === 'blocked') {
                $query->where('is_blocked', true);
            }
        }

        // Sort
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        
        if (in_array($sort, ['name', 'email', 'created_at', 'orders_count'])) {
            if ($sort === 'orders_count') {
                $query->orderBy('orders_count', $direction);
            } else {
                $query->orderBy($sort, $direction);
            }
        }

        $customers = $query->paginate(20)->withQueryString();

        // Get unique cities for filter
        $cities = User::where('role', 'customer')
            ->whereNotNull('city')
            ->distinct()
            ->pluck('city')
            ->filter()
            ->sort()
            ->values();

        return view('admin.customers.index', compact('customers', 'cities'));
    }

    /**
     * Show the form for creating a new customer
     */
    public function createCustomer()
    {
        return view('admin.customers.create');
    }

    /**
     * Store a newly created customer
     */
    public function storeCustomer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'is_active' => 'boolean'
        ]);

        $customer = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'city' => $request->city,
            'address' => $request->address,
            'role' => 'customer',
            'is_active' => $request->has('is_active') ? true : false,
            'email_verified_at' => now()
        ]);

        // Log activity
        \App\Models\ActivityLog::log(
            "إنشاء عميل جديد: {$customer->name}",
            $customer,
            ['customer_email' => $customer->email]
        );

        return redirect()->route('admin.customers.index')
                        ->with('success', 'تم إنشاء العميل بنجاح');
    }

    /**
     * Show customer details
     */
    public function showCustomer(User $customer)
    {
        if ($customer->role !== 'customer') {
            abort(404);
        }

        // Load customer with orders and order items
        $customer->load(['orders' => function($query) {
            $query->with(['items.product', 'shippingMethod'])
                  ->orderBy('created_at', 'desc');
        }]);

        // Calculate customer statistics
        $stats = [
            'total_orders' => $customer->orders->count(),
            'completed_orders' => $customer->orders->where('status', 'delivered')->count(),
            'cancelled_orders' => $customer->orders->where('status', 'cancelled')->count(),
            'total_spent' => $customer->orders->where('status', '!=', 'cancelled')->sum('total_amount'),
            'average_order_value' => $customer->orders->where('status', '!=', 'cancelled')->avg('total_amount') ?? 0,
            'last_order_date' => $customer->orders->first()?->created_at,
        ];

        return view('admin.customers.show', compact('customer', 'stats'));
    }

    /**
     * Show the form for editing customer
     */
    public function editCustomer(User $customer)
    {
        if ($customer->role !== 'customer') {
            abort(404);
        }

        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Update customer information
     */
    public function updateCustomer(Request $request, User $customer)
    {
        if ($customer->role !== 'customer') {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
        ]);

        $customer->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'city' => $request->city,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.customers.show', $customer)
            ->with('success', 'تم تحديث بيانات العميل بنجاح');
    }

    /**
     * Get customer orders for AJAX
     */
    public function customerOrders(User $customer)
    {
        if ($customer->role !== 'customer') {
            abort(404);
        }

        $orders = $customer->orders()
            ->with(['items.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'orders' => $orders->items(),
            'pagination' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'total' => $orders->total(),
            ]
        ]);
    }

    /**
     * Toggle customer block status
     */
    public function toggleCustomerStatus(User $customer)
    {
        if ($customer->role !== 'customer') {
            abort(404);
        }

        if ($customer->is_blocked) {
            $customer->unblock();
            $message = 'تم إلغاء حظر العميل بنجاح';
            $type = 'success';
        } else {
            $customer->block('تم الحظر من قبل المدير');
            $message = 'تم حظر العميل بنجاح';
            $type = 'warning';
        }

        return redirect()->route('admin.customers.show', $customer)
            ->with($type, $message);
    }
}