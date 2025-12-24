<?php

namespace App\Http\Controllers\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Profile\StoreProfileRequest;
use App\Http\Requests\Admin\Profile\UpdateProfileRequest;
use App\Http\Resources\Profile\ProfileResource;
use App\Models\Profile;
use App\Services\CategoryService;
use App\Services\ProfileService;
use Illuminate\Http\Response;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profiles = ProfileService::index();
        return ProfileResource::collection($profiles);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProfileRequest $request)
    {
        $data = $request->validated();
        $profile = ProfileService::store($data);
        return ProfileResource::make($profile);
    }

    /**
     * Display the specified resource.
     */
    public function show(Profile $profile)
    {
        $profile = ProfileService::show($profile);
        return ProfileResource::make($profile);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProfileRequest $request, Profile $profile)
    {
        $data = $request->validated();
        $profile = ProfileService::update($profile, $data);
        return ProfileResource::make($profile);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Profile $profile)
    {
        ProfileService::destroy($profile);
        return response(Response::HTTP_OK);
    }
}
