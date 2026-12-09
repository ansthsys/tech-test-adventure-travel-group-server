<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query("search");
        $filter = $request->query("filter");

        $products = Product::when($search, function ($builder) use ($search) {
            return $builder->where(DB::raw('LOWER(name)'), 'like', "%" . Str::lower($search) . "%");
        })->when($filter, function ($builder) use ($filter) {
            return $builder->where('category_id', $filter);
        })->get();

        return response([
            "message" => "Get all products",
            "data" => $products,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $created = Product::create([
            "category_id" => $request->category_id,
            "name" => $request->name,
            "stock" => $request->stock,
            "price" => $request->price,
            "description" => $request->description,
            "image_url" => $request->image_url,
        ]);

        return response([
            "message" => "Product created",
            "data" => $created
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return response([
            "message" => "Get product",
            "data" => $product
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update([
            "category_id" => $request->category_id ?? $product->category_id,
            "name" => $request->name ?? $product->name,
            "stock" => $request->stock ?? $product->stock,
            "price" => $request->price ?? $product->price,
            "description" => $request->description ?? $product->description,
            "image_url" => $request->image_url ?? $product->image_url,
        ]);

        return response([
            "message" => "Product updated",
            "data" => $product
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return response([
            "message" => "Product deleted",
        ], 200);
    }
}
