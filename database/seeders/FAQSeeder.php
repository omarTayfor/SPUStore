<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FAQSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'كيف يمكنني التأكد من جودة قطع الغيار؟',
                'answer' => 'نحن نفحص جميع قطع الغيار قبل عرضها للبيع ونضمن جودتها. كما نقدم ضمان على جميع المنتجات.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'ما هي طرق الدفع المتاحة؟',
                'answer' => 'نقبل الدفع نقداً عند الاستلام، التحويل البنكي، والدفع الإلكتروني عبر بطاقة الائتمان أو مدى.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'كم تستغرق عملية التوصيل؟',
                'answer' => 'يختلف وقت التوصيل حسب المنطقة: داخل الرياض 24 ساعة، المنطقة الوسطى 2-3 أيام، باقي المناطق 5-7 أيام.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'هل يمكنني إرجاع المنتج إذا لم يناسبني؟',
                'answer' => 'نعم، يمكنك إرجاع المنتج خلال 7 أيام من تاريخ الاستلام بشرط أن يكون في حالته الأصلية.',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'question' => 'كيف يمكنني معرفة إذا كانت قطعة الغيار متوافقة مع سيارتي؟',
                'answer' => 'يمكنك استخدام خاصية البحث بموديل السيارة في موقعنا، أو التواصل مع فريق الدعم للمساعدة.',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'question' => 'هل تقدمون خدمة التركيب؟',
                'answer' => 'نحن متجر لبيع قطع الغيار فقط، لكن يمكننا ترشيح ورش موثوقة لتركيب القطع.',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'question' => 'ما هو الضمان المقدم على المنتجات؟',
                'answer' => 'نقدم ضمان 30 يوم على جميع قطع الغيار ضد العيوب الصناعية.',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'question' => 'كيف يمكنني تتبع طلبي؟',
                'answer' => 'سيتم إرسال رقم تتبع الطلب عبر الرسائل النصية والبريد الإلكتروني بمجرد شحن الطلب.',
                'sort_order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            \App\Models\FAQ::updateOrCreate(
                ['question' => $faq['question']],
                $faq
            );
        }
    }
}
