<?php

namespace App\Http\Controllers\Main\Promocode;

use App\Http\Controllers\Controller;
use App\Http\Requests\Main\Promocode\UpdateUserRequest;
use App\Http\Resources\Promocode\PromocodeResource;
use App\Models\Promocode;


class PromocodeController extends Controller
{
    public function updateUser(UpdateUserRequest $request)
    {
        $data = $request->validationData();
        $data['promocode']->update([
            'user_id' => auth()->user()->id
        ]);
        return PromocodeResource::make($data['promocode'])->resolve();
    }
}
