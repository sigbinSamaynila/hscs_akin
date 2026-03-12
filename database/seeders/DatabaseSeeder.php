<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::create([
            'firstname' => 'Admin',
            'lastname' => 'User',
            'middle_initial' => 'A',
            'prefix' => null,
            'address' => 'Admin Address',
            'sex' => 'Male',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin', // REMOVE this line if role column does not exist
        ]);

        User::create([
            'firstname' => 'Staff',
            'lastname' => 'User',
            'middle_initial' => 'B',
            'prefix' => null,
            'address' => 'Staff Address',
            'sex' => 'Female',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
            'role' => 'staff', // REMOVE this line if role column does not exist
        ]);
    }
}
