<?php

namespace App\Http\Requests\Main\Transaction;

use App\Models\Order;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusRequest extends FormRequest
{


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $statuses = implode(',', array_keys(Transaction::STATUSES));
        return [
            'status' => 'nullable|integer|in:' . $statuses,
        ];
    }
}
