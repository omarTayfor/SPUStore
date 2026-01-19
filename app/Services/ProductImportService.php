<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\CarModel;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductImportService
{
    /**
     * Import products from CSV data
     */
    public function importFromCSV(array $csvData): array
    {
        $results = [
            'success' => 0,
            'errors' => 0,
            'messages' => []
        ];

        DB::beginTransaction();
        
        try {
            foreach ($csvData as $index => $row) {
                $rowNumber = $index + 2; // +2 because array is 0-indexed and CSV has header
                
                try {
                    $validationResult = $this->validateCSVRow($row);
                    
                    if (!$validationResult['valid']) {
                        $results['errors']++;
                        $results['messages'][] = "Row {$rowNumber}: " . implode(', ', $validationResult['errors']);
                        continue;
                    }

                    $product = $this->createProductFromCSVRow($row);
                    
                    if ($product) {
                        $results['success']++;
                        $results['messages'][] = "Row {$rowNumber}: Product '{$product->name}' created successfully";
                    }
                    
                } catch (\Exception $e) {
                    $results['errors']++;
                    $results['messages'][] = "Row {$rowNumber}: Error - " . $e->getMessage();
                    Log::error("CSV Import Error on row {$rowNumber}: " . $e->getMessage());
                }
            }
            
            DB::commit();
            
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }

        return $results;
    }

    /**
     * Validate CSV row data
     */
    private function validateCSVRow(array $row): array
    {
        $errors = [];
        
        // Check required fields - يمكن استخدام name مباشرة أو brand+model+part_name
        if (empty($row['name'] ?? '') && (empty($row['brand'] ?? '') || empty($row['model'] ?? '') || empty($row['part_name'] ?? ''))) {
            if (empty($row['brand'] ?? '')) {
                $errors[] = 'Brand is required (or provide name directly)';
            }
            if (empty($row['model'] ?? '')) {
                $errors[] = 'Model is required (or provide name directly)';
            }
            if (empty($row['part_name'] ?? '')) {
                $errors[] = 'Part name is required (or provide name directly)';
            }
        }
        
        if (empty($row['category'] ?? '')) {
            $errors[] = 'Category is required';
        }
        
        if (empty($row['price'] ?? '')) {
            $errors[] = 'Price is required';
        } elseif (!is_numeric($row['price']) || $row['price'] < 0) {
            $errors[] = 'Price must be a valid positive number';
        }

        // Validate production years format if provided (should be like "2013-2019" or "2015")
        if (!empty($row['production_years'])) {
            if (!preg_match('/^\d{4}(-\d{4})?$/', $row['production_years'])) {
                $errors[] = 'Production years must be in format YYYY or YYYY-YYYY';
            }
        }

        // Validate numeric fields
        if (!empty($row['sale_price']) && (!is_numeric($row['sale_price']) || $row['sale_price'] < 0)) {
            $errors[] = 'Sale price must be a valid positive number';
        }

        if (!empty($row['cost_price']) && (!is_numeric($row['cost_price']) || $row['cost_price'] < 0)) {
            $errors[] = 'Cost price must be a valid positive number';
        }

        if (!empty($row['stock_quantity']) && (!is_numeric($row['stock_quantity']) || $row['stock_quantity'] < 0)) {
            $errors[] = 'Stock quantity must be a valid positive number';
        }

        if (!empty($row['min_stock_level']) && (!is_numeric($row['min_stock_level']) || $row['min_stock_level'] < 0)) {
            $errors[] = 'Min stock level must be a valid positive number';
        }

        if (!empty($row['display_order']) && (!is_numeric($row['display_order']) || $row['display_order'] < 0)) {
            $errors[] = 'Display order must be a valid positive number';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }

    /**
     * Create product from CSV row
     */
    private function createProductFromCSVRow(array $row): ?Product
    {
        // Get or create brand if provided
        $brand = null;
        if (!empty($row['brand'])) {
            $brand = Brand::firstOrCreate(
                ['name' => trim($row['brand'])],
                ['slug' => Str::slug($row['brand'])]
            );
        } elseif (!empty($row['brand_id'])) {
            $brand = Brand::find($row['brand_id']);
        }

        // Get or create car model if provided
        $carModel = null;
        if (!empty($row['model']) && $brand) {
            $carModel = CarModel::firstOrCreate(
                [
                    'name' => trim($row['model']),
                    'brand_id' => $brand->id
                ],
                ['slug' => Str::slug($row['model'])]
            );
        } elseif (!empty($row['model_id'])) {
            $carModel = CarModel::find($row['model_id']);
        }

        // Get generation if provided (by ID or by years)
        $generation = null;
        if (!empty($row['generation_id'])) {
            $generation = \App\Models\CarGeneration::find($row['generation_id']);
        } elseif (!empty($row['generation_years']) && $carModel) {
            // Try to find generation by years and model
            $generation = \App\Models\CarGeneration::where('model_id', $carModel->id)
                ->where('generation_years', trim($row['generation_years']))
                ->first();
        }

        // Get or create category
        $category = null;
        if (!empty($row['category'])) {
            $category = Category::firstOrCreate(
                ['name' => trim($row['category'])],
                ['slug' => Str::slug($row['category'])]
            );
        } elseif (!empty($row['category_id'])) {
            $category = Category::find($row['category_id']);
        }

        if (!$category) {
            throw new \Exception('Category is required');
        }

        // Generate product name and SKU
        $productName = !empty($row['name']) ? trim($row['name']) : $this->generateProductName($row);
        $sku = !empty($row['sku']) ? trim($row['sku']) : $this->generateSKU($row);

        // Ensure SKU is unique
        $skuBase = $sku;
        $counter = 1;
        while (Product::where('sku', $sku)->where('id', '!=', $row['id'] ?? 0)->exists()) {
            $sku = $skuBase . '-' . $counter;
            $counter++;
        }

        // Prepare product data
        $productData = [
            'name' => $productName,
            'name_ar' => !empty($row['name_ar']) ? trim($row['name_ar']) : null,
            'description' => !empty($row['description']) ? trim($row['description']) : null,
            'description_ar' => !empty($row['description_ar']) ? trim($row['description_ar']) : null,
            'sku' => $sku,
            'price' => floatval($row['price'] ?? 0),
            'sale_price' => !empty($row['sale_price']) ? floatval($row['sale_price']) : null,
            'cost_price' => !empty($row['cost_price']) ? floatval($row['cost_price']) : null,
            'brand_id' => $brand?->id,
            'model_id' => $carModel?->id,
            'generation_id' => $generation?->id,
            'category_id' => $category->id,
            'production_years' => !empty($row['production_years']) ? trim($row['production_years']) : null,
            'stock_quantity' => intval($row['stock_quantity'] ?? 0),
            'min_stock_level' => !empty($row['min_stock_level']) ? intval($row['min_stock_level']) : 5,
            'display_order' => !empty($row['display_order']) ? intval($row['display_order']) : 0,
            'is_active' => $this->parseBoolean($row['is_active'] ?? true),
            'show_in_homepage' => $this->parseBoolean($row['show_in_homepage'] ?? true),
            'show_in_category' => $this->parseBoolean($row['show_in_category'] ?? true),
            'show_in_search' => $this->parseBoolean($row['show_in_search'] ?? true),
            'is_featured' => $this->parseBoolean($row['is_featured'] ?? false),
            'is_bestseller' => $this->parseBoolean($row['is_bestseller'] ?? false),
            'is_new_arrival' => $this->parseBoolean($row['is_new_arrival'] ?? false),
        ];

        // Check if product with this SKU already exists
        $existingProduct = Product::where('sku', $sku)->first();
        if ($existingProduct) {
            // Update existing product
            $existingProduct->update($productData);
            return $existingProduct;
        }

        // Create new product
        $product = Product::create($productData);

        return $product;
    }

    /**
     * Parse boolean value from various formats
     */
    private function parseBoolean($value): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        
        if (is_numeric($value)) {
            return (bool) $value;
        }
        
        $value = strtolower(trim($value));
        return in_array($value, ['1', 'true', 'yes', 'نعم', 'y', 'on']);
    }

    /**
     * Generate product name from CSV data
     * Format: Ford Taurus 2013-2019 Engine
     */
    public function generateProductName(array $data): string
    {
        $parts = [];
        
        // Brand
        if (!empty($data['brand'])) {
            $parts[] = trim($data['brand']);
        }
        
        // Model
        if (!empty($data['model'])) {
            $parts[] = trim($data['model']);
        }
        
        // Production years
        if (!empty($data['production_years'])) {
            $parts[] = trim($data['production_years']);
        }
        
        // Part name
        if (!empty($data['part_name'])) {
            $parts[] = trim($data['part_name']);
        }

        $name = implode(' ', array_filter($parts));
        
        // If no name could be generated, use a default
        if (empty($name)) {
            $name = 'Product ' . time();
        }

        return $name;
    }

    /**
     * Generate SKU from CSV data
     * Format: FT1319E (Ford Taurus 13-19 Engine)
     */
    public function generateSKU(array $data): string
    {
        $sku = '';
        
        // Brand initials (first letter of each word)
        if (!empty($data['brand'])) {
            $brandWords = explode(' ', trim($data['brand']));
            foreach ($brandWords as $word) {
                if (!empty($word)) {
                    $sku .= strtoupper(substr($word, 0, 1));
                }
            }
        }
        
        // Model initials (first letter of each word)
        if (!empty($data['model'])) {
            $modelWords = explode(' ', trim($data['model']));
            foreach ($modelWords as $word) {
                if (!empty($word)) {
                    $sku .= strtoupper(substr($word, 0, 1));
                }
            }
        }
        
        // Production years (last 2 digits of each year)
        if (!empty($data['production_years'])) {
            $years = trim($data['production_years']);
            if (strpos($years, '-') !== false) {
                $yearParts = explode('-', $years);
                if (count($yearParts) >= 2) {
                    $sku .= substr(trim($yearParts[0]), -2) . substr(trim($yearParts[1]), -2);
                }
            } else {
                $sku .= substr($years, -2);
            }
        }
        
        // Part name initials
        if (!empty($data['part_name'])) {
            $partWords = explode(' ', trim($data['part_name']));
            foreach ($partWords as $word) {
                if (!empty($word)) {
                    $sku .= strtoupper(substr($word, 0, 1));
                }
            }
        }

        // If SKU is empty, generate a random one
        if (empty($sku)) {
            $sku = 'PRD' . strtoupper(substr(md5(time() . rand()), 0, 8));
        }

        return $sku;
    }
}