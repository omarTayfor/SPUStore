<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ActivityLogService
{
    /**
     * Log an activity
     */
    public function log(string $action, Model $model = null, array $changes = [], User $user = null): ActivityLog
    {
        return ActivityLog::log($action, $model, $changes, $user);
    }

    /**
     * Log model creation
     */
    public function logCreated(Model $model, User $user = null): ActivityLog
    {
        return $this->log(
            'created',
            $model,
            ['attributes' => $model->getAttributes()],
            $user
        );
    }

    /**
     * Log model update
     */
    public function logUpdated(Model $model, array $originalAttributes, User $user = null): ActivityLog
    {
        $changes = [];
        $currentAttributes = $model->getAttributes();
        
        foreach ($currentAttributes as $key => $value) {
            if (isset($originalAttributes[$key]) && $originalAttributes[$key] !== $value) {
                $changes['old'][$key] = $originalAttributes[$key];
                $changes['new'][$key] = $value;
            }
        }

        return $this->log('updated', $model, $changes, $user);
    }

    /**
     * Log model deletion
     */
    public function logDeleted(Model $model, User $user = null): ActivityLog
    {
        return $this->log(
            'deleted',
            $model,
            ['attributes' => $model->getAttributes()],
            $user
        );
    }

    /**
     * Log custom action
     */
    public function logAction(string $action, Model $model = null, array $data = [], User $user = null): ActivityLog
    {
        return $this->log($action, $model, $data, $user);
    }

    /**
     * Get activity logs with filters
     */
    public function getActivityLogs(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = ActivityLog::with(['user', 'model'])
            ->orderBy('created_at', 'desc');

        // Filter by user
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        // Filter by action
        if (!empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        // Filter by model type
        if (!empty($filters['model_type'])) {
            $query->where('model_type', $filters['model_type']);
        }

        // Filter by date range
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        // Filter by search term (action or user name)
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('action', 'like', '%' . $filters['search'] . '%')
                  ->orWhereHas('user', function ($userQuery) use ($filters) {
                      $userQuery->where('name', 'like', '%' . $filters['search'] . '%');
                  });
            });
        }

        return $query->paginate($perPage);
    }

    /**
     * Get activity statistics
     */
    public function getActivityStats(): array
    {
        $totalActivities = ActivityLog::count();
        $todayActivities = ActivityLog::whereDate('created_at', today())->count();
        $thisWeekActivities = ActivityLog::whereBetween('created_at', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ])->count();
        $thisMonthActivities = ActivityLog::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return [
            'total' => $totalActivities,
            'today' => $todayActivities,
            'this_week' => $thisWeekActivities,
            'this_month' => $thisMonthActivities,
        ];
    }

    /**
     * Get most active users
     */
    public function getMostActiveUsers(int $limit = 10): Collection
    {
        return ActivityLog::selectRaw('user_id, COUNT(*) as activity_count')
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('activity_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get most common actions
     */
    public function getMostCommonActions(int $limit = 10): Collection
    {
        return ActivityLog::selectRaw('action, COUNT(*) as action_count')
            ->groupBy('action')
            ->orderBy('action_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get available model types for filtering
     */
    public function getAvailableModelTypes(): Collection
    {
        return ActivityLog::select('model_type')
            ->whereNotNull('model_type')
            ->distinct()
            ->orderBy('model_type')
            ->pluck('model_type')
            ->map(function ($modelType) {
                return [
                    'value' => $modelType,
                    'label' => class_basename($modelType)
                ];
            });
    }

    /**
     * Get available actions for filtering
     */
    public function getAvailableActions(): Collection
    {
        return ActivityLog::select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');
    }

    /**
     * Clean old activity logs (older than specified days)
     */
    public function cleanOldLogs(int $daysToKeep = 90): int
    {
        $cutoffDate = now()->subDays($daysToKeep);
        
        return ActivityLog::where('created_at', '<', $cutoffDate)->delete();
    }

    /**
     * Format activity description for display
     */
    public function formatActivityDescription(ActivityLog $log): string
    {
        $user = $log->user ? $log->user->name : 'System';
        $action = $this->getActionLabel($log->action);
        $model = $log->model_type ? class_basename($log->model_type) : 'System';
        
        if ($log->model_id) {
            return "{$user} {$action} {$model} (ID: {$log->model_id})";
        }
        
        return "{$user} {$action} {$model}";
    }

    /**
     * Get human-readable action label
     */
    private function getActionLabel(string $action): string
    {
        $labels = [
            'created' => 'أنشأ',
            'updated' => 'حدث',
            'deleted' => 'حذف',
            'login' => 'سجل دخول',
            'logout' => 'سجل خروج',
            'viewed' => 'عرض',
            'exported' => 'صدر',
            'imported' => 'استورد',
            'activated' => 'فعل',
            'deactivated' => 'عطل',
            'approved' => 'وافق على',
            'rejected' => 'رفض',
            'sent' => 'أرسل',
            'received' => 'استقبل',
        ];

        return $labels[$action] ?? $action;
    }
}