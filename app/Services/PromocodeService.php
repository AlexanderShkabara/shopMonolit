<?php

namespace App\Services;

use App\Models\Promocode;

class PromocodeService
{

    public static function index()
    {

        return Promocode::all();
    }

    public static function store(array $data)
    {
        return Promocode::create($data);
    }

    public static function show(Promocode $promocode)
    {
        return $promocode;
    }

    public static function update(Promocode $promocode, array $data)
    {
        $promocode->update($data);
        return $promocode->fresh();
    }

    public static function destroy(Promocode $promocode)
    {
        return PromocodeService::destroy($promocode);
    }
}
