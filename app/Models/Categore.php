<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categore extends Model
{
     // Jadval nomini aniq ko‘rsatish (Laravel convention bo‘yicha bu majburiy emas, lekin xavfsizlik uchun qo‘shdik)
    protected $table = 'categories';

    protected $fillable = ['name'];

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
