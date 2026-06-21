<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Requests\StoreProductRequest;

class ProductController extends Controller
{
    // GET /api/products
    public function index()
    {
        return response()->json(Product::active()->paginate(100));
    }

    // GET /api/products/{id}
    public function show($id)
    {
        return response()->json(Product::findOrFail($id));
    }

    // GET /api/products/sku/{sku}
    public function findBySku($sku)
    {
        $product = Product::where('sku', $sku)->first();

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product);
    }

    // POST /api/products
    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());

        return response()->json([
            'message' => 'Product Created',
            'data'    => $product
        ], 201);
    }

    // PUT /api/products/{id}
    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->update($request->only([
            'sku', 'name', 'category', 'brand',
            'buy_price', 'sell_price', 'unit'
        ]));

        return response()->json([
            'message' => 'Product Updated',
            'data'    => $product
        ]);
    }

    // DELETE /api/products/{id}
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return response()->json(['message' => 'Product Deleted']);
    }
}
