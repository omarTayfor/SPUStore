<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\ActivityLogService;
use App\Models\User;
use App\Models\Order;
use App\Models\ActivityLog;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ActivityLogServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ActivityLogService $activityLogService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->activityLogService = new ActivityLogService();
    }

    public function test_log_activity_creates_activity_log()
    {
        $user = User::factory()->create();
        $order = Order::factory()->create();

        $this->activityLogService->log(
            $user,
            'order_updated',
            $order,
            ['status' => 'processing']
        );

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'order_updated',
            'model_type' => Order::class,
            'model_id' => $order->id
        ]);
    }

    public function test_get_user_activities_returns_user_logs()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $this->activityLogService->log($user1, 'action1', null);
        $this->activityLogService->log($user2, 'action2', null);
        $this->activityLogService->log($user1, 'action3', null);

        $activities = $this->activityLogService->getUserActivities($user1);

        $this->assertCount(2, $activities);
        $this->assertEquals($user1->id, $activities->first()->user_id);
    }

    public function test_get_model_activities_returns_model_logs()
    {
        $user = User::factory()->create();
        $order1 = Order::factory()->create();
        $order2 = Order::factory()->create();

        $this->activityLogService->log($user, 'order_created', $order1);
        $this->activityLogService->log($user, 'order_updated', $order1);
        $this->activityLogService->log($user, 'order_created', $order2);

        $activities = $this->activityLogService->getModelActivities($order1);

        $this->assertCount(2, $activities);
        $this->assertEquals($order1->id, $activities->first()->model_id);
    }

    public function test_get_recent_activities_returns_latest_logs()
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 15; $i++) {
            $this->activityLogService->log($user, "action_{$i}", null);
        }

        $activities = $this->activityLogService->getRecentActivities(10);

        $this->assertCount(10, $activities);
        $this->assertEquals('action_15', $activities->first()->action);
    }

    public function test_clean_old_logs_removes_old_entries()
    {
        $user = User::factory()->create();

        // Create old log
        ActivityLog::factory()->create([
            'user_id' => $user->id,
            'created_at' => now()->subDays(100)
        ]);

        // Create recent log
        ActivityLog::factory()->create([
            'user_id' => $user->id,
            'created_at' => now()->subDays(10)
        ]);

        $this->activityLogService->cleanOldLogs(30); // Keep logs for 30 days

        $this->assertCount(1, ActivityLog::all());
    }
}