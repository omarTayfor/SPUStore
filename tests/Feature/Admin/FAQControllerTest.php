<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\FAQ;
use Illuminate\Foundation\Testing\RefreshDatabase;

class FAQControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_view_faqs_index()
    {
        FAQ::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.faqs.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.faqs.index');
        $response->assertViewHas('faqs');
    }

    public function test_admin_can_view_create_faq_form()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.faqs.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.faqs.create');
    }

    public function test_admin_can_create_faq()
    {
        $faqData = [
            'question' => 'How do I place an order?',
            'answer' => 'You can place an order by browsing our products and clicking add to cart.',
            'sort_order' => 1,
            'is_active' => true
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.faqs.store'), $faqData);

        $response->assertRedirect(route('admin.faqs.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('faqs', ['question' => 'How do I place an order?']);
    }

    public function test_admin_can_update_faq()
    {
        $faq = FAQ::factory()->create(['question' => 'Old Question']);

        $updateData = [
            'question' => 'New Question',
            'answer' => 'New Answer',
            'sort_order' => 2,
            'is_active' => true
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.faqs.update', $faq), $updateData);

        $response->assertRedirect(route('admin.faqs.index'));
        $response->assertSessionHas('success');
        
        $faq->refresh();
        $this->assertEquals('New Question', $faq->question);
    }

    public function test_admin_can_delete_faq()
    {
        $faq = FAQ::factory()->create();

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.faqs.destroy', $faq));

        $response->assertRedirect(route('admin.faqs.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);
    }

    public function test_faq_validation_rules_work_correctly()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.faqs.store'), []);

        $response->assertSessionHasErrors(['question', 'answer']);
    }

    public function test_faqs_are_ordered_by_sort_order()
    {
        FAQ::factory()->create(['sort_order' => 3]);
        FAQ::factory()->create(['sort_order' => 1]);
        FAQ::factory()->create(['sort_order' => 2]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.faqs.index'));

        $faqs = $response->viewData('faqs');
        $this->assertEquals(1, $faqs->first()->sort_order);
    }

    public function test_non_admin_cannot_access_faqs()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)
            ->get(route('admin.faqs.index'));

        $response->assertStatus(403);
    }
}