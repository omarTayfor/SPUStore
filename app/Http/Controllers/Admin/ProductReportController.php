<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductReportController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display top selling products report
     */
    public function topSellingProducts(Request $request): View
    {
        $filters = $this->getFilters($request);
        $limit = $request->get('limit', 20);
        
        $topProducts = $this->reportService->getTopSellingProducts($limit);
        
        // Add additional product details
        foreach ($topProducts as $item) {
            if ($item->product) {
                $item->product->load(['category', 'brand']);
            }
        }
        
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        
        return view('admin.reports.products.top-selling', compact(
            'topProducts',
            'categories',
            'brands',
            'filters',
            'limit'
        ));
    }

    /**
     * Display inventory report
     */
    public function inventory(Request $request): View
    {
        $filters = $this->getFilters($request);
        $lowStockThreshold = $request->get('low_stock_threshold', 10);
        
        // Get all products with stock information
        $query = Product::with(['category', 'brand']);
        
        // Apply category filter
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        
        // Apply brand filter
        if (!empty($filters['brand_id'])) {
            $query->where('brand_id', $filters['brand_id']);
        }
        
        // Apply stock filter
        $stockFilter = $request->get('stock_filter', 'all');
        switch ($stockFilter) {
            case 'low_stock':
                $query->where('stock_quantity', '>', 0)
                      ->where('stock_quantity', '<=', $lowStockThreshold);
                break;
            case 'out_of_stock':
                $query->where('stock_quantity', '<=', 0);
                break;
            case 'in_stock':
                $query->where('stock_quantity', '>', $lowStockThreshold);
                break;
        }
        
        $products = $query->orderBy('stock_quantity', 'asc')->paginate(20);
        
        // Get summary statistics
        $totalProducts = Product::count();
        $lowStockProducts = Product::where('stock_quantity', '>', 0)
                                  ->where('stock_quantity', '<=', $lowStockThreshold)
                                  ->count();
        $outOfStockProducts = Product::where('stock_quantity', '<=', 0)->count();
        $inStockProducts = Product::where('stock_quantity', '>', $lowStockThreshold)->count();
        
        $stockSummary = [
            'total_products' => $totalProducts,
            'in_stock' => $inStockProducts,
            'low_stock' => $lowStockProducts,
            'out_of_stock' => $outOfStockProducts,
        ];
        
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        
        return view('admin.reports.products.inventory', compact(
            'products',
            'stockSummary',
            'categories',
            'brands',
            'filters',
            'lowStockThreshold',
            'stockFilter'
        ));
    }

    /**
     * Display low stock products report
     */
    public function lowStock(Request $request): View
    {
        $threshold = $request->get('threshold', 10);
        $lowStockProducts = $this->reportService->getLowStockProducts($threshold);
        $outOfStockProducts = $this->reportService->getOutOfStockProducts();
        
        return view('admin.reports.products.low-stock', compact(
            'lowStockProducts',
            'outOfStockProducts',
            'threshold'
        ));
    }

    /**
     * Export products report
     */
    public function export(Request $request)
    {
        $type = $request->get('type', 'top_selling');
        $format = $request->get('format', 'excel');
        $filters = $this->getFilters($request);
        
        $data = $this->getExportData($type, $filters, $request);
        
        if ($format === 'pdf') {
            return $this->exportToPdf($data, $type, $filters);
        }
        
        return $this->exportToExcel($data, $type, $filters);
    }

    /**
     * Get filters from request
     */
    private function getFilters(Request $request): array
    {
        return [
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'category_id' => $request->get('category_id'),
            'brand_id' => $request->get('brand_id'),
        ];
    }

    /**
     * Get export data based on type
     */
    private function getExportData(string $type, array $filters, Request $request): array
    {
        switch ($type) {
            case 'top_selling':
                $limit = $request->get('limit', 50);
                $products = $this->reportService->getTopSellingProducts($limit);
                return $products->map(function ($item) {
                    return [
                        'product_name' => $item->product->name ?? 'N/A',
                        'category' => $item->product->category->name ?? 'N/A',
                        'brand' => $item->product->brand->name ?? 'N/A',
                        'total_quantity' => $item->total_quantity,
                        'total_revenue' => $item->total_revenue,
                        'stock_quantity' => $item->product->stock_quantity ?? 0,
                    ];
                })->toArray();
                
            case 'inventory':
                $query = Product::with(['category', 'brand']);
                
                if (!empty($filters['category_id'])) {
                    $query->where('category_id', $filters['category_id']);
                }
                if (!empty($filters['brand_id'])) {
                    $query->where('brand_id', $filters['brand_id']);
                }
                
                $products = $query->get();
                return $products->map(function ($product) {
                    return [
                        'product_name' => $product->name,
                        'sku' => $product->sku,
                        'category' => $product->category->name ?? 'N/A',
                        'brand' => $product->brand->name ?? 'N/A',
                        'stock_quantity' => $product->stock_quantity,
                        'price' => $product->price,
                        'status' => $product->stock_quantity > 10 ? 'In Stock' : 
                                   ($product->stock_quantity > 0 ? 'Low Stock' : 'Out of Stock'),
                    ];
                })->toArray();
                
            case 'low_stock':
                $threshold = $request->get('threshold', 10);
                $lowStock = $this->reportService->getLowStockProducts($threshold);
                $outOfStock = $this->reportService->getOutOfStockProducts();
                
                $allProducts = $lowStock->concat($outOfStock);
                return $allProducts->map(function ($product) {
                    return [
                        'product_name' => $product->name,
                        'sku' => $product->sku,
                        'category' => $product->category->name ?? 'N/A',
                        'brand' => $product->brand->name ?? 'N/A',
                        'stock_quantity' => $product->stock_quantity,
                        'price' => $product->price,
                        'status' => $product->stock_quantity > 0 ? 'Low Stock' : 'Out of Stock',
                    ];
                })->toArray();
                
            default:
                return [];
        }
    }

    /**
     * Export to Excel (CSV format)
     */
    private function exportToExcel(array $data, string $type, array $filters)
    {
        $filename = "products_report_{$type}_" . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [];
        switch ($type) {
            case 'top_selling':
                $headers = ['اسم المنتج', 'الفئة', 'البراند', 'الكمية المباعة', 'إجمالي الإيرادات', 'المخزون الحالي'];
                break;
            case 'inventory':
                $headers = ['اسم المنتج', 'رمز المنتج', 'الفئة', 'البراند', 'الكمية', 'السعر', 'الحالة'];
                break;
            case 'low_stock':
                $headers = ['اسم المنتج', 'رمز المنتج', 'الفئة', 'البراند', 'الكمية', 'السعر', 'الحالة'];
                break;
        }
        
        $csvContent = "\xEF\xBB\xBF" . implode(',', $headers) . "\n";
        foreach ($data as $row) {
            $csvContent .= implode(',', array_map(function($field) {
                return '"' . str_replace('"', '""', $field) . '"';
            }, array_values($row))) . "\n";
        }
        
        return response($csvContent)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Export to PDF
     */
    private function exportToPdf(array $data, string $type, array $filters)
    {
        $filename = "products_report_{$type}_" . date('Y-m-d_H-i-s') . '.pdf';
        
        $pdf = Pdf::loadView('admin.reports.products.pdf', compact('data', 'type', 'filters'))
                  ->setPaper('a4', 'landscape');
        
        return $pdf->download($filename);
    }
}