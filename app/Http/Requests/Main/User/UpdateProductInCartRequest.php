<?php

namespace App\Http\Requests\Main\User;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductInCartRequest extends FormRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'qty' => 'required|integer|min:1',
            'product_id' => 'required|integer|exists:product_user,product_id',
        ];
    }
}
