<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class ActivityLogController extends Controller
{
    protected ActivityLogService $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    /**
     * Display activity logs listing
     */
    public function index(Request $request): View
    {
        $filters = $request->only([
            'user_id', 'action', 'model_type', 'date_from', 'date_to', 'search'
        ]);

        $logs = $this->activityLogService->getActivityLogs($filters, 20);
        $stats = $this->activityLogService->getActivityStats();
        $mostActiveUsers = $this->activityLogService->getMostActiveUsers(5);
        $commonActions = $this->activityLogService->getMostCommonActions(5);
        
        // Get filter options
        $users = User::where('is_admin', true)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
        
        $modelTypes = $this->activityLogService->getAvailableModelTypes();
        $actions = $this->activityLogService->getAvailableActions();

        return view('admin.activity-logs.index', compact(
            'logs',
            'stats',
            'mostActiveUsers',
            'commonActions',
            'users',
            'modelTypes',
            'actions',
            'filters'
        ));
    }

    /**
     * Display specific activity log details
     */
    public function show(ActivityLog $activityLog): View
    {
        $activityLog->load(['user', 'model']);
        
        return view('admin.activity-logs.show', compact('activityLog'));
    }

    /**
     * Get activity logs data for AJAX requests
     */
    public function getData(Request $request): JsonResponse
    {
        $filters = $request->only([
            'user_id', 'action', 'model_type', 'date_from', 'date_to', 'search'
        ]);

        $logs = $this->activityLogService->getActivityLogs($filters, 20);

        return response()->json([
            'data' => $logs->items(),
            'pagination' => [
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
                'per_page' => $logs->perPage(),
                'total' => $logs->total(),
                'from' => $logs->firstItem(),
                'to' => $logs->lastItem(),
            ]
        ]);
    }

    /**
     * Export activity logs
     */
    public function export(Request $request)
    {
        $filters = $request->only([
            'user_id', 'action', 'model_type', 'date_from', 'date_to', 'search'
        ]);

        // Get all logs without pagination for export
        $query = ActivityLog::with(['user', 'model'])
            ->orderBy('created_at', 'desc');

        // Apply same filters as index
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (!empty($filters['model_type'])) {
            $query->where('model_type', $filters['model_type']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('action', 'like', '%' . $filters['search'] . '%')
                  ->orWhereHas('user', function ($userQuery) use ($filters) {
                      $userQuery->where('name', 'like', '%' . $filters['search'] . '%');
                  });
            });
        }

        $logs = $query->limit(5000)->get(); // Limit to prevent memory issues

        // Create CSV content
        $csvContent = "ID,المستخدم,النشاط,النموذج,معرف النموذج,التاريخ,عنوان IP\n";
        
        foreach ($logs as $log) {
            $csvContent .= sprintf(
                "%d,%s,%s,%s,%s,%s,%s\n",
                $log->id,
                $log->user ? $log->user->name : 'System',
                $log->action,
                $log->model_type ? class_basename($log->model_type) : '',
                $log->model_id ?? '',
                $log->created_at->format('Y-m-d H:i:s'),
                $log->ip_address ?? ''
            );
        }

        $filename = 'activity_logs_' . date('Y-m-d_H-i-s') . '.csv';

        return response($csvContent)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Length', strlen($csvContent));
    }

    /**
     * Clean old activity logs
     */
    public function clean(Request $request): JsonResponse
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:365'
        ]);

        $deletedCount = $this->activityLogService->cleanOldLogs($request->days);

        return response()->json([
            'success' => true,
            'message' => "تم حذف {$deletedCount} سجل نشاط قديم بنجاح",
            'deleted_count' => $deletedCount
        ]);
    }

    /**
     * Get activity statistics for dashboard
     */
    public function getStats(): JsonResponse
    {
        $stats = $this->activityLogService->getActivityStats();
        $mostActiveUsers = $this->activityLogService->getMostActiveUsers(10);
        $commonActions = $this->activityLogService->getMostCommonActions(10);

        return response()->json([
            'stats' => $stats,
            'most_active_users' => $mostActiveUsers,
            'common_actions' => $commonActions
        ]);
    }
}