<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ProductImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    protected $importService;

    public function __construct(ProductImportService $importService)
    {
        $this->importService = $importService;
    }

    /**
     * Show the import form
     */
    public function index()
    {
        return view('admin.import.index');
    }

    /**
     * Handle CSV/Excel file upload and import
     */
    public function import(Request $request)
    {
        // Validate the uploaded file
        $validator = Validator::make($request->all(), [
            'import_file' => 'required|file|mimes:csv,txt,xlsx,xls|max:20480', // Max 20MB
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $file = $request->file('import_file');
            $extension = $file->getClientOriginalExtension();
            
            // Store the file temporarily
            $path = $file->store('temp', 'local');
            $fullPath = Storage::path($path);

            // Read and parse file based on extension
            if (in_array(strtolower($extension), ['xlsx', 'xls'])) {
                $csvData = $this->parseExcel($fullPath);
            } else {
                $csvData = $this->parseCSV($fullPath);
            }
            
            if (empty($csvData)) {
                Storage::delete($path);
                return back()->with('error', 'الملف فارغ أو غير صالح.');
            }

            // Import products
            $results = $this->importService->importFromCSV($csvData);

            // Clean up temporary file
            Storage::delete($path);

            // Return results
            if ($results['success'] > 0) {
                $message = "تم الاستيراد بنجاح! تم استيراد {$results['success']} منتج بنجاح.";
                if ($results['errors'] > 0) {
                    $message .= " {$results['errors']} صفوف بها أخطاء.";
                }
                
                return back()->with('success', $message)
                           ->with('import_details', $results['messages']);
            } else {
                return back()->with('error', 'لم يتم استيراد أي منتجات. يرجى التحقق من ملفك.')
                           ->with('import_details', $results['messages']);
            }

        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء الاستيراد: ' . $e->getMessage());
        }
    }

    /**
     * Parse CSV file and return data array
     */
    private function parseCSV(string $filePath): array
    {
        $csvData = [];
        
        if (($handle = fopen($filePath, 'r')) !== false) {
            // Read header row
            $header = fgetcsv($handle);
            
            if (!$header) {
                fclose($handle);
                return [];
            }

            // Clean header names
            $header = array_map('trim', $header);
            $header = array_map('strtolower', $header);

            // Read data rows
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) === count($header)) {
                    $csvData[] = array_combine($header, $row);
                }
            }
            
            fclose($handle);
        }

        return $csvData;
    }

    /**
     * Parse Excel file and return data array
     */
    private function parseExcel(string $filePath): array
    {
        try {
            $data = Excel::toArray([], $filePath);
            
            if (empty($data) || empty($data[0])) {
                return [];
            }

            $rows = $data[0];
            
            if (count($rows) < 2) {
                return [];
            }

            // First row is header
            $header = array_map('trim', array_map('strtolower', $rows[0]));
            
            // Convert remaining rows to associative arrays
            $csvData = [];
            for ($i = 1; $i < count($rows); $i++) {
                $row = $rows[$i];
                if (count($row) === count($header)) {
                    $csvData[] = array_combine($header, array_map('trim', $row));
                }
            }

            return $csvData;
        } catch (\Exception $e) {
            \Log::error('Excel parsing error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Download sample CSV template
     */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="product_import_template.csv"',
        ];

        // Header row with all available fields
        $sampleData = [
            [
                'name', 'name_ar', 'sku', 'description', 'description_ar',
                'brand', 'model', 'generation_years', 'category',
                'price', 'sale_price', 'cost_price',
                'stock_quantity', 'min_stock_level',
                'is_active', 'show_in_homepage', 'show_in_category', 'show_in_search',
                'is_featured', 'is_bestseller', 'is_new_arrival', 'display_order'
            ],
            [
                'Ford Taurus 2013-2019 Engine',
                'محرك فورد تورس 2013-2019',
                'FT1319E',
                'Used engine in good condition',
                'محرك مستعمل بحالة جيدة',
                'Ford', 'Taurus', '2013-2019', 'Engine Parts',
                '1500.00', '1350.00', '1200.00',
                '3', '5',
                '1', '1', '1', '1',
                '0', '0', '1', '0'
            ],
            [
                'Toyota Camry 2015-2020 Brake Pad',
                'فحمات فرامل تويوتا كامري 2015-2020',
                'TC1520BP',
                'Front brake pads set',
                'مجموعة فحمات فرامل أمامية',
                'Toyota', 'Camry', '2015-2020', 'Brake System',
                '85.00', '75.00', '60.00',
                '10', '5',
                '1', '1', '1', '1',
                '1', '0', '0', '1'
            ],
            [
                'Honda Civic 2016 Headlight',
                'كشاف هوندا سيفيك 2016',
                'HC16H',
                'Right side headlight assembly',
                'مجموعة كشاف الجهة اليمنى',
                'Honda', 'Civic', '2016', 'Lighting',
                '120.00', '', '90.00',
                '2', '3',
                '1', '1', '1', '1',
                '0', '0', '0', '2'
            ]
        ];

        $callback = function() use ($sampleData) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            foreach ($sampleData as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}