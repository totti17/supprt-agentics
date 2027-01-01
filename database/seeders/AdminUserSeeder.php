<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'abdullah@yahoo.com',
        ],[
            'name' => 'Abdullah Magdy',
            'username' => 'abdullah',
            'phone' => '0123456641  ',
            'profile_picture' => 'admin.jpg',
            'status' => 'active',
            'group' => 'admin',
            'password' => Hash::make('123456'),
        ]);
    }
}
