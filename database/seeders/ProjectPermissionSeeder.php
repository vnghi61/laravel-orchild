<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Orchid\Platform\Models\Role;

class ProjectPermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'platform.projects.view',
            'platform.projects.create', 
            'platform.projects.edit',
            'platform.projects.delete',
        ];

        // Gán permission cho admin role
        $adminRole = Role::where('slug', 'admin')->first();
        if ($adminRole) {
            $adminRole->addPermission($permissions);
        }
    }
}