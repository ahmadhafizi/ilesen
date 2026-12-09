<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $role             = new Role;
        // $role->name       = 'admin';
        // $role->guard_name = 'web';
        // $role->save();

        // $role             = new Role;
        // $role->name       = 'user';
        // $role->guard_name = 'web';
        // $role->save();

        // $role             = new Role;
        // $role->name       = 'officer';
        // $role->guard_name = 'web';
        // $role->save();

        $role             = new Role;
        $role->name       = 'officer1';
        $role->guard_name = 'web';
        $role->save();
    }
}
