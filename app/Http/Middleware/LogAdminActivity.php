<?php

namespace App\Http\Middleware;

use App\Services\ActivityLogService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LogAdminActivity
{
    protected ActivityLogService $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log for authenticated admin users
        if (Auth::check() && $request->user()->isAdmin()) {
            $this->logActivity($request, $response);
        }

        return $response;
    }

    /**
     * Log the admin activity
     */
    private function logActivity(Request $request, Response $response): void
    {
        // Skip logging for certain routes
        if ($this->shouldSkipLogging($request)) {
            return;
        }

        // Only log successful requests (2xx status codes)
        if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
            return;
        }

        $action = $this->determineAction($request);
        $modelInfo = $this->extractModelInfo($request);
        
        $data = [
            'route' => $request->route()?->getName(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'parameters' => $this->sanitizeParameters($request->all()),
        ];

        $this->activityLogService->logAction(
            $action,
            $modelInfo['model'],
            $data,
            $request->user()
        );
    }

    /**
     * Determine if we should skip logging for this request
     */
    private function shouldSkipLogging(Request $request): bool
    {
        $skipRoutes = [
            'admin.dashboard',
            'admin.activity-logs.index',
            'admin.activity-logs.show',
        ];

        $skipPaths = [
            '/admin/activity-logs',
            '/admin/dashboard',
        ];

        // Skip if route is in skip list
        if (in_array($request->route()?->getName(), $skipRoutes)) {
            return true;
        }

        // Skip if path starts with skip paths
        foreach ($skipPaths as $path) {
            if (str_starts_with($request->path(), ltrim($path, '/'))) {
                return true;
            }
        }

        // Skip GET requests to index pages (viewing lists)
        if ($request->method() === 'GET' && str_ends_with($request->path(), '/admin')) {
            return true;
        }

        return false;
    }

    /**
     * Determine the action based on the request
     */
    private function determineAction(Request $request): string
    {
        $method = $request->method();
        $routeName = $request->route()?->getName();

        // Map HTTP methods to actions
        $methodActions = [
            'POST' => 'created',
            'PUT' => 'updated',
            'PATCH' => 'updated',
            'DELETE' => 'deleted',
        ];

        if (isset($methodActions[$method])) {
            return $methodActions[$method];
        }

        // For GET requests, try to determine from route name
        if ($method === 'GET') {
            if (str_contains($routeName, '.show')) {
                return 'viewed';
            }
            if (str_contains($routeName, '.edit')) {
                return 'accessed_edit_form';
            }
            if (str_contains($routeName, '.create')) {
                return 'accessed_create_form';
            }
        }

        // Special actions based on route patterns
        if (str_contains($routeName, 'export')) {
            return 'exported';
        }
        if (str_contains($routeName, 'import')) {
            return 'imported';
        }
        if (str_contains($routeName, 'activate')) {
            return 'activated';
        }
        if (str_contains($routeName, 'deactivate')) {
            return 'deactivated';
        }

        return 'accessed';
    }

    /**
     * Extract model information from the request
     */
    private function extractModelInfo(Request $request): array
    {
        $routeName = $request->route()?->getName();
        $parameters = $request->route()?->parameters() ?? [];

        // Try to find model from route parameters
        foreach ($parameters as $key => $value) {
            if (is_object($value) && method_exists($value, 'getKey')) {
                return [
                    'model' => $value,
                    'type' => get_class($value),
                    'id' => $value->getKey(),
                ];
            }
        }

        // Try to determine model type from route name
        $modelMappings = [
            'products' => 'App\\Models\\Product',
            'categories' => 'App\\Models\\Category',
            'brands' => 'App\\Models\\Brand',
            'orders' => 'App\\Models\\Order',
            'customers' => 'App\\Models\\User',
            'users' => 'App\\Models\\User',
            'coupons' => 'App\\Models\\Coupon',
            'pages' => 'App\\Models\\Page',
            'faqs' => 'App\\Models\\FAQ',
            'settings' => 'App\\Models\\Setting',
            'roles' => 'App\\Models\\Role',
            'shipping-methods' => 'App\\Models\\ShippingMethod',
            'payment-methods' => 'App\\Models\\PaymentMethod',
        ];

        foreach ($modelMappings as $route => $modelClass) {
            if (str_contains($routeName, $route)) {
                // Try to get ID from parameters
                $id = $parameters['id'] ?? $parameters[$route] ?? null;
                
                if ($id && class_exists($modelClass)) {
                    try {
                        $model = $modelClass::find($id);
                        if ($model) {
                            return [
                                'model' => $model,
                                'type' => $modelClass,
                                'id' => $id,
                            ];
                        }
                    } catch (\Exception $e) {
                        // Continue if model not found
                    }
                }

                return [
                    'model' => null,
                    'type' => $modelClass,
                    'id' => $id,
                ];
            }
        }

        return [
            'model' => null,
            'type' => null,
            'id' => null,
        ];
    }

    /**
     * Sanitize request parameters for logging
     */
    private function sanitizeParameters(array $parameters): array
    {
        // Remove sensitive data
        $sensitiveKeys = [
            'password',
            'password_confirmation',
            '_token',
            '_method',
            'current_password',
            'api_key',
            'secret',
            'token',
        ];

        foreach ($sensitiveKeys as $key) {
            if (isset($parameters[$key])) {
                $parameters[$key] = '[HIDDEN]';
            }
        }

        // Limit parameter size to prevent huge logs
        array_walk_recursive($parameters, function (&$value) {
            if (is_string($value) && strlen($value) > 500) {
                $value = substr($value, 0, 500) . '... [TRUNCATED]';
            }
        });

        return $parameters;
    }
}