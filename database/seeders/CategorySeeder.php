<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Engine Parts',
                'name_ar' => 'قطع المحرك',
                'slug' => 'engine-parts',
                'description' => 'All engine related parts and components',
                'description_ar' => 'جميع قطع ومكونات المحرك',
                'sort_order' => 1,
                'children' => [
                    ['name' => 'Engine Block', 'name_ar' => 'بلوك المحرك', 'slug' => 'engine-block'],
                    ['name' => 'Pistons', 'name_ar' => 'المكابس', 'slug' => 'pistons'],
                    ['name' => 'Cylinder Head', 'name_ar' => 'رأس الأسطوانة', 'slug' => 'cylinder-head'],
                    ['name' => 'Valves', 'name_ar' => 'الصمامات', 'slug' => 'valves'],
                    ['name' => 'Timing Belt', 'name_ar' => 'سير التوقيت', 'slug' => 'timing-belt'],
                ]
            ],
            [
                'name' => 'Transmission',
                'name_ar' => 'ناقل الحركة',
                'slug' => 'transmission',
                'description' => 'Transmission and drivetrain components',
                'description_ar' => 'مكونات ناقل الحركة ونظام الدفع',
                'sort_order' => 2,
                'children' => [
                    ['name' => 'Automatic Transmission', 'name_ar' => 'ناقل حركة أوتوماتيكي', 'slug' => 'automatic-transmission'],
                    ['name' => 'Manual Transmission', 'name_ar' => 'ناقل حركة يدوي', 'slug' => 'manual-transmission'],
                    ['name' => 'Clutch', 'name_ar' => 'القابض', 'slug' => 'clutch'],
                    ['name' => 'Differential', 'name_ar' => 'الدفرنس', 'slug' => 'differential'],
                ]
            ],
            [
                'name' => 'Brakes',
                'name_ar' => 'الفرامل',
                'slug' => 'brakes',
                'description' => 'Brake system components and parts',
                'description_ar' => 'مكونات وقطع نظام الفرامل',
                'sort_order' => 3,
                'children' => [
                    ['name' => 'Brake Pads', 'name_ar' => 'تيل الفرامل', 'slug' => 'brake-pads'],
                    ['name' => 'Brake Discs', 'name_ar' => 'أقراص الفرامل', 'slug' => 'brake-discs'],
                    ['name' => 'Brake Calipers', 'name_ar' => 'كاليبر الفرامل', 'slug' => 'brake-calipers'],
                    ['name' => 'Brake Lines', 'name_ar' => 'خراطيم الفرامل', 'slug' => 'brake-lines'],
                ]
            ],
            [
                'name' => 'Suspension',
                'name_ar' => 'نظام التعليق',
                'slug' => 'suspension',
                'description' => 'Suspension and steering components',
                'description_ar' => 'مكونات نظام التعليق والتوجيه',
                'sort_order' => 4,
                'children' => [
                    ['name' => 'Shock Absorbers', 'name_ar' => 'ماصات الصدمات', 'slug' => 'shock-absorbers'],
                    ['name' => 'Springs', 'name_ar' => 'الزنبركات', 'slug' => 'springs'],
                    ['name' => 'Control Arms', 'name_ar' => 'أذرع التحكم', 'slug' => 'control-arms'],
                    ['name' => 'Ball Joints', 'name_ar' => 'مفاصل كروية', 'slug' => 'ball-joints'],
                ]
            ],
            [
                'name' => 'Electrical',
                'name_ar' => 'الكهرباء',
                'slug' => 'electrical',
                'description' => 'Electrical system components',
                'description_ar' => 'مكونات النظام الكهربائي',
                'sort_order' => 5,
                'children' => [
                    ['name' => 'Headlights', 'name_ar' => 'المصابيح الأمامية', 'slug' => 'headlights'],
                    ['name' => 'Taillights', 'name_ar' => 'المصابيح الخلفية', 'slug' => 'taillights'],
                    ['name' => 'Alternator', 'name_ar' => 'المولد', 'slug' => 'alternator'],
                    ['name' => 'Starter', 'name_ar' => 'بادئ التشغيل', 'slug' => 'starter'],
                    ['name' => 'Battery', 'name_ar' => 'البطارية', 'slug' => 'battery'],
                ]
            ],
            [
                'name' => 'Body Parts',
                'name_ar' => 'قطع الهيكل',
                'slug' => 'body-parts',
                'description' => 'Exterior body parts and panels',
                'description_ar' => 'قطع ولوحات الهيكل الخارجي',
                'sort_order' => 6,
                'children' => [
                    ['name' => 'Doors', 'name_ar' => 'الأبواب', 'slug' => 'doors'],
                    ['name' => 'Fenders', 'name_ar' => 'الرفارف', 'slug' => 'fenders'],
                    ['name' => 'Bumpers', 'name_ar' => 'المصدات', 'slug' => 'bumpers'],
                    ['name' => 'Mirrors', 'name_ar' => 'المرايا', 'slug' => 'mirrors'],
                    ['name' => 'Grilles', 'name_ar' => 'الشبكات', 'slug' => 'grilles'],
                ]
            ],
            [
                'name' => 'Interior',
                'name_ar' => 'الداخلية',
                'slug' => 'interior',
                'description' => 'Interior parts and accessories',
                'description_ar' => 'قطع وإكسسوارات الداخلية',
                'sort_order' => 7,
                'children' => [
                    ['name' => 'Seats', 'name_ar' => 'المقاعد', 'slug' => 'seats'],
                    ['name' => 'Dashboard', 'name_ar' => 'لوحة القيادة', 'slug' => 'dashboard'],
                    ['name' => 'Steering Wheel', 'name_ar' => 'المقود', 'slug' => 'steering-wheel'],
                    ['name' => 'Door Panels', 'name_ar' => 'ألواح الأبواب', 'slug' => 'door-panels'],
                ]
            ],
            [
                'name' => 'Exhaust',
                'name_ar' => 'العادم',
                'slug' => 'exhaust',
                'description' => 'Exhaust system components',
                'description_ar' => 'مكونات نظام العادم',
                'sort_order' => 8,
                'children' => [
                    ['name' => 'Muffler', 'name_ar' => 'كاتم الصوت', 'slug' => 'muffler'],
                    ['name' => 'Catalytic Converter', 'name_ar' => 'المحول الحفاز', 'slug' => 'catalytic-converter'],
                    ['name' => 'Exhaust Pipes', 'name_ar' => 'أنابيب العادم', 'slug' => 'exhaust-pipes'],
                ]
            ],
            [
                'name' => 'Cooling System',
                'name_ar' => 'نظام التبريد',
                'slug' => 'cooling-system',
                'description' => 'Cooling system parts and components',
                'description_ar' => 'قطع ومكونات نظام التبريد',
                'sort_order' => 9,
                'children' => [
                    ['name' => 'Radiator', 'name_ar' => 'الرادياتير', 'slug' => 'radiator'],
                    ['name' => 'Water Pump', 'name_ar' => 'مضخة الماء', 'slug' => 'water-pump'],
                    ['name' => 'Thermostat', 'name_ar' => 'الثرموستات', 'slug' => 'thermostat'],
                    ['name' => 'Cooling Fan', 'name_ar' => 'مروحة التبريد', 'slug' => 'cooling-fan'],
                ]
            ],
            [
                'name' => 'Fuel System',
                'name_ar' => 'نظام الوقود',
                'slug' => 'fuel-system',
                'description' => 'Fuel system components',
                'description_ar' => 'مكونات نظام الوقود',
                'sort_order' => 10,
                'children' => [
                    ['name' => 'Fuel Pump', 'name_ar' => 'مضخة الوقود', 'slug' => 'fuel-pump'],
                    ['name' => 'Fuel Injectors', 'name_ar' => 'حاقنات الوقود', 'slug' => 'fuel-injectors'],
                    ['name' => 'Fuel Tank', 'name_ar' => 'خزان الوقود', 'slug' => 'fuel-tank'],
                    ['name' => 'Fuel Filter', 'name_ar' => 'فلتر الوقود', 'slug' => 'fuel-filter'],
                ]
            ]
        ];

        foreach ($categories as $categoryData) {
            // Create parent category
            $parentCategory = Category::create([
                'name' => $categoryData['name'],
                'name_ar' => $categoryData['name_ar'],
                'slug' => $categoryData['slug'],
                'description' => $categoryData['description'],
                'description_ar' => $categoryData['description_ar'],
                'parent_id' => null,
                'is_active' => true,
                'sort_order' => $categoryData['sort_order'],
            ]);

            // Create child categories if they exist
            if (isset($categoryData['children'])) {
                foreach ($categoryData['children'] as $index => $childData) {
                    Category::create([
                        'name' => $childData['name'],
                        'name_ar' => $childData['name_ar'],
                        'slug' => $childData['slug'],
                        'description' => null,
                        'description_ar' => null,
                        'parent_id' => $parentCategory->id,
                        'is_active' => true,
                        'sort_order' => $index + 1,
                    ]);
                }
            }
        }

        $this->command->info('Categories seeded successfully!');
    }
}