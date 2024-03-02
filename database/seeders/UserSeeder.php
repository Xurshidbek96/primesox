<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //1
        $user = User::create([
            'name' => 'SuperAdmin',
            'surname' => 'Admin',
            'status' => 'active',
            'email' => 'SuperAdmin@gmail.com',
            'api_key' => Str::random(16),
            'proxy_login' => Str::random(12),
            'proxy_password' => Str::random(10),
            'password' => Hash::make('admin12345'),
        ]);
        $user->assignRole([1]);

        // 2
        $user = User::create([
            'name' => 'Admin',
            'surname' => 'Admin 2',
            'status' => 'active',
            'email' => 'Admin@gmail.com',
            'api_key' => Str::random(16),
            'proxy_login' => Str::random(12),
            'proxy_password' => Str::random(10),
            'password' => Hash::make('admin12345'),
        ]);
        $user->assignRole([2]);


        // 3
        $user = User::create([
            'name' => 'User1',
            'surname' => 'Userov2',
            'status' => 'active',
            'email' => 'user1@gmail.com',
            'api_key' => Str::random(16),
            'proxy_login' => Str::random(12),
            'proxy_password' => Str::random(10),
            'password' => Hash::make('client12345'),
        ]);
        $user->assignRole([3]);

        // 4
        $user = User::create([
            'name' => 'User2',
            'surname' => 'Userov2',
            'status' => 'active',
            'email' => 'user2@gmail.com',
            'api_key' => Str::random(16),
            'proxy_login' => Str::random(12),
            'proxy_password' => Str::random(10),
            'password' => Hash::make('client12345'),
        ]);
        $user->assignRole([3]);

    }
}
