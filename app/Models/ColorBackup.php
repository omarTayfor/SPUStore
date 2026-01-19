<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ColorBackup extends Model
{
    protected $fillable = [
        'backup_name',
        'description',
        'colors',
        'metadata'
    ];

    protected $casts = [
        'colors' => 'array',
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Get all backups ordered by creation date
     */
    public static function getAll(): \Illuminate\Database\Eloquent\Collection
    {
        return static::orderBy('created_at', 'desc')->get();
    }

    /**
     * Get recent backups (last 30 days)
     */
    public static function getRecent(): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('created_at', '>=', now()->subDays(30))
                    ->orderBy('created_at', 'desc')
                    ->get();
    }

    /**
     * Clean old backups (older than 90 days)
     */
    public static function cleanOldBackups(): int
    {
        return static::where('created_at', '<', now()->subDays(90))->delete();
    }
}
