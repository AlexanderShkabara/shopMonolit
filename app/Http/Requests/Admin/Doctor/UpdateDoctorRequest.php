<?php

namespace App\Http\Requests\Admin\Doctor;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'specialization' => 'required|string',
            'name' => 'required|string',
            'second_name' => 'required|string',
            'third_name' => 'nullable|string',
            'experience' => 'nullable|integer',
            'work_period' => 'nullable|string',
        ];
    }
}
