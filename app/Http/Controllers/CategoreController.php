<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categore;

class CategoreController extends Controller
{
    // Kategoriyalar ro'yxati
    public function index() {
        $categories = Categore::all();
        return view("admin.categories.index", compact('categories'));
    }

    // Yangi forma
    public function create() {
        return view("admin.categories.create");
    }

    // Saqlash
    public function store(Request $request) {
        $request->validate([
            "name" => "required|string|max:255",
        ]);

        Categore::create([
            "name" => $request->name
        ]);

        return redirect()->route("admin.categories.index")
                         ->with('success', 'Kategoriya qo‘shildi!');
    }

    // O'chirish
    public function delete($id) {
        $categore = Categore::findOrFail($id);
        $categore->delete();

        return redirect()->route("admin.categories.index")
                         ->with('success', 'Kategoriya o‘chirildi!');
    }

    // Tahrirlash
    public function edit($id) {
        $categore = Categore::findOrFail($id);
        return view("admin.categories.edit", compact('categore'));
    }

    // Yangilash
    public function update(Request $request, $id) {
        $categore = Categore::findOrFail($id);

        $request->validate([
            "name" => "required|string|max:255",
        ]);

        $categore->update([
            "name" => $request->name
        ]);

        return redirect()->route("admin.categories.index")
                         ->with('success', 'Kategoriya yangilandi!');
    }
}
