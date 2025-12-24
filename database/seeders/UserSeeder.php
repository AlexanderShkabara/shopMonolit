<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = [
            'name' => 'user',
            'email' => 'user@mail.ru',
            'password' => Hash::make(123123123),
            'email_verified_at' => now(),
            'deleted_at' => null
        ];
        $user = User::firstOrCreate($user);
        $user->roles()->sync(1);

        $users = User::factory(20)->create();

        $roles = Role::where('title', '!=', 'admin')->get();

        foreach ($users as $user) {
            $user->roles()->sync($roles->random());
        }
    }
}
