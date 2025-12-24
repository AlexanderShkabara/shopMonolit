<?php

namespace App\Http\Resources\Doctor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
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
            'specialization' => $this->specialization,
            'name' => $this->name,
            'second_name' => $this->second_name,
            'third_name' => $this->third_name,
            'work_period' => $this->work_period,
            'experience' => $this->experience,
        ];
    }
}
