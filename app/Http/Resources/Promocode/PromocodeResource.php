<?php

namespace App\Http\Resources\Promocode;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PromocodeResource extends JsonResource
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
            'code' => $this->code,
            'value' => $this->value,
            'limit_from' => $this->limit_from,
            'expired_at' => $this->expired_at->format('d.m.y'),
            'user_id' => $this->user_id,
            'created_at' => $this->created_at,
        ];
    }
}
