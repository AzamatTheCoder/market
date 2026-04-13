<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categore;
use App\Models\Product;
use App\Models\Video;
use App\Models\Carousel;

class IndexController extends Controller
{
    // index
     public function index(){
        $categories = Categore::all();
        $products   = Product::latest()->get();
        $videos     = Video::latest()->get();
        $carousels  = Carousel::all();

        return view("index", compact('categories', 'products', 'videos', 'carousels'));
    }


    // dashboard
    public function dashboard()
    {
        return view("admin.dashboard");
    }
}
