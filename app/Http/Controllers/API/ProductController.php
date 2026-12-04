<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Étape 12 : index() initial
    //   return ProductResource::collection(Product::with('category')->paginate(10));
    // Étape 17 : remplacé par la version avec recherche, tri et pagination
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->search($request->query('q'))
            ->orderBy($request->query('sort', 'name'))
            ->paginate($request->query('per_page', 15));
        return ProductResource::collection($products);
    }

    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());
        return new ProductResource($product);
    }

    public function show(Product $product)
    {
        $product->load('category');
        return new ProductResource($product);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());
        return new ProductResource($product);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->noContent();
    }
}
