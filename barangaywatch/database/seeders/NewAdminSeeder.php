<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class NewAdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'New Admin',
            'email' => 'newadmin@example.com',
            'password' => Hash::make('12345678'), // change to a strong password
            'role' => 'admin',
        ]);
    }
}
