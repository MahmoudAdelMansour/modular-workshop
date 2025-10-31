<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductsRequest;
use App\Http\Resources\ProductsResource;
use Product;

class ProductsController extends Controller
{
    public function index()
    {
        return ProductsResource::collection(Product::all());
    }

    public function store(ProductsRequest $request)
    {
        return new ProductsResource(Product::create($request->validated()));
    }

    public function show(Product $products)
    {
        return new ProductsResource($products);
    }

    public function update(ProductsRequest $request, Product $products)
    {
        $products->update($request->validated());

        return new ProductsResource($products);
    }

    public function destroy(Product $products)
    {
        $products->delete();

        return response()->json();
    }
}
