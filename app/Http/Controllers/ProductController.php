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
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    // Method Injection (Request + MetricsService)
    public function store(Request $request, MetricsService $metrics)
    {
        // 1. Request Handling & Validation
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        // 2. Dependency execution
        $metrics->track('product_created');

        // 3. JSON Response (API style)
        return response()->json([
            'message' => 'Product created successfully!',
            'data' => $validated
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */

    // Method Spoofing Update Action
    public function update(Request $request, $id)
    {
        return response()->json([
            'message' => "Product {$id} updated via PUT request!",
            'updated_data' => $request->all()
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
