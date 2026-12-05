<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'superadmin' => 'Super Admin',
            'company_admin' => 'Company Admin',
            'site_admin' => 'Site Admin',
            'inventory_admin' => 'Inventory Admin',
            'guard' => 'Guard',
            'user' => 'User',
        ];

        foreach ($roles as $slug => $name) {
            Role::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }

        $superadmin = Role::query()->where('slug', 'superadmin')->firstOrFail();
        $companyAdmin = Role::query()->where('slug', 'company_admin')->firstOrFail();

        User::query()->updateOrCreate(
            ['email' => 'superadmin@email.com'],
            [
                'name' => 'Super Admin',
                'password' => 'admin123$',
                'role_id' => $superadmin->id,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'companyadmin@email.com'],
            [
                'name' => 'Company Admin',
                'password' => 'admin123$',
                'role_id' => $companyAdmin->id,
                'email_verified_at' => now(),
            ]
        );
    }
}
