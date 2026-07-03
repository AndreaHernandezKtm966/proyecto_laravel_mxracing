<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class roleseeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role1 = role::create(['name' => 'Admin']);
        $role2 = Role::create(['name' => 'Blogger']);

        permission::create(['name' => 'Ver dashboard']);
    }
}
