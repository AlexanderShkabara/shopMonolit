<?php

namespace App\Http\Resources\Profile;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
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
            'second_name' => $this->second_name,
            'third_name' => $this->third_name,
            'gender' => $this->gender,
            'balance' => $this->balance,
            'phone' => $this->phone,
            'medical_card' => $this->medical_card,
            'birthday_at' => $this->formatted_birthday_at,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at
        ];
    }
}
