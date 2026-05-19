<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Supervisor Operasional',
                'email' => 'spv@jts.com',
                'password' => '123123',
                'role' => 'SPV',
                'status' => 'ACTIVE',
            ],
            [
                'name' => 'Admin Operasional 1',
                'email' => 'admin@jts.com',
                'password' => '123123',
                'role' => 'ADMIN',
                'status' => 'ACTIVE',
            ],
            [
                'name' => 'Admin Operasional 2',
                'email' => 'admin2@jts.com',
                'password' => '123123',
                'role' => 'ADMIN',
                'status' => 'ACTIVE',
            ],
            [
                'name' => 'Sales Area 1',
                'email' => 'sales@jts.com',
                'password' => '123123',
                'role' => 'SALES',
                'status' => 'ACTIVE',
            ],
            [
                'name' => 'Sales Area 2',
                'email' => 'sales2@jts.com',
                'password' => '123123',
                'role' => 'SALES',
                'status' => 'ACTIVE',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make($user['password']),
                    'role' => $user['role'],
                    'status' => $user['status'],
                ]
            );
        }
    }
}
