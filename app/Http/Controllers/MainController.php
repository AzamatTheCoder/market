<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Video;
use App\Models\Carousel;
use App\Models\Categore;


class MainController extends Controller
{
    // ============================
    // ASOSIY SAHIFA
    // ============================
   public function index()
{
    $categories = Categore::all();
    $products   = Product::latest()->get();
    $videos     = Video::latest()->get();
    $carousels  = Carousel::all();

  
    return view("index", compact(
        "categories",
        "products",
        "videos",
        "carousels",
      
    ));
}


    // ============================
    // KATEGORIYA BO'YICHA MAHSULOTLAR
    // ============================
    public function categoryProducts($id)
{
    $categories = Categore::findOrFail($id);
    $products = Product::where('category_id', $id)->latest()->get();

   

    return view('product', compact(
        'categories',
        'products',
    ));
}

    // ============================
    // MAHSULOTNI KO'RISH
    // ============================
    public function show($id)
    {
        $product    = Product::findOrFail($id);
        $categories = Categore::all();

        return view('show', compact('product', 'categories'));
    }

    // ============================
    // CART
    // ============================
    public function cart()
    {
        $categories = Categore::all();
        return view("cart", compact("categories"));
    }

    // ============================
    // LOGIN
    // ============================
    public function login()
    {
        $categories = Categore::all();
        return view("login", compact("categories"));
    }

    // ============================
    // MODAL
    // ============================
    public function modal()
    {
        $categories = Categore::all();
        return view("modal", compact("categories"));
    }

     public function orders()
    {
        $categories = Categore::all();
        return view("orders", compact("categories"));
    }
     public function search(Request $request)
    {
        $query = $request->input('q');

        if (!$query) {
            return redirect()->back();
        }

        $products = Product::where('name', 'LIKE', "%{$query}%")
                           ->orWhere('short_text', 'LIKE', "%{$query}%")
                           ->orWhere('price', 'LIKE', "%{$query}%")
                           ->get();

        return view('search', compact('products', 'query'));
    }


   
}
