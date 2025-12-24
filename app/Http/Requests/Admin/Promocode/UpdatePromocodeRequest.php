<?php

namespace App\Http\Requests\Admin\Promocode;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePromocodeRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code' => 'required|string',
            'value' => 'required|numeric',
            'limit_from' => 'required|integer',
            'expired_at' => 'nullable|date',
            'user_id' => 'nullable|integer|exists:users,id',
        ];
    }
}
