<?php

namespace App\Services;

use App\Models\User;

class UserService
{
//    public static function index()
//    {
//        return User::paginate(15);
//    }
//
//    public static function store(array $data) : User
//    {
//
//        return User::create($data);
//    }
//
//
//    public static function update(User $user, array $data)
//    {
//
//        return $user->update($data);
//    }
//
//    public static function destroy(User $user)
//    {
//
//
//        return $user->delete();
//    }
    public static function index()
    {

        return User::paginate(15);
    }

    public static function store(array $data)
    {
        return User::create($data);
    }

    public static function show(User $user)
    {
        return $user;
    }

    public static function update(User $user, array $data)
    {
        $user->update($data);
        return $user->fresh();
    }

    public static function destroy(User $user)
    {
        return UserService::destroy($user);
    }
}
