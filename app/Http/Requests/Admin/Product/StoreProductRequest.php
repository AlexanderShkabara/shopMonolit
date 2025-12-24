<?php

namespace App\Http\Requests\Admin\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'product.title' => 'required|string',
            'product.vendor_code' => 'required|integer',
            'product.price' => 'required|numeric',
            'product.description' => 'nullable|string',
            'product.duration' => 'nullable|numeric',
            'product.contraindication' => 'nullable|string',
            'product.readings' => 'nullable|string',
            'product.category_id' => 'required|integer|exists:categories,id',
            'images' => 'nullable|array',
            'images.*' => 'nullable|file',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Это поле необходимо для заполнения',
            'title.string' => 'Данные должны соответствовать строчному типу',
            'vendor_code.required' => 'Это поле необходимо для заполнения',
            'vendor_code.int' => 'Данные должны соответствовать числовому типу',
            'price.required' => 'Это поле необходимо для заполнения',
            'price.numeric' => 'Данные должны соответствовать числовому типу',
            'description.string' => 'Данные должны соответствовать строчному типу',
            'duration.string' => 'Данные должны соответствовать числовому типу',
            'contraindication.string' => 'Данные должны соответствовать строчному типу',
            'readings.string' => 'Данные должны соответствовать строчному типу',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'images' => $this->images ?? []
        ]);
    }
}
