<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Services\MetricsService;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activeProducts = Product::where('is_active', true)
            ->orderBy('price', 'desc')
            ->take(10)
            ->get();

        return response()->json([
            'products' => $activeProducts,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, MetricsService $metrics)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:products,slug',
            'price' => 'required|numeric',
        ]);

        $product = Product::create($validated);
        $metrics->track('product_created');

        return response()->json([
            'message' => 'Product created successfully!',
            'data' => $product
        ], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->all());

        return response()->json([
            'message' => "Product {$id} updated successfully!",
            'updated_data' => $product
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete(); // Soft delete perform karega

        return response()->json([
            'message' => 'Product soft-deleted successfully!'
        ]);
    }

    /**
     * Eloquent Fundamentals Demo Method
     */
    
    public function runEloquentDemo()
    {
        // 1. Mass Assignment
        $product = Product::create([
            'name' => 'Mechanical Keyboard',
            'slug' => 'mech-keyboard-' . time(),
            'price' => 120.50,
            'is_active' => true,
        ]);

        // 2. Querying using Local Scope & findOrFail
        $activeProducts = Product::active()->where('price', '>', 50)->get();
        $singleProduct = Product::findOrFail($product->id);

        // 3. Chunking Example (Memory efficient for large datasets)
        Product::active()->chunk(50, function ($products) {
            foreach ($products as $item) {
            }
        });

        // 4. Soft Delete Execution
        $singleProduct->delete();

        // 5. Fetching Soft Deleted Records & Restore
        $trashedProduct = Product::onlyTrashed()->find($product->id);
        $trashedProduct->restore(); // deleted_at null ho jayega

        return response()->json([
            'message' => 'Eloquent Demo executed successfully!',
            'active_count' => $activeProducts->count(),
            'restored_product' => $trashedProduct
        ]);
    }
}