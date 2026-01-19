<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Brand;
use App\Models\CarModel;

echo "=== Testing Brand and Models Data ===\n\n";

// Check brands count
$brandsCount = Brand::count();
echo "Total Brands: $brandsCount\n";

// Check car models count
$modelsCount = CarModel::count();
echo "Total Car Models: $modelsCount\n\n";

// List brands with their models
echo "Brands with Models:\n";
$brands = Brand::with('models')->get();

foreach ($brands as $brand) {
    echo "- {$brand->name} (ID: {$brand->id}) - Models: {$brand->models->count()}\n";
    foreach ($brand->models as $model) {
        echo "  * {$model->name} (ID: {$model->id})\n";
    }
}

echo "\n=== Testing AJAX Route ===\n";

// Test the first brand's models
if ($brands->count() > 0) {
    $firstBrand = $brands->first();
    echo "Testing models for brand: {$firstBrand->name} (ID: {$firstBrand->id})\n";
    
    $models = CarModel::where('brand_id', $firstBrand->id)
        ->orderBy('name')
        ->get(['id', 'name']);
    
    echo "Models found: " . $models->count() . "\n";
    foreach ($models as $model) {
        echo "- {$model->name} (ID: {$model->id})\n";
    }
    
    echo "\nJSON Response would be:\n";
    echo json_encode($models, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}

echo "\n\n=== Test Complete ===\n";