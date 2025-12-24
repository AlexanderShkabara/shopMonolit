<?php

namespace App\Services;

use App\Models\Order;

class OrderService
{

    public static function index()
    {

        return Order::all();
    }

    public static function store(array $data)
    {
        return Order::create($data);
    }

    public static function show(Order $order)
    {
        return $order;
    }

    public static function update(Order $order, array $data)
    {
        $order->update($data);
        return $order->fresh();
    }

    public static function destroy(Order $order)
    {
        return OrderService::destroy($order);
    }
}
