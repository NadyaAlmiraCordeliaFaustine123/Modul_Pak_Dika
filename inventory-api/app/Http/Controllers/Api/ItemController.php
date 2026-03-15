<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;

class ItemController extends Controller
{
    // List semua item dengan search & relasi category
    public function index(Request $request)
    {
        $query = Item::with('category');

        // Search by name
        if ($request->has('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        return $query->get();
    }

    // Tampilkan 1 item
    public function show($id)
    {
        return Item::with('category')->findOrFail($id);
    }

    // Buat item baru dengan upload image
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            // Buat folder otomatis kalau belum ada
            $destinationPath = public_path('images/items');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
        }

        $item = Item::create([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'stock'       => $request->stock,
            'image'       => $imageName
        ]);

        return response()->json($item, 201);
    }

    // Update item (bisa sekaligus update image)
    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            // Buat folder otomatis kalau belum ada
            $destinationPath = public_path('images/items');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
            $item->image = $imageName;
        }

        $item->update($request->only(['category_id', 'name', 'stock']));

        return response()->json($item);
    }

    // Hapus item
    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return response()->json([
            'message' => 'Item deleted'
        ]);
    }
}