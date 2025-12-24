<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Image\ImageResource;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'vendor_code' => $this->vendor_code,
            'price' => $this->price,
            'description' => $this->description,
            'duration' => $this->duration,
            'contraindication' => $this->contraindication,
            'readings' => $this->readings,
            'category_id' => $this->category_id,
            'category' => $this->category,
            'users' => $this->users->first(),
//            'qty' => $this->productsInCart,
            'images' => ImageResource::collection($this->images)->resolve(),
//            'category_title' => CategoryResource::make($this->category),
//            'created_at' => $this->created_at->format('Y-m-d')
        ];
    }
}
