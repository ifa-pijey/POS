<?php

namespace App\Http\Controllers;

use App\Models\ProductUnit;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ProductUnitController extends Controller
{
    public function index()
    {
        return view('product_units.index');
    }

    public function getData()
    {
        $query = ProductUnit::with(['product', 'unit'])->select('product_units.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('product', fn($row) => $row->product->name ?? '-')
            ->addColumn('unit', fn($row) => $row->unit->name ?? '-')
            ->addColumn('is_base', fn($row) => $row->is_base ? 'Yes' : 'No')
            ->addColumn('action', function ($row) {
                return '
                    <a href="' . route('product_units.edit', $row->id) . '" class="btn btn-warning btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm" onclick="deleteData(' . $row->id . ')">Hapus</button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        $products = Product::all();
        $units = Unit::all();
        return view('product_units.create', compact('products', 'units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'unit_id' => 'required|exists:units,id',
            'conversion_factor' => 'required|numeric|min:1',
            'purchase_price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'price_before_discount' => 'required|numeric|min:0',
            'is_base' => 'boolean',
            'note' => 'nullable|string',
        ]);

        ProductUnit::create($validated);
        return response()->json(['success' => true]);
    }

    public function edit(ProductUnit $productUnit)
    {
        $products = Product::all();
        $units = Unit::all();
        return view('product_units.edit', compact('productUnit', 'products', 'units'));
    }

    public function update(Request $request, ProductUnit $productUnit)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'unit_id' => 'required|exists:units,id',
            'conversion_factor' => 'required|numeric|min:1',
            'purchase_price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'price_before_discount' => 'required|numeric|min:0',
            'is_base' => 'boolean',
            'note' => 'nullable|string',
        ]);

        $productUnit->update($validated);
        return response()->json(['success' => true]);
    }

    public function destroy(ProductUnit $productUnit)
    {
        $productUnit->delete();
        return response()->json(['success' => true]);
    }
}
