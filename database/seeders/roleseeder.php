<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web'
        ]);

        Role::firstOrCreate([
            'name' => 'user',
            'guard_name' => 'web'
        ]);

        Permission::firstOrCreate([
            'name' => 'Ver dashboard',
            'guard_name' => 'web'
        ]);
    }
}