<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run()
    {
        // Super Admin
        User::create([
            'name' => 'Super Admin',
            'age' => 30,
            'email' => 'superadmin@example.com',
            'phone' => '9999999999',
            'hobbies' => json_encode(['management']),
            'state' => 'State1',
            'gender' => 'male',
            'password' => Hash::make('password123'),
            'role' => 'superadmin',
        ]);

        // Admin
        User::create([
            'name' => 'Admin User',
            'age' => 28,
            'email' => 'admin@example.com',
            'phone' => '8888888888',
            'hobbies' => json_encode(['organizing']),
            'state' => 'State2',
            'gender' => 'female',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Normal User
        User::create([
            'name' => 'Normal User',
            'age' => 25,
            'email' => 'user@example.com',
            'phone' => '7777777777',
            'hobbies' => json_encode(['reading', 'music']),
            'state' => 'State3',
            'gender' => 'female',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}
