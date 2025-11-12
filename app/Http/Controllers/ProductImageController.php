<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function index()
    {
        $images = ProductImage::with('product')->get();
        return view('product-images.index', compact('images'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        // ✅ Upload gambar ke storage
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('product-images', 'public');
        }

        ProductImage::create($validated);

        return redirect()->back()->with('success', 'Product image added!');
    }

    public function update(Request $request, ProductImage $productImage)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        // ✅ Jika ada gambar baru, hapus yang lama dan upload yang baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($productImage->image && Storage::disk('public')->exists($productImage->image)) {
                Storage::disk('public')->delete($productImage->image);
            }
            
            // Upload gambar baru
            $validated['image'] = $request->file('image')->store('product-images', 'public');
        }

        $productImage->update($validated);
        
        return redirect()->back()->with('success', 'Product image updated!');
    }

    public function destroy(ProductImage $productImage)
    {
        // ✅ Hapus file gambar dari storage sebelum hapus record
        if ($productImage->image && Storage::disk('public')->exists($productImage->image)) {
            Storage::disk('public')->delete($productImage->image);
        }
        
        $productImage->delete();
        
        return redirect()->back()->with('success', 'Product image deleted!');
    }
}