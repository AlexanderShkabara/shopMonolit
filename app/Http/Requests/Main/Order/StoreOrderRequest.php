<?php

namespace App\Http\Requests\Main\Order;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'is_product_in_cart' => 'required|integer|in:1'
        ];
    }

    protected function prepareForValidation()
    {
        return $this->merge([
            'is_product_in_cart' => auth()->user()->productsInCart->count() > 0 ? 1 : 0
        ]);
    }

    public function messages()
    {
        return [
            'is_product_in_cart.in' => 'Корзина пуста'
        ];
    }
}
