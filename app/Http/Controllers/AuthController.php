<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Categore;

class AuthController extends Controller
{

    // Login formasi
    public function showLoginForm()
    {
        $categories = Categore::all();
        return view('auth.login', compact('categories'));
    }

    // Ro'yhatdan o'tish formasi
    public function showRegisterForm()
    {
        $categories = Categore::all();
        return view('auth.login', compact('categories'));
    }

    // Ma'lumotlarni saqlash
    public function storeUser(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ]);

        User::create([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->back()->with('success', 'Ro‘yxatdan muvaffaqiyatli o‘tdingiz!');
    }

    // Admin panel uchun foydalanuvchilar jadvali
    public function users()
    {
        $users = User::orderBy('id','desc')->get();
        return view('admin.users', compact('users'));
    }
}


