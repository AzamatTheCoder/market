<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Categore;
use App\Models\Product;
use App\Models\Video;
use App\Models\Carousel;
use App\Models\Order;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Admin login sahifa
    public function loginPage()
    {
        return view('admin.login');
    }

    // Admin login tekshiruv
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = Admin::where('username', $request->username)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->with('error', 'Login yoki parol noto‘g‘ri!');
        }

        // 🔐 FAQAT ADMIN SESSION
        session([
            'admin_logged_in' => true,
            'admin_id'        => $admin->id,
            'admin_username'  => $admin->username,
        ]);

        return redirect()->route('admin.dashboard');
    }

    // Admin dashboard
    public function dashboard(){
        $products =Product::count();
        $categore = Categore::count();
        $video = Video::count();
        $order = Order::count();
        return view('admin.dashboard',compact('products','categore','video','order'));
    }

    // Admin logout
    public function logout()
    {
        session()->forget([
            'admin_logged_in',
            'admin_id',
            'admin_username',
        ]);

        return redirect()->route('admin.login');
    }

    
}
