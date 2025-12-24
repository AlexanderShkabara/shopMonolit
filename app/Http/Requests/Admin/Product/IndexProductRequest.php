<?php

namespace App\Http\Requests\Admin\Product;

use Illuminate\Foundation\Http\FormRequest;

class IndexProductRequest extends FormRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'page' => 'nullable|integer',
            'per_page' => 'nullable|integer',
            'title' => 'nullable|string',
            'vendor_code' => 'nullable|integer',
            'price_from' => 'nullable|integer',
            'price_to' => 'nullable|integer',
            'description' => 'nullable|string',
            'duration_from' => 'nullable|integer',
            'duration_to' => 'nullable|integer',
            'contraindication' => 'nullable|string',
            'readings' => 'nullable|string',
            'category_id' => 'nullable|integer|exists:categories,id',
            'category_title' => 'nullable|string',
            'created_from' => 'nullable|date_format:Y-m-d',
            'created_to' => 'nullable|date_format:Y-m-d',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'page' => $this->page ?? 1,
            'per_page' => $this->per_page ?? 10,
        ]);
    }
}
