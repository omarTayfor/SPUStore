<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Brand;
use App\Models\CarModel;
use App\Models\CarGeneration;
use Illuminate\Support\Facades\DB;

class ImportCarGenerations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:car-generations {file=import/category_module.csv}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'استيراد أجيال السيارات من ملف CSV';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = base_path($this->argument('file'));
        
        if (!file_exists($filePath)) {
            $this->error("الملف غير موجود: {$filePath}");
            return 1;
        }

        $this->info('بدء استيراد أجيال السيارات...');
        
        // قراءة ملف CSV
        $csvData = array_map('str_getcsv', file($filePath));
        $headers = array_shift($csvData); // إزالة العنوان الأول
        
        $imported = 0;
        $skipped = 0;
        $errors = 0;
        
        DB::beginTransaction();
        
        try {
            foreach ($csvData as $row) {
                // تخطي الصفوف الفارغة
                if (empty(array_filter($row))) {
                    continue;
                }
                
                // التأكد من وجود البيانات المطلوبة
                if (count($row) < 7 || empty($row[2]) || empty($row[4]) || empty($row[6])) {
                    $skipped++;
                    continue;
                }
                
                $brandNameEn = trim($row[2]);
                $modelNameEn = trim($row[4]);
                $generationYears = trim($row[6]);
                
                // تخطي الصفوف التي لا تحتوي على أجيال
                if (empty($generationYears)) {
                    $skipped++;
                    continue;
                }
                
                try {
                    // البحث عن العلامة التجارية
                    $brand = Brand::where('name', $brandNameEn)->first();
                    if (!$brand) {
                        $this->warn("العلامة التجارية غير موجودة: {$brandNameEn}");
                        $skipped++;
                        continue;
                    }
                    
                    // البحث عن الموديل
                    $model = CarModel::where('name', $modelNameEn)
                                    ->where('brand_id', $brand->id)
                                    ->first();
                    if (!$model) {
                        $this->warn("الموديل غير موجود: {$modelNameEn} للعلامة التجارية {$brandNameEn}");
                        $skipped++;
                        continue;
                    }
                    
                    // التحقق من عدم وجود الجيل مسبقاً
                    $existingGeneration = CarGeneration::where('brand_id', $brand->id)
                                                     ->where('model_id', $model->id)
                                                     ->where('generation_years', $generationYears)
                                                     ->first();
                    
                    if ($existingGeneration) {
                        $skipped++;
                        continue;
                    }
                    
                    // إنشاء جيل السيارة
                    CarGeneration::create([
                        'brand_id' => $brand->id,
                        'model_id' => $model->id,
                        'generation_years' => $generationYears,
                        'generation_display' => "{$modelNameEn} ({$generationYears})"
                    ]);
                    
                    $imported++;
                    
                } catch (\Exception $e) {
                    $this->error("خطأ في معالجة الصف: {$e->getMessage()}");
                    $errors++;
                }
            }
            
            DB::commit();
            
            $this->info("تم الانتهاء من الاستيراد:");
            $this->info("- تم استيراد: {$imported} جيل");
            $this->info("- تم تخطي: {$skipped} صف");
            $this->info("- أخطاء: {$errors} صف");
            
            return 0;
            
        } catch (\Exception $e) {
            DB::rollback();
            $this->error("حدث خطأ أثناء الاستيراد: {$e->getMessage()}");
            return 1;
        }
    }
}
