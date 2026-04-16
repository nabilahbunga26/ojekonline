<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GeneralSettings extends Model
{
    protected $fillable = [
        'logo',
        'brand_name',
        'map',
        'alamat',
        'jam_operasional',
        'no_whatsapp',
        'theme_color'
    ];


    /**
     * Boot function dari model.
     */
    protected static function boot()
    {
        parent::boot();

        // Menghapus logo lama saat update
        static::updating(function ($settings) {
            if ($settings->isDirty('logo') && $settings->getOriginal('logo')) {
                Storage::disk('public')->delete($settings->getOriginal('logo'));
            }
        });

        // Menghapus logo saat record dihapus
        static::deleting(function ($settings) {
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }
        });
    }

    public static function getSettings()
    {
        return self::first();
    }
}