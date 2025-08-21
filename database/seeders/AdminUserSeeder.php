<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@judiciary.go.ke', // Use a real admin email
            'password' => Hash::make('password'), // Change this to a secure password
            'role_id' => 2, // Assign the 'admin' role (ID: 2)
        ]);
    }
}
