<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Categore;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // ============================
    // LIST
    // ============================
    public function index(Request $request)
    {
        $products = Product::latest()->get();
        $categories = Categore::all();

        return view('admin.product.index', compact('products', 'categories'));
    }

    // ============================
    // CREATE FORM
    // ============================
    public function create()
    {
        $categories = Categore::all();
        return view('admin.product.create', compact('categories'));
    }

    // ============================
    // STORE
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|mimes:jpg,jpeg,png',
            'short_text' => 'nullable|string|max:255',
            'discount_percent' => 'nullable|integer|min:1|max:90',
            'in_stock' => 'required|boolean',
        ]);

        $imagePath = $request->file('image')->store('product', 'public');

        Product::create([
            'name' => $request->name,
            'price' => $request->in_stock ? $request->price : null,
            'category_id' => $request->category_id,
            'image' => $imagePath,
            'short_text' => $request->short_text,
            'discount_percent' => $request->discount_percent,
            'in_stock' => $request->in_stock,
        ]);

        return redirect()->route('admin.product.index')
            ->with('success', 'Mahsulot muvaffaqiyatli qo‘shildi!');
    }

    // ============================
    // EDIT
    // ============================
    public function edit(Product $product)
    {
        $categories = Categore::all();
        return view('admin.product.edit', compact('product', 'categories'));
    }

    // ============================
    // UPDATE
    // ============================
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'short_text' => 'nullable|string|max:255',
            'discount_percent' => 'nullable|integer|min:1|max:90',
            'in_stock' => 'required|boolean',
        ]);

        $data = $request->only([
            'name',
            'category_id',
            'short_text',
            'discount_percent',
            'in_stock',
        ]);

        $data['price'] = $request->in_stock ? $request->price : null;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('product', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.product.index')
            ->with('success', 'Mahsulot yangilandi!');
    }

    // ============================
    // DELETE
    // ============================
    public function delete(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.product.index')
            ->with('success', 'Mahsulot o‘chirildi!');
    }
}
