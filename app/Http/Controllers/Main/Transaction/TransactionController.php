<?php

namespace App\Http\Controllers\Main\Transaction;

use App\Http\Controllers\Controller;
use App\Http\Requests\Main\Transaction\StoreTransactionRequest;
use App\Http\Requests\Main\Transaction\UpdateStatusRequest;
use App\Http\Resources\Transaction\TransactionResource;
use App\Models\Transaction;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Mockery\Exception;

class TransactionController extends Controller
{
    public function create()
    {
        return inertia('Transaction/Create');
    }



    public function index()
    {
        $transactions = auth()->user()->transactions;
        return TransactionResource::collection($transactions)->resolve();
    }

    public function show(Transaction $transaction)
    {
        return TransactionResource::make($transaction)->resolve();
    }


    public function updateStatusSuccess(Transaction $transaction, UpdateStatusRequest $request)
    {

        $data = $request->validated();

        try {
            DB::beginTransaction();
            if (isset($transaction->user->is_active_promocode)) {
                $transaction->user->profile->update([
                    'balance' => $transaction->profile_balance + $transaction->promocode_value->sum('value'),
                ]);
                $transaction->user->is_active_promocode->update([
                    'is_active' => false
                ]);
                if ($transaction->user->is_active_promocode->limit_from > $transaction->amount) {
                    return \response()->json(['message' => 'Для данного промокода необходимо большая сумма пополнения']);
                }
                if ($transaction->user->is_active_promocode->expired_at < now()) {
                    return \response()->json(['message' => 'Действие промокода закончилось']);
                }
            }


            $transaction->update([
                'status' => Transaction::STATUS_SUCCESS
            ]);

            $transaction->user->profile->update([
                'balance' => $transaction->profile_balance + $transaction->amount,
            ]);
//            return $data;

            DB::commit();
        } catch (Exception $exception) {
            $transaction->update([
                'status' => Transaction::STATUS_FAILED
            ]);
            DB::rollBack();
        }
        return Response::HTTP_OK;
    }

    public function updateStatusExternalFailed(Transaction $transaction)
    {
        $transaction->update([
            'status' => Transaction::STATUS_EXTERNAL_FAILED
        ]);
        return Response::HTTP_OK;
    }
}
