<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SettingControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
        Storage::fake('public');
    }

    public function test_admin_can_view_settings_page()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.settings.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.settings.index');
        $response->assertViewHas('settings');
    }

    public function test_admin_can_update_basic_settings()
    {
        $settingsData = [
            'site_name' => 'Updated Store Name',
            'site_description' => 'Updated store description',
            'currency' => 'EUR',
            'contact_email' => 'contact@updated.com',
            'contact_phone' => '+1234567890'
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.settings.update'), $settingsData);

        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('settings', [
            'key' => 'site_name',
            'value' => 'Updated Store Name'
        ]);
    }

    public function test_admin_can_upload_logo()
    {
        $logo = UploadedFile::fake()->image('logo.png', 200, 200);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.settings.update'), [
                'site_name' => 'Test Store',
                'logo' => $logo
            ]);

        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHas('success');

        Storage::disk('public')->assertExists('logos/' . $logo->hashName());
    }

    public function test_admin_can_update_social_media_links()
    {
        $settingsData = [
            'site_name' => 'Test Store',
            'facebook_url' => 'https://facebook.com/teststore',
            'twitter_url' => 'https://twitter.com/teststore',
            'instagram_url' => 'https://instagram.com/teststore'
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.settings.update'), $settingsData);

        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('settings', [
            'key' => 'facebook_url',
            'value' => 'https://facebook.com/teststore'
        ]);
    }

    public function test_settings_validation_rules_work_correctly()
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.settings.update'), [
                'contact_email' => 'invalid-email',
                'contact_phone' => '123' // Too short
            ]);

        $response->assertSessionHasErrors(['contact_email', 'contact_phone']);
    }

    public function test_logo_upload_validation()
    {
        $invalidFile = UploadedFile::fake()->create('document.pdf', 1000);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.settings.update'), [
                'site_name' => 'Test Store',
                'logo' => $invalidFile
            ]);

        $response->assertSessionHasErrors('logo');
    }

    public function test_non_admin_cannot_access_settings()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)
            ->get(route('admin.settings.index'));

        $response->assertStatus(403);
    }

    public function test_settings_are_cached_after_update()
    {
        $this->actingAs($this->admin)
            ->post(route('admin.settings.update'), [
                'site_name' => 'Cached Store Name'
            ]);

        // Check that setting is available via helper
        $this->assertEquals('Cached Store Name', setting('site_name'));
    }
}