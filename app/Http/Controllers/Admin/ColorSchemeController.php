<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ColorScheme;
use App\Models\ColorBackup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ColorSchemeController extends Controller
{
    /**
     * Display color schemes management page
     */
    public function index()
    {
        $schemes = ColorScheme::getAll();
        $backups = ColorBackup::getRecent();
        
        return view('admin.color-schemes.index', compact('schemes', 'backups'));
    }

    /**
     * Show the form for creating a new color scheme
     */
    public function create()
    {
        $defaultColors = $this->getDefaultColors();
        return view('admin.color-schemes.create', compact('defaultColors'));
    }

    /**
     * Store a newly created color scheme
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|unique:color_schemes,name',
            'description' => 'nullable|string|max:255',
            'colors' => 'required|array',
            'colors.primary' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'colors.background' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'colors.text' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'colors.accent' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'colors.secondary' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'set_as_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $scheme = ColorScheme::create([
                'name' => $request->name,
                'description' => $request->description,
                'colors' => $request->colors,
                'metadata' => [
                    'created_by' => auth()->user()->name,
                    'created_at' => now()->toISOString(),
                    'version' => '1.0'
                ]
            ]);

            // Set as active if requested
            if ($request->boolean('set_as_active')) {
                $scheme->setActive();
            }

            return redirect()->route('admin.color-schemes.index')
                ->with('success', 'تم إنشاء نظام الألوان بنجاح');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء إنشاء نظام الألوان: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified color scheme
     */
    public function show(ColorScheme $colorScheme)
    {
        return view('admin.color-schemes.show', compact('colorScheme'));
    }

    /**
     * Show the form for editing the specified color scheme
     */
    public function edit(ColorScheme $colorScheme)
    {
        return view('admin.color-schemes.edit', compact('colorScheme'));
    }

    /**
     * Update the specified color scheme
     */
    public function update(Request $request, ColorScheme $colorScheme)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|unique:color_schemes,name,' . $colorScheme->id,
            'description' => 'nullable|string|max:255',
            'colors' => 'required|array',
            'colors.primary' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'colors.background' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'colors.text' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'colors.accent' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'colors.secondary' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Create backup before updating
            $colorScheme->createBackup(
                $colorScheme->name . ' - Backup ' . now()->format('Y-m-d H:i'),
                'Backup before update'
            );

            $colorScheme->update([
                'name' => $request->name,
                'description' => $request->description,
                'colors' => $request->colors,
                'metadata' => array_merge($colorScheme->metadata ?? [], [
                    'updated_by' => auth()->user()->name,
                    'updated_at' => now()->toISOString(),
                    'version' => '1.1'
                ])
            ]);

            // Regenerate CSS if this is the active scheme
            if ($colorScheme->is_active) {
                $colorScheme->generateCSS();
            }

            return redirect()->route('admin.color-schemes.index')
                ->with('success', 'تم تحديث نظام الألوان بنجاح');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء تحديث نظام الألوان: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Set a color scheme as active
     */
    public function setActive(ColorScheme $colorScheme)
    {
        try {
            $colorScheme->setActive();
            
            return redirect()->route('admin.color-schemes.index')
                ->with('success', 'تم تفعيل نظام الألوان بنجاح');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء تفعيل نظام الألوان: ' . $e->getMessage());
        }
    }

    /**
     * Delete a color scheme
     */
    public function destroy(ColorScheme $colorScheme)
    {
        try {
            // Don't allow deleting active scheme
            if ($colorScheme->is_active) {
                return redirect()->back()
                    ->with('error', 'لا يمكن حذف نظام الألوان النشط');
            }

            // Don't allow deleting default scheme
            if ($colorScheme->is_default) {
                return redirect()->back()
                    ->with('error', 'لا يمكن حذف نظام الألوان الافتراضي');
            }

            $colorScheme->delete();
            
            return redirect()->route('admin.color-schemes.index')
                ->with('success', 'تم حذف نظام الألوان بنجاح');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء حذف نظام الألوان: ' . $e->getMessage());
        }
    }

    /**
     * Create a backup of current colors
     */
    public function createBackup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'backup_name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $activeScheme = ColorScheme::getActive();
            if (!$activeScheme) {
                return redirect()->back()
                    ->with('error', 'لا يوجد نظام ألوان نشط لإنشاء نسخة احتياطية');
            }

            $activeScheme->createBackup($request->backup_name, $request->description);
            
            return redirect()->route('admin.color-schemes.index')
                ->with('success', 'تم إنشاء النسخة الاحتياطية بنجاح');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء إنشاء النسخة الاحتياطية: ' . $e->getMessage());
        }
    }

    /**
     * Restore from backup
     */
    public function restoreFromBackup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'backup_id' => 'required|exists:color_backups,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        try {
            $result = ColorScheme::restoreFromBackup($request->backup_id);
            
            if ($result) {
                return redirect()->route('admin.color-schemes.index')
                    ->with('success', 'تم استعادة النسخة الاحتياطية بنجاح');
            } else {
                return redirect()->back()
                    ->with('error', 'فشل في استعادة النسخة الاحتياطية');
            }

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء استعادة النسخة الاحتياطية: ' . $e->getMessage());
        }
    }

    /**
     * Preview color scheme
     */
    public function preview(ColorScheme $colorScheme)
    {
        return view('admin.color-schemes.preview', compact('colorScheme'));
    }

    /**
     * Validate color scheme
     */
    public function validateScheme(ColorScheme $colorScheme)
    {
        $errors = $colorScheme->validate();
        
        if (empty($errors)) {
            return response()->json([
                'success' => true,
                'message' => 'نظام الألوان صالح'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'errors' => $errors
            ]);
        }
    }

    /**
     * Get default colors
     */
    private function getDefaultColors(): array
    {
        return [
            'primary' => '#00095b',
            'primary_light' => '#1a1a7a',
            'primary_dark' => '#00042e',
            'background' => '#F8F9FA',
            'secondary' => '#E9ECEF',
            'text' => '#212529',
            'text_light' => '#6c757d',
            'text_muted' => '#868e96',
            'text_white' => '#ffffff',
            'accent' => '#FFC107',
            'accent_light' => '#ffd54f',
            'accent_dark' => '#ff8f00',
            'success' => '#28a745',
            'warning' => '#ffc107',
            'danger' => '#dc3545',
            'info' => '#17a2b8',
            'border' => '#dee2e6',
            'border_light' => '#e9ecef',
        ];
    }

    /**
     * Generate CSS for preview
     */
    public function generatePreviewCSS(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'colors' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ]);
        }

        try {
            // Create temporary scheme for preview
            $tempScheme = new ColorScheme([
                'name' => 'Preview',
                'colors' => $request->colors
            ]);
            
            $css = $tempScheme->buildCSS();
            
            return response()->json([
                'success' => true,
                'css' => $css
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
}
