<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = trim($request->q);

        if (!$query) {
            return redirect()->back();
        }

        $products = Product::where('name', 'like', "%{$query}%")
            ->orWhere('short_text', 'like', "%{$query}%")
            ->paginate(12)
            ->withQueryString();

        return view('search', compact('products', 'query'));
    }
}
