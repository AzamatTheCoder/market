<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory;

    // Qaysi ustunlar mass assignment uchun ruxsat berilgan
    protected $fillable = ['username', 'password'];

    // Passwordni JSON response da yashirish
    protected $hidden = ['password', 'remember_token'];

    // Agar kerak bo‘lsa timestamp ishlatish
    public $timestamps = true;
}
