<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class DefaultUserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat role jika belum tersedia
        $roles = [
            [
                'name' => 'Administrator',
                'slug' => 'admin',
            ],
            [
                'name' => 'Supervisor',
                'slug' => 'spv',
            ],
            [
                'name' => 'Staff',
                'slug' => 'staff',
            ],
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['slug' => $roleData['slug']],
                ['name' => $roleData['name']]
            );
        }

        // Ambil role berdasarkan slug
        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $spvRole = Role::where('slug', 'spv')->firstOrFail();
        $staffRole = Role::where('slug', 'staff')->firstOrFail();

        // Akun Administrator
        User::updateOrCreate(
            ['email' => 'admin@inventory.local'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role_id' => $adminRole->id,
                'is_active' => true,
            ]
        );

        // Akun Supervisor
        User::updateOrCreate(
            ['email' => 'supervisor@inventory.local'],
            [
                'name' => 'Supervisor',
                'password' => Hash::make('spv12345'),
                'role_id' => $spvRole->id,
                'is_active' => true,
            ]
        );

        // Akun Staff
        User::updateOrCreate(
            ['email' => 'staff@inventory.local'],
            [
                'name' => 'Staff',
                'password' => Hash::make('staff12345'),
                'role_id' => $staffRole->id,
                'is_active' => true,
            ]
        );
    }
}