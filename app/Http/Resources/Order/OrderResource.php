<?php

namespace App\Http\Resources\Order;

use App\Http\Resources\Product\ProductResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            [
                'id' => $this->id,
                'title' => $this->title,
                'total' => $this->total,
                'status' => $this->status,
                'status_title' => $this->status_title,
                'user_id' => $this->user_id,
                'created_at' => $this->created_at,
                'products' => $this->products,
            ],
            [
                'total_sum' => $this->products->sum(function ($product) {
                    return $product->pivot->qty * $product->price;
                })
            ]

        ];
    }
}
