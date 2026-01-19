<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ActivityLogControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_view_activity_logs_index()
    {
        ActivityLog::factory()->count(5)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.activity-logs.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.activity-logs.index');
        $response->assertViewHas('logs');
    }

    public function test_admin_can_view_single_activity_log()
    {
        $log = ActivityLog::factory()->create([
            'user_id' => $this->admin->id,
            'action' => 'order_updated'
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.activity-logs.show', $log));

        $response->assertStatus(200);
        $response->assertViewIs('admin.activity-logs.show');
        $response->assertViewHas('log');
        $response->assertSee('order_updated');
    }

    public function test_admin_can_filter_logs_by_user()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        ActivityLog::factory()->create(['user_id' => $user1->id]);
        ActivityLog::factory()->create(['user_id' => $user2->id]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.activity-logs.index', ['user_id' => $user1->id]));

        $response->assertStatus(200);
        $logs = $response->viewData('logs');
        $this->assertCount(1, $logs);
        $this->assertEquals($user1->id, $logs->first()->user_id);
    }

    public function test_admin_can_filter_logs_by_action()
    {
        ActivityLog::factory()->create(['action' => 'order_created']);
        ActivityLog::factory()->create(['action' => 'order_updated']);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.activity-logs.index', ['action' => 'order_created']));

        $response->assertStatus(200);
        $logs = $response->viewData('logs');
        $this->assertCount(1, $logs);
        $this->assertEquals('order_created', $logs->first()->action);
    }

    public function test_admin_can_filter_logs_by_date_range()
    {
        ActivityLog::factory()->create(['created_at' => now()->subDays(5)]);
        ActivityLog::factory()->create(['created_at' => now()->subDays(1)]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.activity-logs.index', [
                'date_from' => now()->subDays(2)->format('Y-m-d'),
                'date_to' => now()->format('Y-m-d')
            ]));

        $response->assertStatus(200);
        $logs = $response->viewData('logs');
        $this->assertCount(1, $logs);
    }

    public function test_activity_logs_are_paginated()
    {
        ActivityLog::factory()->count(25)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.activity-logs.index'));

        $response->assertStatus(200);
        $logs = $response->viewData('logs');
        $this->assertInstanceOf(\Illuminate\Pagination\LengthAwarePaginator::class, $logs);
    }

    public function test_non_admin_cannot_access_activity_logs()
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)
            ->get(route('admin.activity-logs.index'));

        $response->assertStatus(403);
    }

    public function test_activity_log_shows_model_details()
    {
        $order = Order::factory()->create();
        $log = ActivityLog::factory()->create([
            'action' => 'order_updated',
            'model_type' => Order::class,
            'model_id' => $order->id
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.activity-logs.show', $log));

        $response->assertStatus(200);
        $response->assertSee($order->order_number);
    }
}