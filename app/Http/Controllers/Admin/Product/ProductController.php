<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Http\Filters\ProductFilter;
use App\Http\Requests\Admin\Product\IndexProductRequest;
use App\Http\Requests\Admin\Product\StoreProductRequest;
use App\Http\Requests\Admin\Product\UpdateProductRequest;
use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Product\ProductResource;
use App\Models\Category;
use App\Models\Image;
use App\Models\Product;
use App\Services\CategoryService;
use App\Services\ProductService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexProductRequest $request)
    {
        $data = $request->validated();
        $products = Product::filter($data)->orderByDesc('created_at')->paginate($data['per_page'], ['*'], 'page', $data['page']);
        $products = ProductResource::collection($products);
        if ($request->wantsJson()) {
            return $products;
        }

        return inertia('Admin/Product/Index', compact('products'));
//        return ProductResource::collection($products)->resolve();
    }


    public function create()
    {
        $categories = Category::all();
        $categories = CategoryResource::collection($categories)->resolve();
        return inertia('Admin/Product/Create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $data = $request->validationData();
        $product = Product::create($data['product']);
        foreach ($data['images'] as $image) {
            $path = Storage::disk('public')->put('/images', $image);
            Image::create([
                'path' => $path,
                'product_id' => $product->id
            ]);
        }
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
        $categories = Category::all();
        $categories = CategoryResource::collection($categories)->resolve();
        return inertia('Admin/Product/Edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validationData();
        $product->update($data['product']);
        foreach ($data['images'] as $image) {
            $path = Storage::disk('public')->put('/images', $image);
            Image::updateOrCreate([
                'path' => $path,
                'product_id' => $product->id
            ]);
        }
        $product = $product->fresh();
        return ProductResource::make($product)->resolve();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
        Storage::disk('public')->delete($image->path);
            $image->delete();
        }
        $product->delete();
        return response(Response::HTTP_OK);
    }

}
