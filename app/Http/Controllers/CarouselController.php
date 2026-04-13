<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carousel;

class CarouselController extends Controller
{
    // 📌 List
    public function index()
    {
        $carousels = Carousel::all();
        return view('admin.carousel.index', compact('carousels'));
    }

    // 📌 Create page
    public function create()
    {
        return view('admin.carousel.create');
    }

    // 📌 Store
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/carousel'), $imageName);

        Carousel::create([
            'image' => 'uploads/carousel/' . $imageName,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 1,
        ]);

        return redirect()
            ->route('admin.carousel.index')
            ->with('success', 'Carousel added successfully!');
    }

    // 📌 Edit page
    public function edit($id)
    {
        $carousel = Carousel::findOrFail($id);
        return view('admin.carousel.edit', compact('carousel'));
    }

    // 📌 Update
    public function update(Request $request, $id)
    {
        $carousel = Carousel::findOrFail($id);

        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 1,
        ];

        if ($request->hasFile('image')) {

            // eski rasmni o‘chirish
            if ($carousel->image && file_exists(public_path($carousel->image))) {
                unlink(public_path($carousel->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/carousel'), $imageName);
            $data['image'] = 'uploads/carousel/' . $imageName;
        }

        $carousel->update($data);

        return redirect()
            ->route('admin.carousel.index')
            ->with('success', 'Carousel updated successfully!');
    }

    // 📌 Delete
    public function delete($id)
    {
        $carousel = Carousel::findOrFail($id);

        if ($carousel->image && file_exists(public_path($carousel->image))) {
            unlink(public_path($carousel->image));
        }

        $carousel->delete();

         return redirect()->route('admin.carousel.index')->with('success', 'Carousel deleted successfully');
    }
}
