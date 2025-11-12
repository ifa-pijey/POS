<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'mainImage', 'baseUnit'])->get();
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_code' => 'required|unique:products,product_code',
            'name' => 'required',
            'slug' => 'required|unique:products,slug',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $product = Product::create($request->except('image'));

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('image'), $filename);

            ProductImage::create([
                'product_id' => $product->id,
                'image' => $filename,
                'description' => 'Main image',
                'sort_order' => 1
            ]);
        }

        return response()->json([
            'success' => 'Produk berhasil ditambahkan!',
            'product' => $product->load(['category', 'mainImage', 'baseUnit'])
        ]);
    }
    public function show(Product $product)
    {
        return response()->json($product->load(['category', 'mainImage', 'baseUnit']));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'product_code' => 'required|unique:products,product_code,' . $product->id,
            'name' => 'required',
            'slug' => 'required|unique:products,slug,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $product->update($request->except('image'));

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = \Illuminate\Support\Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('image'), $filename);

            $image = $product->mainImage;
            if ($image) {
                $oldPath = public_path('image/' . $image->image);
                if (file_exists($oldPath)) unlink($oldPath);

                $image->update(['image' => $filename]);
            } else {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $filename,
                    'description' => 'Main image',
                    'sort_order' => 1
                ]);
            }
        }

        return response()->json([
            'success' => 'Produk berhasil diperbarui!',
            'product' => $product->load(['category', 'mainImage', 'baseUnit'])
        ]);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['success' => 'Produk berhasil dihapus!']);
    }
}
