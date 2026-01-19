<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_setting_can_get_value_by_key()
    {
        Setting::factory()->create(['key' => 'site_name', 'value' => 'Test Store']);

        $value = Setting::getValue('site_name');
        $this->assertEquals('Test Store', $value);
    }

    public function test_setting_returns_default_for_missing_key()
    {
        $value = Setting::getValue('missing_key', 'default_value');
        $this->assertEquals('default_value', $value);
    }

    public function test_setting_can_set_value()
    {
        Setting::setValue('test_key', 'test_value');

        $this->assertDatabaseHas('settings', [
            'key' => 'test_key',
            'value' => 'test_value'
        ]);
    }

    public function test_setting_updates_existing_value()
    {
        Setting::factory()->create(['key' => 'site_name', 'value' => 'Old Name']);

        Setting::setValue('site_name', 'New Name');

        $this->assertDatabaseHas('settings', [
            'key' => 'site_name',
            'value' => 'New Name'
        ]);

        $this->assertDatabaseMissing('settings', [
            'key' => 'site_name',
            'value' => 'Old Name'
        ]);
    }

    public function test_setting_can_get_all_settings()
    {
        Setting::factory()->create(['key' => 'site_name', 'value' => 'Test Store']);
        Setting::factory()->create(['key' => 'currency', 'value' => 'USD']);

        $settings = Setting::getAllSettings();

        $this->assertArrayHasKey('site_name', $settings);
        $this->assertArrayHasKey('currency', $settings);
        $this->assertEquals('Test Store', $settings['site_name']);
        $this->assertEquals('USD', $settings['currency']);
    }
}