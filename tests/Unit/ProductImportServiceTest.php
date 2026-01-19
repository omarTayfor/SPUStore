<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\ProductImportService;
use App\Models\Product;
use App\Models\Brand;
use App\Models\CarModel;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductImportServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $importService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->importService = new ProductImportService();
    }

    /** @test */
    public function it_generates_correct_product_name()
    {
        $data = [
            'brand' => 'Ford',
            'model' => 'Taurus',
            'production_years' => '2013-2019',
            'part_name' => 'Engine'
        ];

        $productName = $this->importService->generateProductName($data);
        
        $this->assertEquals('Ford Taurus 2013-2019 Engine', $productName);
    }

    /** @test */
    public function it_generates_correct_sku()
    {
        $data = [
            'brand' => 'Ford',
            'model' => 'Taurus',
            'production_years' => '2013-2019',
            'part_name' => 'Engine'
        ];

        $sku = $this->importService->generateSKU($data);
        
        $this->assertEquals('FT1319E', $sku);
    }

    /** @test */
    public function it_generates_sku_for_single_year()
    {
        $data = [
            'brand' => 'Toyota',
            'model' => 'Camry',
            'production_years' => '2015',
            'part_name' => 'Brake Pad'
        ];

        $sku = $this->importService->generateSKU($data);
        
        $this->assertEquals('TC15BP', $sku);
    }

    /** @test */
    public function it_handles_multi_word_brand_and_model()
    {
        $data = [
            'brand' => 'Land Rover',
            'model' => 'Range Rover',
            'production_years' => '2010-2015',
            'part_name' => 'Air Filter'
        ];

        $sku = $this->importService->generateSKU($data);
        
        $this->assertEquals('LRRR1015AF', $sku);
    }

    /** @test */
    public function it_imports_csv_data_successfully()
    {
        $csvData = [
            [
                'brand' => 'Ford',
                'model' => 'Taurus',
                'production_years' => '2013-2019',
                'part_name' => 'Engine',
                'category' => 'Engine Parts',
                'price' => '1500.00',
                'description' => 'Used engine in good condition',
                'stock_quantity' => '1'
            ]
        ];

        $results = $this->importService->importFromCSV($csvData);

        $this->assertEquals(1, $results['success']);
        $this->assertEquals(0, $results['errors']);
        
        // Check if product was created
        $product = Product::where('sku', 'FT1319E')->first();
        $this->assertNotNull($product);
        $this->assertEquals('Ford Taurus 2013-2019 Engine', $product->name);
        $this->assertEquals(1500.00, $product->price);
        
        // Check if related models were created
        $brand = Brand::where('name', 'Ford')->first();
        $this->assertNotNull($brand);
        
        $model = CarModel::where('name', 'Taurus')->first();
        $this->assertNotNull($model);
        $this->assertEquals($brand->id, $model->brand_id);
        
        $category = Category::where('name', 'Engine Parts')->first();
        $this->assertNotNull($category);
    }

    /** @test */
    public function it_validates_required_fields()
    {
        $csvData = [
            [
                'brand' => '',
                'model' => 'Taurus',
                'production_years' => '2013-2019',
                'part_name' => 'Engine',
                'category' => 'Engine Parts'
            ]
        ];

        $results = $this->importService->importFromCSV($csvData);

        $this->assertEquals(0, $results['success']);
        $this->assertEquals(1, $results['errors']);
        $this->assertStringContainsString('Brand is required', $results['messages'][0]);
    }

    /** @test */
    public function it_validates_production_years_format()
    {
        $csvData = [
            [
                'brand' => 'Ford',
                'model' => 'Taurus',
                'production_years' => 'invalid-year',
                'part_name' => 'Engine',
                'category' => 'Engine Parts'
            ]
        ];

        $results = $this->importService->importFromCSV($csvData);

        $this->assertEquals(0, $results['success']);
        $this->assertEquals(1, $results['errors']);
        $this->assertStringContainsString('Production years must be in format YYYY or YYYY-YYYY', $results['messages'][0]);
    }

    /** @test */
    public function it_updates_existing_product_with_same_sku()
    {
        // Create initial product
        $brand = Brand::create(['name' => 'Ford', 'slug' => 'ford']);
        $model = CarModel::create(['name' => 'Taurus', 'slug' => 'taurus', 'brand_id' => $brand->id]);
        $category = Category::create(['name' => 'Engine Parts', 'slug' => 'engine-parts']);
        
        $existingProduct = Product::create([
            'name' => 'Old Product Name',
            'sku' => 'FT1319E35C',
            'brand_id' => $brand->id,
            'model_id' => $model->id,
            'category_id' => $category->id,
            'production_years' => '2013-2019',
            'price' => 1000.00,
            'stock_quantity' => 1,
            'is_active' => true
        ]);

        // Import CSV with same SKU
        $csvData = [
            [
                'brand' => 'Ford',
                'model' => 'Taurus',
                'production_years' => '2013-2019',
                'part_name' => 'Engine',
                'category' => 'Engine Parts',
                'engine_size' => '3.5',
                'engine_code' => 'Cyclone',
                'price' => '1500.00',
                'description' => 'Updated description',
                'stock_quantity' => '2'
            ]
        ];

        $results = $this->importService->importFromCSV($csvData);

        $this->assertEquals(1, $results['success']);
        $this->assertEquals(0, $results['errors']);
        
        // Check if product was updated
        $updatedProduct = Product::where('sku', 'FT1319E35C')->first();
        $this->assertEquals('Ford Taurus 2013-2019 Engine 3.5 Cyclone', $updatedProduct->name);
        $this->assertEquals(1500.00, $updatedProduct->price);
        $this->assertEquals('Updated description', $updatedProduct->description);
        $this->assertEquals(2, $updatedProduct->stock_quantity);
    }
}