<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required',
        ]);

        $category = Category::create($request->only('name', 'slug', 'description'));

        return response()->json([
            'success' => 'Kategori berhasil ditambahkan!',
            'category' => $category
        ]);
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required',
        ]);

        $category->update($request->only('name', 'slug', 'description'));

        return response()->json([
            'success' => 'Kategori berhasil diperbarui!',
            'category' => $category
        ]);
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json([
            'success' => 'Kategori berhasil dihapus!'
        ]);
    }

    public function show(Category $category)
    {
        return response()->json($category);
    }
}
