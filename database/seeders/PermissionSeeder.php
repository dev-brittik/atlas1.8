<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\RolePermission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            [
                'title' => 'Dashboard',
                'route' => 'dashboard',
            ],
            [
                'title' => 'Projects',
                'route' => 'projects',
            ],
            [
                'title' => 'Projects View',
                'route' => 'projects.show',
            ],
            [
                'title' => 'Purchase History',
                'route' => 'purchase.history',
            ],
            [
                'title' => 'Pay milestone',
                'route' => 'milestones.pay',
            ],
            [
                'title' => 'Milestone Invoice',
                'route' => 'milestones.invoice',
            ],
            [
                'title' => 'Purchase Invoice',
                'route' => 'purchase.history.invoice',
            ],
            [
                'title' => 'Resource create',
                'route' => 'projects.resources.create',
            ],
            [
                'title' => 'Resource store',
                'route' => 'projects.resources.store',
            ],
            [
                'title' => 'Resource download',
                'route' => 'projects.resources.download',
            ],
            [
                'title' => 'Resource delete',
                'route' => 'projects.resources.delete',
            ],
            [
                'title' => 'My profile',
                'route' => 'my.profile',
            ],
            [
                'title' => 'My profile update',
                'route' => 'my.profile.update',
            ],
        ];

        foreach ($permissions as $permission) {
            $data = Permission::create([
                'title' => $permission['title'],
                'route' => $permission['route'],
            ]);
        }
    }
}