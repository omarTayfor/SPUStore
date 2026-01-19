<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use App\Models\CarModel;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            'Ford' => ['Taurus', 'Focus', 'Mustang', 'Explorer', 'F-150', 'Escape'],
            'Toyota' => ['Camry', 'Corolla', 'Prius', 'RAV4', 'Highlander', 'Tacoma'],
            'Honda' => ['Civic', 'Accord', 'CR-V', 'Pilot', 'Fit', 'Ridgeline'],
            'Chevrolet' => ['Malibu', 'Cruze', 'Equinox', 'Silverado', 'Tahoe', 'Camaro'],
            'Nissan' => ['Altima', 'Sentra', 'Rogue', 'Pathfinder', 'Titan', 'Maxima'],
            'BMW' => ['3 Series', '5 Series', 'X3', 'X5', 'Z4', '7 Series'],
            'Mercedes-Benz' => ['C-Class', 'E-Class', 'S-Class', 'GLC', 'GLE', 'A-Class'],
            'Audi' => ['A3', 'A4', 'A6', 'Q3', 'Q5', 'Q7'],
            'Hyundai' => ['Elantra', 'Sonata', 'Tucson', 'Santa Fe', 'Genesis', 'Accent'],
            'Kia' => ['Optima', 'Forte', 'Sorento', 'Sportage', 'Soul', 'Stinger'],
        ];

        foreach ($brands as $brandName => $models) {
            // Create brand
            $brand = Brand::create([
                'name' => $brandName,
                'slug' => \Str::slug($brandName),
                'logo' => null, // Will be added later
            ]);

            // Create models for this brand
            foreach ($models as $modelName) {
                CarModel::create([
                    'name' => $modelName,
                    'slug' => \Str::slug($modelName),
                    'brand_id' => $brand->id,
                ]);
            }
        }
    }
}