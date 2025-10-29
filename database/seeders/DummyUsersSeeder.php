<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userData = [
            [
                'name' => 'Silex User',
                'email' => 'silex.user@example.com',
                'role' => 'user',
                'password' => Hash::make('user123')
            ],
            [
                'name' => 'Silex Staff',
                'email' => 'silex.staff@example.com',
                'role' => 'staff',
                'password' => Hash::make('staff123')
            ],
            [
                'name' => 'Silex Admin',
                'email' => 'silex.admin@example.com',
                'role' => 'admin',
                'password' => Hash::make('admin123')
            ],
        ];

        foreach ($userData as $key => $val) {
            User::create($val);
        }
    }
}
