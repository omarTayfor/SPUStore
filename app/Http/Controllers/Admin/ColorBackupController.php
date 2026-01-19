<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ColorBackup;
use Illuminate\Http\Request;

class ColorBackupController extends Controller
{
    /**
     * Display a listing of color backups
     */
    public function index()
    {
        $backups = ColorBackup::getAll();
        
        return view('admin.color-backups.index', compact('backups'));
    }

    /**
     * Remove the specified color backup
     */
    public function destroy(ColorBackup $colorBackup)
    {
        try {
            $colorBackup->delete();
            
            return redirect()->route('admin.color-backups.index')
                ->with('success', 'تم حذف النسخة الاحتياطية بنجاح');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء حذف النسخة الاحتياطية: ' . $e->getMessage());
        }
    }

    /**
     * Clean old backups
     */
    public function cleanOld()
    {
        try {
            $deletedCount = ColorBackup::cleanOldBackups();
            
            return redirect()->route('admin.color-backups.index')
                ->with('success', "تم حذف {$deletedCount} نسخة احتياطية قديمة");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء تنظيف النسخ الاحتياطية القديمة: ' . $e->getMessage());
        }
    }
}
