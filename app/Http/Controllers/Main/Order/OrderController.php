<?php

namespace App\Http\Controllers\Main\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\StoreUserRequest;
use App\Http\Requests\Main\Order\DestroyOrderRequest;
use App\Http\Requests\Main\Order\StoreOrderRequest;
use App\Http\Requests\Main\Order\StoreTransactionRequest;
use App\Http\Requests\Main\Order\UpdateOrderRequest;
use App\Http\Requests\Main\Order\UpdateStatusRequest;
use App\Http\Requests\Main\User\DestroyProductFromCartRequest;
use App\Http\Requests\Main\User\RegisterRequest;
use App\Http\Requests\Main\User\StoreProductToCartRequest;
use App\Http\Requests\Main\User\UpdateProductInCartRequest;
use App\Http\Requests\Main\User\UpdateUserRequest;
use App\Http\Resources\Order\OrderResource;
use App\Http\Resources\User\UserResource;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\User;
use App\Services\CategoryService;
use App\Services\UserService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Mockery\Exception;
use Tymon\JWTAuth\Facades\JWTAuth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders;
        return OrderResource::collection($orders);
    }

    public function show(Order $order)
    {
        return OrderResource::make($order);
    }

    public function store(StoreOrderRequest $request)
    {
        try {
            DB::beginTransaction();
            $total = auth()->user()->totalInCart;
            $balance = auth()->user()->profile->balance;
            if ((int) $balance < (int)$total ) {
                return 'Недостаточно средств на балансе!';
            }

            $order = Order::create([
                'user_id' => auth()->user()->id,
                'status' => 1
            ]);
            auth()->user()->productsInCart()->updateExistingPivot(auth()->user()->productsInCart
                ->pluck('id'), [
                'order_id' => $order->id
            ]);
            auth()->user()->profile->update(
                [
                    'balance' => $balance - $total
                ]
            );

            DB::commit();
        } catch (\Exception $exception) {
            DB::rollBack();
        }
        return \response()->json([
            'message' => 'Заказ создан',
            'balance' => auth()->user()->profile->balance,
        ], 200);
    }

    public function updateStatus(Order $order, UpdateStatusRequest $request)
    {
        $data = $request->validated();
        $order->update($data);
        $order->fresh();
        return OrderResource::make($order)->resolve();
    }

    public function updateProducts(Order $order, UpdateOrderRequest $request)
    {
        $data = $request->validated();

        $order->products()->updateExistingPivot($data['product_id'], [
            'qty' => $data['qty']
        ]);
        return OrderResource::make($order)->resolve();
    }

    public function destroyProducts(Order $order, DestroyOrderRequest $request)
    {
        $data = $request->validated();
        $order->products()->detach($data['product_id']);
        return response(Response::HTTP_OK);
    }

    public function storeTransaction(Order $order)
    {
        try {
            DB::beginTransaction();

            $transaction = $order->transactions()->create([
                'status' => Transaction::STATUS_SUCCESS,
                'type' => Transaction::TYPE_CREDIT,
                'amount' => $order->products->sum(function ($product) {
                    return $product->pivot->qty * $product->price;
                }),
                'user_id' => $order->user_id,
            ]);
            if ($transaction->profile_balance < $transaction->amount ) {
                return \response()->json(['message' => 'Недостаточно средств']);
            }
            $order->user->profile->update([
                'balance' => $transaction->profile_balance - $transaction->amount,
            ]);
            $order->update([
                'status' => Order::STATUS_SUCCESS
            ]);
            DB::commit();
        } catch (Exception $exception) {
            $order->update([
                'status' => Order::STATUS_FAILED
            ]);
            DB::rollBack();
        }
        return Response::HTTP_OK;
    }
}
