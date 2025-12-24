<?php

namespace App\Http\Controllers\Main\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\StoreUserRequest;
use App\Http\Requests\Main\Transaction\StoreTransactionRequest;
use App\Http\Requests\Main\User\DestroyProductFromCartRequest;
use App\Http\Requests\Main\User\RegisterRequest;
use App\Http\Requests\Main\User\StoreProductToCartRequest;
use App\Http\Requests\Main\User\UpdateProductInCartRequest;
use App\Http\Requests\Main\User\UpdateUserRequest;
use App\Http\Resources\Product\ProductResource;
use App\Http\Resources\Transaction\TransactionResource;
use App\Http\Resources\User\UserResource;
use App\Models\Transaction;
use App\Models\User;
use App\Services\CategoryService;
use App\Services\UserService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function register(RegisterRequest $request)
    {
        $data = $request->validationData();
        $user = UserService::store($data);
        $token = JWTAuth::fromUser($user);
        return [
            'user' => UserResource::make($user),
            'token' => $token
        ];
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request)
    {
        $data = $request->validated();
        auth()->user()->update($data);
        return UserResource::make(auth()->user())->resolve();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        auth()->user()->delete();
        return response(['message' => 'user deleted'], Response::HTTP_OK);
    }


    public function indexProductInCart()
    {
        $products = ProductResource::collection(auth()->user()->productsInCart)->resolve();
        $total = auth()->user()->totalInCart;
        $amount = auth()->user()->amountInCart;
        $balance = auth()->user()->profile->balance;
        return inertia('User/Cart', compact('products', 'total', 'amount', 'balance'));
    }

    public function storeProductToCart(StoreProductToCartRequest $request)
    {
        $data = $request->validated();
        auth()->user()->productsInCart()->toggle([$data['product_id'] => $data]);

        return \response()->json([
            'message' => 'Продукт добавлен',
            'total' => auth()->user()->totalInCart,
            'amount' => auth()->user()->amountInCart,
            'balance' => auth()->user()->profile->balance,
            ], 200);
    }


    public function updateProductInCart(UpdateProductInCartRequest $request)
    {
        $data = $request->validated();
        auth()->user()->productsInCart()->updateExistingPivot($data['product_id'], [
            'qty' => $data['qty']
        ]);
        return \response()->json(['message' => 'Продукт обновлён'], 200);
    }

    public function destroyProductFromCart(DestroyProductFromCartRequest $request)
    {
        $data = $request->validated();
        auth()->user()->productsInCart()->detach($data['product_id']);
        return \response()->json(['message' => 'Продукт удалён'], 200);
    }

    public function show()
    {
        $user = auth()->user();
        $balance = $user->profile->balance;
        return inertia('User/Show', compact('user', 'balance'));
    }

    public function storeTransactionTypeDebit(StoreTransactionRequest $request)
    {
        $data = $request->validationData();
//        $transaction = Transaction::create([
//            'amount' => $data['amount'],
//            'user_id' => auth()->user()->id,
//        ]);
        $transaction = Transaction::create($data);
        return Inertia::location("http://127.0.0.1:8002/payments/create?amount=$transaction->amount&id=$transaction->id");
    }
}
