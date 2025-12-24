<?php

namespace App\Services;

use App\Models\Transaction;

class TransactionService
{

    public static function index()
    {

        return Transaction::all();
    }

    public static function store(array $data)
    {
        return Transaction::create($data);
    }

    public static function show(Transaction $transaction)
    {
        return $transaction;
    }

    public static function update(Transaction $transaction, array $data)
    {
        $transaction->update($data);
        return $transaction->fresh();
    }

    public static function destroy(Transaction $transaction)
    {
        return TransactionService::destroy($transaction);
    }
}
