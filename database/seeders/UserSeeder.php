<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Accounting Head',
            'email' => 'admin@usjr.edu.ph',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
        ]);

        \App\Models\User::create([
            'name' => 'Cashier One',
            'email' => 'cashier@usjr.edu.ph',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'cashier', 
        ]);
    }
}
