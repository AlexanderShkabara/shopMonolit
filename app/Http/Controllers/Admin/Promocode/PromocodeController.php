<?php

namespace App\Http\Controllers\Admin\Promocode;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Promocode\StorePromocodeRequest;
use App\Http\Requests\Admin\Promocode\UpdatePromocodeRequest;
use App\Http\Resources\Promocode\PromocodeResource;
use App\Models\Doctor;
use App\Models\Profile;
use App\Models\Promocode;

class PromocodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promocodes = Promocode::all();
        $promocodes = PromocodeResource::collection($promocodes)->resolve();
        if (request()->wantsJson()) {
            return $promocodes;
        }
        return inertia('Admin/Promocode/Index', compact('promocodes'));
    }

    public function create()
    {
        return inertia('Admin/Promocode/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePromocodeRequest $request)
    {
        $data = $request->validated();
        $promocode = Promocode::create($data);
        return PromocodeResource::make($promocode);
    }

    /**
     * Display the specified resource.
     */
    public function show(Promocode $promocode)
    {
        return PromocodeResource::make($promocode);
    }


    public function edit(Promocode $promocode)
    {
        return inertia('Admin/Promocode/Edit', compact('promocode'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePromocodeRequest $request, Promocode $promocode)
    {
        $data = $request->validated();
        $promocode->update($data);
        $promocode = $promocode->fresh();
        return PromocodeResource::make($promocode)->resolve();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Promocode $promocode)
    {
        $promocode->delete();
        return PromocodeResource::make($promocode);
    }
}
