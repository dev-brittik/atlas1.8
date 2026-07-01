<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([
            'title'  => 'Super Admin',
            'slug'   => 'super-admin',
            'status' => true,
        ]);

        Role::create([
            'title'  => 'Admin',
            'slug'   => 'admin',
            'status' => true,
        ]);

        Role::create([
            'title'  => 'Customer',
            'slug'   => 'customer',
            'status' => true,
        ]);

        Role::create([
            'title'  => 'Staff',
            'slug'   => 'staff',
            'status' => true,
        ]);
    }
}
