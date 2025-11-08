<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Donation;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Production Admin User
        User::create([
            'name' => 'Admin',
            'phone' => '01609991247',
            'blood_group' => 'O+',
            'password' => Hash::make('@#blood@#2025'),
            'role' => 'admin',
            'city' => 'Dhaka',
        ]);
    }
}
