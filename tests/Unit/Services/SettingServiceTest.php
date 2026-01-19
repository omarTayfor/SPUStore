<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\SettingService;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;

class SettingServiceTest extends TestCase
{
    use RefreshDatabase;

    protected SettingService $settingService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->settingService = new SettingService();
    }

    public function test_get_setting_returns_cached_value()
    {
        Setting::factory()->create(['key' => 'site_name', 'value' => 'Test Store']);

        $value1 = $this->settingService->get('site_name');
        $value2 = $this->settingService->get('site_name');

        $this->assertEquals('Test Store', $value1);
        $this->assertEquals('Test Store', $value2);
    }

    public function test_set_setting_clears_cache()
    {
        $this->settingService->set('site_name', 'Old Name');
        $this->assertEquals('Old Name', $this->settingService->get('site_name'));

        $this->settingService->set('site_name', 'New Name');
        $this->assertEquals('New Name', $this->settingService->get('site_name'));
    }

    public function test_get_all_settings_returns_cached_array()
    {
        Setting::factory()->create(['key' => 'site_name', 'value' => 'Test Store']);
        Setting::factory()->create(['key' => 'currency', 'value' => 'USD']);

        $settings = $this->settingService->getAll();

        $this->assertIsArray($settings);
        $this->assertArrayHasKey('site_name', $settings);
        $this->assertArrayHasKey('currency', $settings);
    }

    public function test_clear_cache_removes_all_setting_cache()
    {
        $this->settingService->set('test_key', 'test_value');
        $this->settingService->get('test_key'); // Cache it

        $this->settingService->clearCache();

        $this->assertFalse(Cache::has('settings.test_key'));
        $this->assertFalse(Cache::has('settings.all'));
    }

    public function test_get_setting_with_default_value()
    {
        $value = $this->settingService->get('non_existent_key', 'default_value');
        $this->assertEquals('default_value', $value);
    }
}