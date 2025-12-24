<?php

namespace App\Services;

use App\Models\Profile;

class ProfileService
{

    public static function index()
    {

        return Profile::all();
    }

    public static function store(array $data)
    {
        return Profile::create($data);
    }

    public static function show(Profile $profile)
    {
        return $profile;
    }

    public static function update(Profile $profile, array $data)
    {
        $profile->update($data);
        return $profile->fresh();
    }

    public static function destroy(Profile $profile)
    {
        return ProfileService::destroy($profile);
    }
}
