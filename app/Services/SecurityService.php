<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SecurityService
{
    const MAX_LOGIN_ATTEMPTS = 5;
    const LOCKOUT_DURATION = 900; // 15 minutes
    const SUSPICIOUS_ACTIVITY_THRESHOLD = 10;

    /**
     * Check for suspicious login attempts
     */
    public function checkSuspiciousActivity(Request $request): bool
    {
        $ip = $request->ip();
        $cacheKey = "suspicious_activity_{$ip}";
        
        $attempts = Cache::get($cacheKey, 0);
        
        if ($attempts >= self::SUSPICIOUS_ACTIVITY_THRESHOLD) {
            $this->logSecurityEvent('suspicious_activity_detected', [
                'ip' => $ip,
                'attempts' => $attempts,
                'user_agent' => $request->userAgent()
            ]);
            
            return true;
        }
        
        return false;
    }

    /**
     * Record failed login attempt
     */
    public function recordFailedLogin(Request $request, string $email = null): void
    {
        $ip = $request->ip();
        $cacheKey = "failed_login_{$ip}";
        
        $attempts = Cache::get($cacheKey, 0) + 1;
        Cache::put($cacheKey, $attempts, self::LOCKOUT_DURATION);
        
        // Also track by email if provided
        if ($email) {
            $emailCacheKey = "failed_login_email_{$email}";
            $emailAttempts = Cache::get($emailCacheKey, 0) + 1;
            Cache::put($emailCacheKey, $emailAttempts, self::LOCKOUT_DURATION);
        }
        
        $this->logSecurityEvent('failed_login_attempt', [
            'ip' => $ip,
            'email' => $email,
            'attempts' => $attempts,
            'user_agent' => $request->userAgent()
        ]);
        
        // Track suspicious activity
        $suspiciousCacheKey = "suspicious_activity_{$ip}";
        $suspiciousAttempts = Cache::get($suspiciousCacheKey, 0) + 1;
        Cache::put($suspiciousCacheKey, $suspiciousAttempts, 3600); // 1 hour
    }

    /**
     * Check if IP is locked out
     */
    public function isLockedOut(Request $request, string $email = null): bool
    {
        $ip = $request->ip();
        $ipAttempts = Cache::get("failed_login_{$ip}", 0);
        
        if ($ipAttempts >= self::MAX_LOGIN_ATTEMPTS) {
            return true;
        }
        
        if ($email) {
            $emailAttempts = Cache::get("failed_login_email_{$email}", 0);
            if ($emailAttempts >= self::MAX_LOGIN_ATTEMPTS) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Clear failed login attempts after successful login
     */
    public function clearFailedAttempts(Request $request, string $email = null): void
    {
        $ip = $request->ip();
        Cache::forget("failed_login_{$ip}");
        
        if ($email) {
            Cache::forget("failed_login_email_{$email}");
        }
    }

    /**
     * Validate password strength
     */
    public function validatePasswordStrength(string $password): array
    {
        $errors = [];
        
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long';
        }
        
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter';
        }
        
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain at least one lowercase letter';
        }
        
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one number';
        }
        
        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            $errors[] = 'Password must contain at least one special character';
        }
        
        // Check against common passwords
        if ($this->isCommonPassword($password)) {
            $errors[] = 'Password is too common, please choose a stronger password';
        }
        
        return $errors;
    }

    /**
     * Generate secure random token
     */
    public function generateSecureToken(int $length = 32): string
    {
        return Str::random($length);
    }

    /**
     * Hash sensitive data
     */
    public function hashSensitiveData(string $data): string
    {
        return Hash::make($data);
    }

    /**
     * Sanitize input data
     */
    public function sanitizeInput(string $input): string
    {
        // Remove potentially dangerous characters
        $input = strip_tags($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        
        // Remove SQL injection patterns
        $patterns = [
            '/(\s*(union|select|insert|update|delete|drop|create|alter|exec|execute)\s+)/i',
            '/(\s*(or|and)\s+\d+\s*=\s*\d+)/i',
            '/(\s*;\s*)/i'
        ];
        
        foreach ($patterns as $pattern) {
            $input = preg_replace($pattern, '', $input);
        }
        
        return trim($input);
    }

    /**
     * Check for XSS attempts
     */
    public function detectXSS(string $input): bool
    {
        $xssPatterns = [
            '/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/mi',
            '/javascript:/i',
            '/on\w+\s*=/i',
            '/<iframe/i',
            '/<object/i',
            '/<embed/i',
            '/eval\s*\(/i',
            '/expression\s*\(/i'
        ];
        
        foreach ($xssPatterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Log security events
     */
    public function logSecurityEvent(string $event, array $data = []): void
    {
        Log::channel('security')->warning("Security Event: {$event}", [
            'event' => $event,
            'data' => $data,
            'timestamp' => now()->toISOString(),
            'server' => request()->server()
        ]);
    }

    /**
     * Get security statistics
     */
    public function getSecurityStats(): array
    {
        // This would typically come from a database or log analysis
        return [
            'failed_login_attempts_today' => $this->getFailedLoginAttemptsToday(),
            'blocked_ips_count' => $this->getBlockedIPsCount(),
            'suspicious_activities_today' => $this->getSuspiciousActivitiesToday(),
            'xss_attempts_blocked' => $this->getXSSAttemptsBlocked(),
        ];
    }

    /**
     * Check if password is commonly used
     */
    private function isCommonPassword(string $password): bool
    {
        $commonPasswords = [
            'password', '123456', '123456789', 'qwerty', 'abc123',
            'password123', 'admin', 'letmein', 'welcome', 'monkey',
            '1234567890', 'password1', '123123', 'admin123'
        ];
        
        return in_array(strtolower($password), $commonPasswords);
    }

    /**
     * Get failed login attempts for today
     */
    private function getFailedLoginAttemptsToday(): int
    {
        // This would typically query logs or database
        return Cache::get('daily_failed_logins_' . now()->format('Y-m-d'), 0);
    }

    /**
     * Get count of currently blocked IPs
     */
    private function getBlockedIPsCount(): int
    {
        // This would typically query a database of blocked IPs
        return 0; // Placeholder
    }

    /**
     * Get suspicious activities for today
     */
    private function getSuspiciousActivitiesToday(): int
    {
        return Cache::get('daily_suspicious_activities_' . now()->format('Y-m-d'), 0);
    }

    /**
     * Get XSS attempts blocked today
     */
    private function getXSSAttemptsBlocked(): int
    {
        return Cache::get('daily_xss_attempts_' . now()->format('Y-m-d'), 0);
    }

    /**
     * Increment daily security counter
     */
    public function incrementDailyCounter(string $type): void
    {
        $key = "daily_{$type}_" . now()->format('Y-m-d');
        $current = Cache::get($key, 0);
        Cache::put($key, $current + 1, now()->endOfDay());
    }
}