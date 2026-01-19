<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    protected $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * Display the homepage
     */
    public function index()
    {
        // Get cached homepage products
        $products = $this->cacheService->getHomepageProducts();
        
        // Get cached navigation data
        $navigationData = $this->cacheService->getNavigationData();

        return view('welcome', array_merge([
            'latestProducts' => $products['latest'],
            'popularProducts' => $products['popular'],
            'featuredProducts' => $products['featured'],
        ], $navigationData));
    }


}