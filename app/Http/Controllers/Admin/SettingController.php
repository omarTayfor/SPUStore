<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class SettingController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index(): View
    {
        $settings = $this->settingService->getSiteSettings();
        
        // Flatten the settings array for easier access in the view
        $flattenedSettings = [];
        foreach ($settings as $group => $groupSettings) {
            if (is_array($groupSettings) || $groupSettings instanceof \Illuminate\Support\Collection) {
                foreach ($groupSettings as $key => $value) {
                    $flattenedSettings[$key] = $value;
                }
            }
        }
        
        return view('admin.settings.index', compact('settings', 'flattenedSettings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'site_name' => 'nullable|string|max:255',
            'site_description' => 'nullable|string|max:500',
            'site_email' => 'nullable|email|max:255',
            'site_phone' => 'nullable|string|max:20',
            'site_address' => 'nullable|string|max:500',
            'currency_code' => 'required|string|max:3',
            'currency_symbol' => 'required|string|max:5',
            'facebook_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png|max:512',
        ]);

        // Prepare settings data
        $settings = $request->only([
            'site_name', 'site_description', 'site_email', 'site_phone', 'site_address',
            'currency_code', 'currency_symbol', 'facebook_url', 'twitter_url', 
            'instagram_url', 'youtube_url'
        ]);

        // Ensure empty strings are preserved (not converted to null)
        foreach ($settings as $key => $value) {
            if ($value === null) {
                $settings[$key] = '';
            }
        }

        // Enhanced validation using SettingService
        $validationErrors = $this->settingService->validateSettings($settings);
        if (!empty($validationErrors)) {
            $errorMessages = [];
            foreach ($validationErrors as $field => $errors) {
                $errorMessages = array_merge($errorMessages, $errors);
            }
            \Log::warning('Settings validation failed: ' . json_encode($validationErrors));
            return redirect()->route('admin.settings.index')
                ->withErrors($errorMessages)
                ->withInput();
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            try {
                $logoPath = $this->settingService->uploadLogo($request->file('logo'));
                $settings['site_logo'] = $logoPath;
                $settings['logo'] = $logoPath; // Also save as 'logo' for compatibility
            } catch (\Exception $e) {
                \Log::error('Logo upload failed: ' . $e->getMessage());
                return redirect()->route('admin.settings.index')
                    ->with('error', 'حدث خطأ أثناء رفع الشعار: ' . $e->getMessage())
                    ->withInput();
            }
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            try {
                $faviconPath = $this->settingService->uploadFavicon($request->file('favicon'));
                $settings['site_favicon'] = $faviconPath;
            } catch (\Exception $e) {
                \Log::error('Favicon upload failed: ' . $e->getMessage());
                return redirect()->route('admin.settings.index')
                    ->with('error', 'حدث خطأ أثناء رفع الأيقونة: ' . $e->getMessage())
                    ->withInput();
            }
        }

        // Update settings using service
        $success = $this->settingService->updateSiteSettings($settings);

        if ($success) {
            // Apply settings immediately throughout the application
            $this->settingService->applySettingsImmediately();
            
            // Prepare success message
            $message = 'تم تحديث الإعدادات بنجاح وتطبيقها على الموقع فوراً';
            if ($request->hasFile('logo')) {
                $message .= ' (تم رفع الشعار)';
            }
            if ($request->hasFile('favicon')) {
                $message .= ' (تم رفع الأيقونة)';
            }
            
            return redirect()->route('admin.settings.index')
                ->with('success', $message);
        } else {
            \Log::error('Failed to update site settings');
            return redirect()->route('admin.settings.index')
                ->with('error', 'حدث خطأ أثناء تحديث الإعدادات. يرجى المحاولة مرة أخرى.')
                ->withInput();
        }
    }

    private function uploadFile(UploadedFile $file, string $folder): string
    {
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs("public/{$folder}", $filename);
        
        return str_replace('public/', '', $path);
    }

    public function clearCache(): RedirectResponse
    {
        $this->settingService->clearAllCache();

        return redirect()->route('admin.settings.index')
            ->with('success', 'تم مسح ذاكرة التخزين المؤقت بنجاح');
    }
}