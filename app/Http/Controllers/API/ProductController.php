<?php

namespace App\Http\Controllers\API;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
{
    return Product::all();
}

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreProductRequest $request)
{
    $product = Product::create($request->validated());
    return response()->json($product, 201);
}





    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, Product $product)
{
      $product->update($request->validated());
    return response()->json($product);
}

    /**
     * Remove the specified resource from storage.
     */
  public function destroy(Product $product)
{
    if ($product->orderItems()->exists()) {
        return response()->json(['error' => 'Product is used in orders'], 400);
    }

    $product->delete();
    return response()->json(['message' => 'Product deleted']);
}
}
