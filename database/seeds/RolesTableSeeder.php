<?php

use App\Models;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()['cache']->forget('spatie.permission.cache');

        // create permissions
        $id = 1;
        foreach(Models::get() as $model) {
            Permission::create(['id' => $id, 'name' => 'view-'.$model->sub_components]);
            $id ++;
            Permission::create(['id' => $id, 'name' => 'create-'.$model->sub_components]);
            $id ++;
            Permission::create(['id' => $id, 'name' => 'update-'.$model->sub_components]);
            $id ++;
            Permission::create(['id' => $id, 'name' => 'delete-'.$model->sub_components]);
            $id ++;
        }
        $permissions = Permission::get();

        // create roles and assign created permissions
        $role = Role::updateOrCreate([
            'id'=>1
        ],[
            'name'=>'Admin',
            'description'=>'Admin role'
    	]);

        $role->syncPermissions($permissions);

        $heaadmin = Role::updateOrCreate([
            'id'=>2
        ],[
            'name'=>'HEA Administrator',
            'description'=>'HEA Administrator role'
        ]);

        $heaadmin->syncPermissions($permissions);

        $arcampus = Role::updateOrCreate([
            'id'=>3
        ],[
            'name'=>'AR Campus',
            'description'=>'AR Campus role'
        ]);

        $arfaculty = Role::updateOrCreate([
            'id'=>4
        ],[
            'name'=>'AR Faculty',
            'description'=>'AR Faculty role'
        ]);

        $lecturer = Role::updateOrCreate([
            'id'=>5
        ],[
            'name'=>'Lecturer',
            'description'=>'Lecturer role'
        ]);

        $guest = Role::updateOrCreate([
            'id'=>6
        ],[
            'name'=>'Guest',
            'description'=>'Guest role'
        ]);

        $ttcom = Role::updateOrCreate([
            'id'=>7
        ],[
            'name'=>'Timetable Committee',
            'description'=>'Timetable Committee'
        ]);
    }
}
