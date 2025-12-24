<?php

namespace App\Http\Requests\Main\Order;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{


//    /**
//     * Get the validation rules that apply to the request.
//     *
//     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
//     */
//    public function rules(): array
//    {
//        return [
//            'has_balance' => 'required|integer|in:1'
//        ];
//    }
//
//    protected function prepareForValidation()
//    {
//
//        return $this->merge([
//            'has_balance' => auth()->user()->profile->balance > 0 ? 1 : 0
//        ]);
//    }
//
//    public function messages()
//    {
//        return [
//            'has_balance.in' => 'Недостаточно средств'
//        ];
//    }
}
