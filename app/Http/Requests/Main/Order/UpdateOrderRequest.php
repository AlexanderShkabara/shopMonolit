<?php

namespace App\Http\Requests\Main\Order;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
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
            'status' => 'required|integer|in:1',
        ];
    }

    protected function prepareForValidation()
    {
        return $this->merge([
            'status' => $this->route('order')->status == 1,
        ]);
    }

    public function messages()
    {
        return [
            'status.in' => 'Редактирование заказа невозможно'
        ];
    }
}
