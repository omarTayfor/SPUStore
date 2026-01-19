<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\FAQ;
use Illuminate\Foundation\Testing\RefreshDatabase;

class FAQTest extends TestCase
{
    use RefreshDatabase;

    public function test_faq_active_scope()
    {
        FAQ::factory()->create(['is_active' => true]);
        FAQ::factory()->create(['is_active' => false]);

        $activeFAQs = FAQ::active()->get();
        $this->assertCount(1, $activeFAQs);
    }

    public function test_faq_ordered_scope()
    {
        FAQ::factory()->create(['sort_order' => 3]);
        FAQ::factory()->create(['sort_order' => 1]);
        FAQ::factory()->create(['sort_order' => 2]);

        $orderedFAQs = FAQ::ordered()->get();
        $this->assertEquals(1, $orderedFAQs->first()->sort_order);
        $this->assertEquals(3, $orderedFAQs->last()->sort_order);
    }

    public function test_faq_can_check_if_active()
    {
        $faq = FAQ::factory()->create(['is_active' => true]);
        $this->assertTrue($faq->isActive());

        $faq->update(['is_active' => false]);
        $this->assertFalse($faq->isActive());
    }
}