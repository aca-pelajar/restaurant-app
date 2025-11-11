<?php

namespace Database\Seeders;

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
        $user = User::create([
            'username' => 'admin',
            'name_user' => 'Gamecom',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        $user = User::create([
            'username' => 'waiter',
            'name_user' => 'Zaenal',
            'password' => Hash::make('12345678'),
            'role' => 'waiter',
        ]);

        $user = User::create([
            'username' => 'kasir',
            'name_user' => 'Richard',
            'password' => Hash::make('12345678'),
            'role' => 'kasir',
        ]);

        $user = User::create([
            'username' => 'owner',
            'name_user' => 'Owner',
            'password' => Hash::make('12345678'),
            'role' => 'owner',
        ]);
    }
}
