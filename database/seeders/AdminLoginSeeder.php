<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminLoginSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' =>  'admin@gmail.com',
            ],
            [
                'name' => 'admin',
                'role' => 'admin',
                'password' => 'admin',
            ]
        );
    }
}
