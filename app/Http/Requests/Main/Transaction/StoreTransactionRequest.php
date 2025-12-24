<?php

namespace App\Http\Requests\Main\Transaction;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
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
            'amount' => 'required|numeric',
            'type' => 'nullable|integer|in:' . Transaction::TYPE_DEBIT,
            'statuses' => 'nullable|integer|in:' . $statuses,
        ];
    }

}
