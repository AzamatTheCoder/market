<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Mass assignment uchun maydonlar
    protected $fillable = [
        'name',
        'price',
        'image',
        'short_text',
        'discount_percent',
        'in_stock',
        'category_id', // kategoriya bilan bog‘lash uchun
    ];

    // ============================
    // Kategoriya bilan relationship
    // ============================
    public function category()
    {
        return $this->belongsTo(Categore::class, 'category_id');
    }

    // ============================
    // Final narxni avtomatik hisoblash
    // ============================
    public function getFinalPriceAttribute()
    {
        if ($this->discount_percent) {
            return $this->price - ($this->price * $this->discount_percent / 100);
        }

        return $this->price;
    }

    // ============================
    // Mahsulot mavjudligi
    // ============================
    public function getStatusAttribute()
    {
        return $this->in_stock ? "Mavjud" : "Mavjud emas";
    }
}
