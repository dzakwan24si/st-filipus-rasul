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
                'name' => 'Admin Lingkungan',
                'email' => 'admin@stfilipusrasul.org',
                'password' => Hash::make('password'),
                'role' => User::ROLE_SUPER_ADMIN,
                'jabatan' => 'Admin Utama Lingkungan',
                'phone' => '081200000001',
                'is_active' => true,
            ],
            [
                'name' => 'Sekretaris Lingkungan',
                'email' => 'sekretaris@stfilipusrasul.org',
                'password' => Hash::make('password'),
                'role' => User::ROLE_SEKRETARIS,
                'jabatan' => 'Sekretaris Lingkungan St. Filipus Rasul',
                'phone' => '081200000002',
                'is_active' => true,
            ],
            [
                'name' => 'Bendahara Lingkungan',
                'email' => 'bendahara@stfilipusrasul.org',
                'password' => Hash::make('password'),
                'role' => User::ROLE_BENDAHARA,
                'jabatan' => 'Bendahara Lingkungan St. Filipus Rasul',
                'phone' => '081200000003',
                'is_active' => true,
            ],
            [
                'name' => 'Ketua Lingkungan',
                'email' => 'pengurus@stfilipusrasul.org',
                'password' => Hash::make('password'),
                'role' => User::ROLE_PENGURUS,
                'jabatan' => 'Ketua Lingkungan St. Filipus Rasul',
                'phone' => '081200000004',
                'is_active' => true,
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }
    }
}
