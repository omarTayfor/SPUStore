<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Brand;
use App\Models\CarModel;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing brands, models, and categories
        $brands = Brand::with('models')->get();
        $categories = Category::whereNull('parent_id')->get();
        
        if ($brands->isEmpty()) {
            $this->command->warn('No brands found. Please run BrandSeeder first.');
            return;
        }

        if ($categories->isEmpty()) {
            $this->command->warn('No categories found. Please run CategorySeeder first.');
            return;
        }

        // Comprehensive sample products data
        $products = [
            // Ford Products - More variety for Ford section
            [
                'name' => 'Ford Taurus Engine Block 3.5L V6',
                'description' => 'Used engine block for Ford Taurus 2013-2019, 3.5L V6 Cyclone engine, excellent condition with low mileage',
                'brand' => 'Ford',
                'model' => 'Taurus',
                'category' => 'Engine Parts',
                'price' => 2500.00,
                'production_years' => '2013-2019',
                'stock_quantity' => 5
            ],
            [
                'name' => 'Ford Focus Automatic Transmission',
                'description' => 'PowerShift automatic transmission for Ford Focus 2015-2018, fully tested and serviced',
                'brand' => 'Ford',
                'model' => 'Focus',
                'category' => 'Transmission',
                'price' => 1800.00,
                'production_years' => '2015-2018',
                'stock_quantity' => 3
            ],
            [
                'name' => 'Ford Mustang Brembo Brake System',
                'description' => 'Complete Brembo brake system for Ford Mustang GT 2016-2020, includes calipers and rotors',
                'brand' => 'Ford',
                'model' => 'Mustang',
                'category' => 'Brakes',
                'price' => 1200.00,
                'production_years' => '2016-2020',
                'stock_quantity' => 8
            ],
            [
                'name' => 'Ford Explorer Exhaust System',
                'description' => 'Complete exhaust system for Ford Explorer 2015-2019, includes catalytic converter',
                'brand' => 'Ford',
                'model' => 'Explorer',
                'category' => 'Exhaust',
                'price' => 650.00,
                'production_years' => '2015-2019',
                'stock_quantity' => 7
            ],
            [
                'name' => 'Ford F-150 Tailgate Assembly',
                'description' => 'Complete rear tailgate assembly for Ford F-150 2018-2021, includes handle and lock mechanism',
                'brand' => 'Ford',
                'model' => 'F-150',
                'category' => 'Body Parts',
                'price' => 1100.00,
                'production_years' => '2018-2021',
                'stock_quantity' => 2
            ],
            [
                'name' => 'Ford Escape Headlight Assembly',
                'description' => 'LED headlight assembly for Ford Escape 2017-2020, driver side, excellent condition',
                'brand' => 'Ford',
                'model' => 'Escape',
                'category' => 'Electrical',
                'price' => 450.00,
                'production_years' => '2017-2020',
                'stock_quantity' => 6
            ],
            [
                'name' => 'Ford Taurus Leather Seats',
                'description' => 'Front leather seats for Ford Taurus 2013-2019, heated and power adjustable',
                'brand' => 'Ford',
                'model' => 'Taurus',
                'category' => 'Interior',
                'price' => 800.00,
                'production_years' => '2013-2019',
                'stock_quantity' => 4
            ],
            [
                'name' => 'Ford Focus Suspension Struts',
                'description' => 'Front suspension struts for Ford Focus 2015-2018, includes springs and mounts',
                'brand' => 'Ford',
                'model' => 'Focus',
                'category' => 'Suspension',
                'price' => 380.00,
                'production_years' => '2015-2018',
                'stock_quantity' => 10
            ],
            
            // Toyota Products
            [
                'name' => 'Toyota Camry LED Headlights',
                'description' => 'OEM LED headlights for Toyota Camry 2018-2021, both left and right side',
                'brand' => 'Toyota',
                'model' => 'Camry',
                'category' => 'Electrical',
                'price' => 800.00,
                'production_years' => '2018-2021',
                'stock_quantity' => 12
            ],
            [
                'name' => 'Toyota Corolla Engine 1.8L',
                'description' => 'Complete 1.8L 4-cylinder engine for Toyota Corolla 2014-2019, low mileage',
                'brand' => 'Toyota',
                'model' => 'Corolla',
                'category' => 'Engine Parts',
                'price' => 3200.00,
                'production_years' => '2014-2019',
                'stock_quantity' => 2
            ],
            [
                'name' => 'Toyota RAV4 All-Wheel Drive System',
                'description' => 'Complete AWD system for Toyota RAV4 2016-2020, includes transfer case',
                'brand' => 'Toyota',
                'model' => 'RAV4',
                'category' => 'Transmission',
                'price' => 2100.00,
                'production_years' => '2016-2020',
                'stock_quantity' => 3
            ],
            [
                'name' => 'Toyota Prius Hybrid Battery',
                'description' => 'Hybrid battery pack for Toyota Prius 2016-2021, tested and certified',
                'brand' => 'Toyota',
                'model' => 'Prius',
                'category' => 'Electrical',
                'price' => 1800.00,
                'production_years' => '2016-2021',
                'stock_quantity' => 5
            ],
            
            // Honda Products
            [
                'name' => 'Honda Civic Door Panel Set',
                'description' => 'Complete front door panel set for Honda Civic 2016-2019, includes speakers',
                'brand' => 'Honda',
                'model' => 'Civic',
                'category' => 'Interior',
                'price' => 350.00,
                'production_years' => '2016-2019',
                'stock_quantity' => 6
            ],
            [
                'name' => 'Honda Accord Suspension System',
                'description' => 'Complete front suspension system for Honda Accord 2017-2020, includes struts and springs',
                'brand' => 'Honda',
                'model' => 'Accord',
                'category' => 'Suspension',
                'price' => 950.00,
                'production_years' => '2017-2020',
                'stock_quantity' => 4
            ],
            [
                'name' => 'Honda CR-V Tailgate',
                'description' => 'Rear tailgate for Honda CR-V 2017-2021, includes glass and wiper motor',
                'brand' => 'Honda',
                'model' => 'CR-V',
                'category' => 'Body Parts',
                'price' => 750.00,
                'production_years' => '2017-2021',
                'stock_quantity' => 3
            ],
            [
                'name' => 'Honda Pilot Engine 3.5L V6',
                'description' => 'Complete 3.5L V6 engine for Honda Pilot 2016-2020, includes all accessories',
                'brand' => 'Honda',
                'model' => 'Pilot',
                'category' => 'Engine Parts',
                'price' => 4200.00,
                'production_years' => '2016-2020',
                'stock_quantity' => 1
            ],
            
            // Chevrolet Products
            [
                'name' => 'Chevrolet Malibu Radiator Assembly',
                'description' => 'Complete cooling radiator assembly for Chevrolet Malibu 2016-2020, includes fans',
                'brand' => 'Chevrolet',
                'model' => 'Malibu',
                'category' => 'Cooling System',
                'price' => 420.00,
                'production_years' => '2016-2020',
                'stock_quantity' => 9
            ],
            [
                'name' => 'Chevrolet Cruze Turbo Engine',
                'description' => '1.4L Turbo engine for Chevrolet Cruze 2016-2019, complete with turbocharger',
                'brand' => 'Chevrolet',
                'model' => 'Cruze',
                'category' => 'Engine Parts',
                'price' => 2800.00,
                'production_years' => '2016-2019',
                'stock_quantity' => 2
            ],
            [
                'name' => 'Chevrolet Equinox Transmission',
                'description' => '9-speed automatic transmission for Chevrolet Equinox 2018-2021',
                'brand' => 'Chevrolet',
                'model' => 'Equinox',
                'category' => 'Transmission',
                'price' => 2200.00,
                'production_years' => '2018-2021',
                'stock_quantity' => 3
            ],
            
            // Nissan Products
            [
                'name' => 'Nissan Altima Leather Steering Wheel',
                'description' => 'Heated leather steering wheel for Nissan Altima 2017-2021, includes controls',
                'brand' => 'Nissan',
                'model' => 'Altima',
                'category' => 'Interior',
                'price' => 280.00,
                'production_years' => '2017-2021',
                'stock_quantity' => 15
            ],
            [
                'name' => 'Nissan Sentra CVT Transmission',
                'description' => 'CVT transmission for Nissan Sentra 2016-2020, low mileage and tested',
                'brand' => 'Nissan',
                'model' => 'Sentra',
                'category' => 'Transmission',
                'price' => 1600.00,
                'production_years' => '2016-2020',
                'stock_quantity' => 4
            ],
            [
                'name' => 'Nissan Rogue Brake System',
                'description' => 'Complete brake system for Nissan Rogue 2017-2021, includes ABS module',
                'brand' => 'Nissan',
                'model' => 'Rogue',
                'category' => 'Brakes',
                'price' => 680.00,
                'production_years' => '2017-2021',
                'stock_quantity' => 7
            ],
            
            // BMW Products
            [
                'name' => 'BMW 3 Series Heated Mirror',
                'description' => 'Side mirror with heating and auto-dimming for BMW 3 Series 2015-2019',
                'brand' => 'BMW',
                'model' => '3 Series',
                'category' => 'Body Parts',
                'price' => 380.00,
                'production_years' => '2015-2019',
                'stock_quantity' => 11
            ],
            [
                'name' => 'BMW 5 Series Engine N55',
                'description' => 'N55 3.0L turbo engine for BMW 5 Series 2014-2017, complete assembly',
                'brand' => 'BMW',
                'model' => '5 Series',
                'category' => 'Engine Parts',
                'price' => 5500.00,
                'production_years' => '2014-2017',
                'stock_quantity' => 1
            ],
            [
                'name' => 'BMW X3 Suspension System',
                'description' => 'Adaptive suspension system for BMW X3 2017-2021, includes air springs',
                'brand' => 'BMW',
                'model' => 'X3',
                'category' => 'Suspension',
                'price' => 1800.00,
                'production_years' => '2017-2021',
                'stock_quantity' => 2
            ],
            
            // Mercedes-Benz Products
            [
                'name' => 'Mercedes C-Class Dashboard',
                'description' => 'Complete dashboard assembly for Mercedes C-Class 2015-2020, includes airbag',
                'brand' => 'Mercedes-Benz',
                'model' => 'C-Class',
                'category' => 'Interior',
                'price' => 1200.00,
                'production_years' => '2015-2020',
                'stock_quantity' => 3
            ],
            [
                'name' => 'Mercedes E-Class Engine M274',
                'description' => 'M274 2.0L turbo engine for Mercedes E-Class 2016-2020, low mileage',
                'brand' => 'Mercedes-Benz',
                'model' => 'E-Class',
                'category' => 'Engine Parts',
                'price' => 6200.00,
                'production_years' => '2016-2020',
                'stock_quantity' => 1
            ],
            
            // Audi Products
            [
                'name' => 'Audi A4 Quattro System',
                'description' => 'Complete Quattro AWD system for Audi A4 2017-2021, includes differential',
                'brand' => 'Audi',
                'model' => 'A4',
                'category' => 'Transmission',
                'price' => 2800.00,
                'production_years' => '2017-2021',
                'stock_quantity' => 2
            ],
            [
                'name' => 'Audi Q5 LED Headlights',
                'description' => 'Matrix LED headlights for Audi Q5 2018-2021, adaptive lighting system',
                'brand' => 'Audi',
                'model' => 'Q5',
                'category' => 'Electrical',
                'price' => 1500.00,
                'production_years' => '2018-2021',
                'stock_quantity' => 4
            ],
            
            // Hyundai Products
            [
                'name' => 'Hyundai Elantra Engine 2.0L',
                'description' => '2.0L Nu engine for Hyundai Elantra 2017-2021, naturally aspirated',
                'brand' => 'Hyundai',
                'model' => 'Elantra',
                'category' => 'Engine Parts',
                'price' => 2400.00,
                'production_years' => '2017-2021',
                'stock_quantity' => 3
            ],
            [
                'name' => 'Hyundai Sonata Hybrid System',
                'description' => 'Complete hybrid system for Hyundai Sonata Hybrid 2016-2020',
                'brand' => 'Hyundai',
                'model' => 'Sonata',
                'category' => 'Electrical',
                'price' => 2200.00,
                'production_years' => '2016-2020',
                'stock_quantity' => 2
            ],
            
            // Kia Products
            [
                'name' => 'Kia Optima Panoramic Sunroof',
                'description' => 'Complete panoramic sunroof assembly for Kia Optima 2016-2020',
                'brand' => 'Kia',
                'model' => 'Optima',
                'category' => 'Body Parts',
                'price' => 900.00,
                'production_years' => '2016-2020',
                'stock_quantity' => 2
            ],
            [
                'name' => 'Kia Sorento 7-Speed DCT',
                'description' => '7-speed dual-clutch transmission for Kia Sorento 2018-2021',
                'brand' => 'Kia',
                'model' => 'Sorento',
                'category' => 'Transmission',
                'price' => 2600.00,
                'production_years' => '2018-2021',
                'stock_quantity' => 2
            ]
        ];

        // Create products
        foreach ($products as $productData) {
            // Find brand
            $brand = $brands->where('name', $productData['brand'])->first();
            if (!$brand) continue;

            // Find model
            $model = $brand->models->where('name', $productData['model'])->first();
            if (!$model) continue;

            // Find category
            $category = $categories->where('name', $productData['category'])->first();
            if (!$category) continue;

            // Generate SKU
            $sku = $this->generateSKU($brand->name, $model->name, $productData['production_years'], $productData['category']);

            Product::create([
                'name' => $productData['name'],
                'description' => $productData['description'],
                'price' => $productData['price'],
                'sku' => $sku,
                'brand_id' => $brand->id,
                'model_id' => $model->id,
                'category_id' => $category->id,
                'production_years' => $productData['production_years'],
                'stock_quantity' => $productData['stock_quantity'],
                'is_active' => true,
            ]);
        }

        $this->command->info('Products seeded successfully!');
    }

    /**
     * Generate SKU for product
     */
    private function generateSKU($brand, $model, $years, $category)
    {
        $brandCode = strtoupper(substr($brand, 0, 2));
        $modelCode = strtoupper(substr($model, 0, 2));
        $yearCode = str_replace('-', '', $years);
        $categoryCode = strtoupper(substr($category, 0, 1));
        
        return $brandCode . $modelCode . substr($yearCode, -4) . $categoryCode . rand(100, 999);
    }
}