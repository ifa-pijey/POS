<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('category')->orderBy('created_at', 'desc')->get();
        $categories = \App\Models\CustomerCategory::all();

        return view('customers.index', compact('customers', 'categories'));
    }

    // ✅ TAMBAHKAN METHOD INI
    public function show($id)
    {
        try {
            $customer = Customer::with('category')->findOrFail($id);
            
            return response()->json([
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone,
                'customer_category_id' => $customer->customer_category_id,
                'category_name' => $customer->category->name ?? null
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Customer tidak ditemukan'], 404);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:50',
            'customer_category_id' => 'nullable|integer',
        ]);

        $customer = Customer::create($validated);
        
        // ✅ PERBAIKI RESPONSE FORMAT (sesuai dengan JavaScript)
        $customer->load('category'); // Load relasi category
        
        return response()->json([
            'success' => 'Customer berhasil ditambahkan',
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone,
                'customer_category_id' => $customer->customer_category_id,
                'category_name' => $customer->category->name ?? null
            ]
        ]);
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:50',
            'customer_category_id' => 'nullable|integer',
        ]);

        $customer->update($validated);
        
        // ✅ PERBAIKI RESPONSE FORMAT
        $customer->load('category');
        
        return response()->json([
            'success' => 'Customer berhasil diupdate',
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone,
                'customer_category_id' => $customer->customer_category_id,
                'category_name' => $customer->category->name ?? null
            ]
        ]);
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return response()->json(['success' => 'Customer berhasil dihapus']);
    }
}