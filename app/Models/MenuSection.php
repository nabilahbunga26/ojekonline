<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MenuSection extends Model
{
    protected $fillable = [
        'name',
        'price',
        'description',
        'category',
        'image',
        'store_id'
    ];

    /**
     * Boot function dari model.
     */
    protected static function boot()
    {
        parent::boot();

        // Menghapus gambar lama saat update
        static::updating(function ($menu) {
            if ($menu->isDirty('image') && $menu->getOriginal('image')) {
                Storage::disk('public')->delete($menu->getOriginal('image'));
            }
        });

        // Menghapus gambar saat record dihapus
        static::deleting(function ($menu) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
        });
    }


    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}