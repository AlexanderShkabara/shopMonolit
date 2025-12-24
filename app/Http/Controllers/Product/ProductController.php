<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Product\IndexProductRequest;
use App\Http\Requests\Admin\Product\StoreProductRequest;
use App\Http\Requests\Admin\Product\UpdateProductRequest;
use App\Http\Resources\Product\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        $products = ProductResource::collection($products)->resolve();
        $total = auth()->user()->totalInCart;
        $amount = auth()->user()->amountInCart;
        $balance = auth()->user()->profile->balance;
        return inertia('Product/Index', compact('products', 'total', 'amount', 'balance'));
//        return ProductResource::collection($products)->resolve();
    }


    public function create()
    {
        return inertia('Admin/Product/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $product = ProductService::store($data);
        return ProductResource::make($product);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product = ProductService::show($product);
        return ProductResource::make($product);
    }

    public function edit(Product $product)
    {
        return inertia('Admin/Product/Edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $product->update($data);
        $product = $product->fresh();
        return ProductResource::make($product)->resolve();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return response(Response::HTTP_OK);
    }

    public function reference()
    {

        return \response()->json([
            'total' => auth()->user()->totalInCart,
            'amount' => auth()->user()->amountInCart,
            'balance' => auth()->user()->profile->balance,
        ]);
    }
}
