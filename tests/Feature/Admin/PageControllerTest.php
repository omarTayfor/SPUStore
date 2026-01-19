<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PageControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_view_pages_index()
    {
        Page::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.pages.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.pages.index');
        $response->assertViewHas('pages');
    }

    public function test_admin_can_view_create_page_form()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.pages.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.pages.create');
    }

    public function test_admin_can_create_page()
    {
        $pageData = [
            'title' => 'About Us',
            'content' => 'This is our about us page content.',
            'is_active' => true,
            'is_published' => true
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.pages.store'), $pageData);

        $response->assertRedirect(route('admin.pages.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('pages', ['title' => 'About Us']);
    }

    public function test_admin_can_view_single_page()
    {
        $page = Page::factory()->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.pages.show', $page));

        $response->assertStatus(200);
        $response->assertViewIs('admin.pages.show');
        $response->assertViewHas('page');
        $response->assertSee($page->title);
    }

    public function test_admin_can_update_page()
    {
        $page = Page::factory()->create(['title' => 'Old Title']);

        $updateData = [
            'title' => 'New Title',
            'content' => 'Updated content',
            'is_active' => true,
            'is_published' => true
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.pages.update', $page), $updateData);

        $response->assertRedirect(route('admin.pages.index'));
        $response->assertSessionHas('success');
        
        $page->refresh();
        $this->assertEquals('New Title', $page->title);
    }

    public function test_admin_can_delete_page()
    {
        $page = Page::factory()->create();

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.pages.destroy', $page));

        $response->assertRedirect(route('admin.pages.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    public function test_page_slug_is_generated_automatically()
    {
        $pageData = [
            'title' => 'Privacy Policy Page',
            'content' => 'Privacy policy content.',
            'is_active' => true,
            'is_published' => true
        ];

        $this->actingAs($this->admin)
            ->post(route('admin.pages.store'), $pageData);

        $this->assertDatabaseHas('pages', [
            'title' => 'Privacy Policy Page',
            'slug' => 'privacy-policy-page'
        ]);
    }

    public function test_page_validation_rules_work_correctly()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.pages.store'), []);

        $response->assertSessionHasErrors(['title', 'content']);
    }

    public function test_non_admin_cannot_access_pages()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)
            ->get(route('admin.pages.index'));

        $response->assertStatus(403);
    }
}