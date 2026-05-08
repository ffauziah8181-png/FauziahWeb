<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // Menampilkan semua item (beserta info kategorinya)
    public function index()
    {
        $items = Item::with('category')->get();
        return response()->json($items);
    }

    // Menambah item baru
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer'
        ]);

        $item = Item::create($request->all());
        return response()->json($item, 201);
    }

    // Menampilkan satu item detail
    public function show(Item $item)
    {
        return response()->json($item->load('category'));
    }

    // Mengubah data item
    public function update(Request $request, Item $item)
    {
        $item->update($request->all());
        return response()->json($item);
    }

    // Menghapus item
    public function destroy(Item $item)
    {
        $item->delete();
        return response()->json(['message' => 'Item berhasil dihapus']);
    }
}