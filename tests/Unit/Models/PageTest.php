<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_generates_slug_from_title()
    {
        $page = Page::factory()->create(['title' => 'About Us Page']);
        
        $this->assertEquals('about-us-page', $page->slug);
    }

    public function test_page_active_scope()
    {
        Page::factory()->create(['is_active' => true]);
        Page::factory()->create(['is_active' => false]);

        $activePages = Page::active()->get();
        $this->assertCount(1, $activePages);
    }

    public function test_page_published_scope()
    {
        Page::factory()->create(['is_published' => true]);
        Page::factory()->create(['is_published' => false]);

        $publishedPages = Page::published()->get();
        $this->assertCount(1, $publishedPages);
    }

    public function test_page_can_check_if_published()
    {
        $page = Page::factory()->create(['is_published' => true]);
        $this->assertTrue($page->isPublished());

        $page->update(['is_published' => false]);
        $this->assertFalse($page->isPublished());
    }

    public function test_page_route_key_name_is_slug()
    {
        $page = new Page();
        $this->assertEquals('slug', $page->getRouteKeyName());
    }
}